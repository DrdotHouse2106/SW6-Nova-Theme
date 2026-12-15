<?php declare(strict_types=1);

namespace Nova\NovaTheme\Checkout;

use Shopware\Core\Checkout\Cart\Order\CartConvertedEvent;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Kasse: Häkchen „E-Mail und Telefon nicht an den Versanddienstleister weitergeben“ (nova_carrier_data_optout)
 * und Hinweis für die Zustellung (nova_delivery_hint, für den Lieferschein). Beides nur als Zusatzfeld an der
 * Bestellung, der Kundenkommentar bleibt für Nachrichten an den Shop.
 */
class CarrierOptionsSubscriber implements EventSubscriberInterface
{
    public const OPTOUT_FIELD = 'nova_carrier_data_optout';
    public const HINT_FIELD = 'nova_delivery_hint';
    private const HINT_MAX_LENGTH = 200;

    public function __construct(
        private readonly SystemConfigService $config,
        private readonly RequestStack $requestStack,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [CartConvertedEvent::class => 'onCartConverted'];
    }

    public function onCartConverted(CartConvertedEvent $event): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null) {
            return;
        }
        $scId = $event->getSalesChannelContext()->getSalesChannelId();
        $fields = [];
        if ($this->config->getBool('NovaTheme.config.carrierDataOptOut', $scId) && $request->request->getBoolean('novaCarrierDataOptOut')) {
            $fields[self::OPTOUT_FIELD] = true;
        }
        if ($this->config->getBool('NovaTheme.config.deliveryHint', $scId)) {
            $hint = trim(mb_substr(strip_tags((string) $request->request->get('novaDeliveryHint', '')), 0, self::HINT_MAX_LENGTH));
            if ($hint !== '') {
                $fields[self::HINT_FIELD] = $hint;
            }
        }
        if ($fields === []) {
            return;
        }
        $order = $event->getConvertedCart();
        $order['customFields'] = array_merge($order['customFields'] ?? [], $fields);
        $event->setConvertedCart($order);
    }
}
