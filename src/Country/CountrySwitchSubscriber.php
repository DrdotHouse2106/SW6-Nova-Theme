<?php declare(strict_types=1);

namespace Nova\NovaTheme\Country;

use Shopware\Core\Content\Cookie\Event\CookieGroupCollectEvent;
use Shopware\Core\Content\Cookie\Service\CookieProvider;
use Shopware\Core\Content\Cookie\Struct\CookieEntry;
use Shopware\Core\Content\Cookie\Struct\CookieEntryCollection;
use Shopware\Core\Framework\Adapter\Cache\Event\HttpCacheCookieEvent;
use Shopware\Core\Framework\Adapter\Cache\Http\Extension\CacheHashRequiredExtension;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsAnyFilter;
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

        // Optional nur ausgewählte Länder; Standardland zuerst, Rest alphabetisch
        $ids = $this->config->get('NovaTheme.config.countrySwitchCountries', $context->getSalesChannelId());
        $criteria = new Criteria();
        if (\is_array($ids) && $ids !== []) {
            $criteria->setIds(array_values($ids));
        } elseif (\is_string($ids) && trim($ids) !== '') {
            // auch Länderkürzel als Text („DE, AT, CH“), z. B. per Skript gesetzt
            $criteria->addFilter(new EqualsAnyFilter('iso', array_map('trim', explode(',', strtoupper($ids)))));
        }
        $countries = $this->countryRoute->load($event->getRequest(), $criteria, $context)->getCountries();
        $default = $context->getSalesChannel()->getCountryId();
        $collator = new \Collator('root'); // sortiert Umlaute richtig (Österreich bei O)
        $countries->sort(static fn (CountryEntity $a, CountryEntity $b): int => ($a->getId() !== $default) <=> ($b->getId() !== $default)
            ?: (int) $collator->compare((string) $a->getTranslation('name'), (string) $b->getTranslation('name')));
        if ($countries->count() > 1) {
            $event->getPagelet()->addExtension('novaCountries', $countries);
        }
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
