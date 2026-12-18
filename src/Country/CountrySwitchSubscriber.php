<?php declare(strict_types=1);

namespace Nova\NovaTheme\Country;

use Shopware\Core\Content\Cookie\Event\CookieGroupCollectEvent;
use Shopware\Core\Content\Cookie\Service\CookieProvider;
use Shopware\Core\Content\Cookie\Struct\CookieEntry;
use Shopware\Core\Content\Cookie\Struct\CookieEntryCollection;
use Shopware\Core\Framework\Adapter\Cache\Event\HttpCacheCookieEvent;
use Shopware\Core\Framework\Adapter\Cache\Http\Extension\CacheHashRequiredExtension;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Extensions\ExtensionDispatcher;
use Shopware\Core\System\Country\CountryEntity;
use Shopware\Core\System\Country\SalesChannel\AbstractCountryRoute;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Pagelet\Header\HeaderPageletLoadedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Lieferland-Auswahl im Header: Länderliste für die Auswahl laden und den Seitencache
 * je gewähltem Land trennen (Shopware selbst berücksichtigt das Land im Cache nicht).
 */
class CountrySwitchSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly AbstractCountryRoute $countryRoute,
        private readonly SystemConfigService $config,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            HeaderPageletLoadedEvent::class => 'onHeader',
            ExtensionDispatcher::post(CacheHashRequiredExtension::NAME) => 'onCacheHashRequired',
            HttpCacheCookieEvent::class => 'onCacheCookie',
            CookieGroupCollectEvent::class => 'onCookieGroups',
        ];
    }

    public function onHeader(HeaderPageletLoadedEvent $event): void
    {
        $context = $event->getSalesChannelContext();
        if (!$this->config->getBool('NovaTheme.config.countrySwitch', $context->getSalesChannelId())) {
            return;
        }

        // Alle Länder des Kanals; mit Nova Versandkosten nur die dort freigeschalteten (+ Heimatland)
        $scId = $context->getSalesChannelId();
        $countries = $this->countryRoute->load($event->getRequest(), new Criteria(), $context)->getCountries();
        $allowed = self::isoList($this->config->get('NovaVersandkosten.config.allowedCountries', $scId));
        $current = $context->getShippingLocation()->getCountry()->getId();
        $default = $context->getSalesChannel()->getCountryId();
        if ($allowed !== []) {
            $countries = $countries->filter(static fn (CountryEntity $c): bool => \in_array((string) $c->getIso(), $allowed, true)
                || $c->getId() === $default || $c->getId() === $current);
        }

        // Empfohlene Länder oben (Einstellung „Empfohlene Länder“, IDs oder Kürzel), der Rest hinter „Weitere Länder“
        $fav = $this->config->get('NovaTheme.config.countrySwitchCountries', $scId);
        $favIds = \is_array($fav) ? array_values($fav) : [];
        $favIso = \is_string($fav) ? self::isoList($fav) : [];
        $isFav = static fn (CountryEntity $c): bool => ($favIds === [] && $favIso === [])
            || \in_array($c->getId(), $favIds, true) || \in_array((string) $c->getIso(), $favIso, true)
            || $c->getId() === $default || $c->getId() === $current;

        $collator = new \Collator('root'); // sortiert Umlaute richtig (Österreich bei O)
        $sort = static fn (CountryEntity $a, CountryEntity $b): int => ($a->getId() !== $default) <=> ($b->getId() !== $default)
            ?: (int) $collator->compare((string) $a->getTranslation('name'), (string) $b->getTranslation('name'));
        $top = $countries->filter($isFav);
        $more = $this->config->get('NovaTheme.config.countrySwitchMore', $scId) === false
            ? $countries->filter(static fn (): bool => false)
            : $countries->filter(static fn (CountryEntity $c): bool => !$isFav($c));
        $top->sort($sort);
        $more->sort($sort);

        if ($top->count() + $more->count() > 1) {
            $event->getPagelet()->addExtension('novaCountries', $top);
            $event->getPagelet()->addExtension('novaCountriesMore', $more);
        }
    }

    /** @return list<string> Länderkürzel aus „DE, AT, CH“ */
    private static function isoList(mixed $value): array
    {
        return \is_string($value) ? array_values(array_filter(array_map(static fn (string $c): string => strtoupper(trim($c)),
            preg_split('/[\s,;]+/', $value) ?: []), static fn (string $c): bool => preg_match('/^[A-Z]{2}$/', $c) === 1)) : [];
    }

    public function onCacheHashRequired(CacheHashRequiredExtension $extension): void
    {
        if ($this->otherCountry($extension->salesChannelContext)) {
            $extension->result = true;
        }
    }

    public function onCacheCookie(HttpCacheCookieEvent $event): void
    {
        if ($this->otherCountry($event->context)) {
            $event->add('nova-country', $event->context->getShippingLocation()->getCountry()->getId());
        }
    }

    /** Cookie „nova-country“ (gemerktes Lieferland) unter „Technisch erforderlich“ aufführen. */
    public function onCookieGroups(CookieGroupCollectEvent $event): void
    {
        $context = $event->getSalesChannelContext();
        $group = $event->cookieGroupCollection->get(CookieProvider::SNIPPET_NAME_COOKIE_GROUP_REQUIRED);
        if ($group === null || !$this->config->getBool('NovaTheme.config.countrySwitch', $context->getSalesChannelId())) {
            return;
        }

        $entries = $group->getEntries() ?? new CookieEntryCollection();
        $group->setEntries($entries);
        $entry = new CookieEntry('nova-country');
        $entry->name = 'novaTheme.cookie.country';
        $entry->expiration = 365;
        $entries->add($entry);
    }

    private function otherCountry(SalesChannelContext $context): bool
    {
        return $context->getShippingLocation()->getCountry()->getId() !== $context->getSalesChannel()->getCountryId();
    }
}
