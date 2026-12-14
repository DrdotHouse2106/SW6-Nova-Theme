<?php declare(strict_types=1);

namespace Nova\NovaTheme\Customer;

use Doctrine\DBAL\Connection;
use Shopware\Core\Checkout\Customer\Event\CustomerLoginEvent;
use Shopware\Core\Checkout\Customer\Event\CustomerLogoutEvent;
use Shopware\Core\Checkout\Customer\Event\CustomerPasswordChangedEvent;
use Shopware\Core\Checkout\Customer\SalesChannel\AccountService;
use Shopware\Core\Content\Cookie\Event\CookieGroupCollectEvent;
use Shopware\Core\Content\Cookie\Service\CookieProvider;
use Shopware\Core\Content\Cookie\Struct\CookieEntry;
use Shopware\Core\Content\Cookie\Struct\CookieEntryCollection;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * „Angemeldet bleiben“: Beim Login mit Haken wird ein zufälliges Token als Cookie
 * „nova-remember“ (httpOnly) gesetzt, in der Datenbank steht nur sein Hash. Ist der
 * Kunde später abgemeldet (Browser zu, Sitzung abgelaufen), meldet login() ihn damit
 * wieder an und tauscht das Token aus. Abmelden und Passwortwechsel löschen die Tokens.
 */
class RememberLoginService implements EventSubscriberInterface
{
    public const COOKIE = 'nova-remember';
    public const HINT = 'nova-remember-hint';
    private const ATTR = '_nova_remember_cookie';

    private bool $autoLogin = false;

    public function __construct(
        private readonly Connection $connection,
        private readonly AccountService $accountService,
        private readonly SystemConfigService $config,
        private readonly RequestStack $requestStack,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CustomerLoginEvent::class => 'onLogin',
            CustomerLogoutEvent::class => 'onLogout',
            CustomerPasswordChangedEvent::class => 'onPasswordChanged',
            CookieGroupCollectEvent::class => 'onCookieGroups',
            KernelEvents::RESPONSE => 'onResponse',
        ];
    }

    public function onLogin(CustomerLoginEvent $event): void
    {
        $request = $this->requestStack->getMainRequest();
        $context = $event->getSalesChannelContext();
        if ($this->autoLogin || !$request || !$request->request->getBoolean('novaRemember')
            || !$this->enabled($context) || $event->getCustomer()->getGuest()) {
            return;
        }
        $this->issue($request, $event->getCustomer()->getId(), $context);
    }

    /** Meldet den Kunden über das Cookie an. Gibt true zurück, wenn sich etwas geändert hat. */
    public function login(Request $request, SalesChannelContext $context): bool
    {
        $token = (string) $request->cookies->get(self::COOKIE, '');
        if ($context->getCustomer() || !$this->enabled($context) || !preg_match('/^[0-9a-f]{64}$/', $token)) {
            return false;
        }

        $hash = hash('sha256', $token);
        $customerId = $this->connection->fetchOne(
            'SELECT LOWER(HEX(r.customer_id)) FROM nova_remember_login r
             INNER JOIN customer c ON c.id = r.customer_id AND c.active = 1 AND c.guest = 0
             WHERE r.token_hash = ? AND r.sales_channel_id = ? AND r.expires_at > UTC_TIMESTAMP()',
            [$hash, Uuid::fromHexToBytes($context->getSalesChannelId())]
        );
        $this->connection->delete('nova_remember_login', ['token_hash' => $hash]);

        if (!\is_string($customerId)) {
            $request->attributes->set(self::ATTR, false);

            return false;
        }

        $this->autoLogin = true;
        try {
            $this->accountService->loginById($customerId, $context);
        } finally {
            $this->autoLogin = false;
        }
        $this->issue($request, $customerId, $context);

        return true;
    }

    public function onLogout(CustomerLogoutEvent $event): void
    {
        $request = $this->requestStack->getMainRequest();
        $token = $request ? (string) $request->cookies->get(self::COOKIE, '') : '';
        if ($token !== '') {
            $this->connection->delete('nova_remember_login', ['token_hash' => hash('sha256', $token)]);
            $request->attributes->set(self::ATTR, false);
        }
    }

    public function onPasswordChanged(CustomerPasswordChangedEvent $event): void
    {
        $this->connection->delete('nova_remember_login', ['customer_id' => Uuid::fromHexToBytes($event->getCustomerId())]);
    }

    public function onCookieGroups(CookieGroupCollectEvent $event): void
    {
        $group = $event->cookieGroupCollection->get(CookieProvider::SNIPPET_NAME_COOKIE_GROUP_REQUIRED);
        if ($group === null || !$this->enabled($event->getSalesChannelContext())) {
            return;
        }
        $entries = $group->getEntries() ?? new CookieEntryCollection();
        $group->setEntries($entries);
        $entry = new CookieEntry(self::COOKIE);
        $entry->name = 'novaTheme.cookie.rememberLogin';
        $entries->add($entry);
    }

    public function onResponse(ResponseEvent $event): void
    {
        $request = $event->getRequest();
        if (!$event->isMainRequest() || !$request->attributes->has(self::ATTR)) {
            return;
        }
        $value = $request->attributes->get(self::ATTR);
        $headers = $event->getResponse()->headers;
        if ($value === false) {
            $headers->clearCookie(self::COOKIE, '/', null, true, true, 'lax');
            $headers->clearCookie(self::HINT, '/', null, true, false, 'lax');

            return;
        }
        [$token, $expires] = $value;
        $headers->setCookie(Cookie::create(self::COOKIE, $token, $expires, '/', null, true, true, false, 'lax'));
        $headers->setCookie(Cookie::create(self::HINT, '1', $expires, '/', null, true, false, false, 'lax'));
    }

    private function issue(Request $request, string $customerId, SalesChannelContext $context): void
    {
        $days = max(1, min(365, $this->config->getInt('NovaTheme.config.rememberLoginDays', $context->getSalesChannelId()) ?: 30));
        $expires = time() + $days * 86400;
        $token = bin2hex(random_bytes(32));

        $this->connection->executeStatement('DELETE FROM nova_remember_login WHERE expires_at < UTC_TIMESTAMP()');
        $this->connection->insert('nova_remember_login', [
            'token_hash' => hash('sha256', $token),
            'customer_id' => Uuid::fromHexToBytes($customerId),
            'sales_channel_id' => Uuid::fromHexToBytes($context->getSalesChannelId()),
            'expires_at' => gmdate('Y-m-d H:i:s', $expires),
        ]);
        $request->attributes->set(self::ATTR, [$token, $expires]);
    }

    private function enabled(SalesChannelContext $context): bool
    {
        return $this->config->getBool('NovaTheme.config.rememberLogin', $context->getSalesChannelId());
    }
}
