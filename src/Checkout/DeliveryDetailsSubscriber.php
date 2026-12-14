<?php declare(strict_types=1);

namespace Nova\NovaTheme\Checkout;

use Shopware\Core\Checkout\Cart\Order\CartConvertedEvent;
use Shopware\Core\Framework\Struct\ArrayStruct;
use Shopware\Core\Framework\Validation\BuildValidationEvent;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Page\Checkout\Confirm\CheckoutConfirmPageLoadedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

/**
 * Telefonnummer und Wunschtag für ausgewählte Versandarten (z. B. Kurier, Spedition).
 * Pflichtfelder auf „Prüfen & bestellen“, gespeichert als Zusatzfelder nova_delivery_phone /
 * nova_delivery_date an der Bestellung und vorne im Kundenkommentar.
 */
class DeliveryDetailsSubscriber implements EventSubscriberInterface
{
    private const CONFIG = 'NovaTheme.config.';

    public function __construct(
        private readonly SystemConfigService $config,
        private readonly RequestStack $requestStack,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CheckoutConfirmPageLoadedEvent::class => 'onConfirmPage',
            'framework.validation.order.create' => 'onValidate',
            CartConvertedEvent::class => 'onCartConverted',
        ];
    }

    public function onConfirmPage(CheckoutConfirmPageLoadedEvent $event): void
    {
        $context = $event->getSalesChannelContext();
        if ($this->active($context)) {
            $event->getPage()->addExtension('novaDelivery', new ArrayStruct([
                'earliest' => $this->earliest($context),
                'phone' => $context->getCustomer()?->getActiveShippingAddress()?->getPhoneNumber() ?? '',
            ]));
        }
    }

    public function onValidate(BuildValidationEvent $event): void
    {
        $request = $this->requestStack->getMainRequest();
        $context = $request?->attributes->get('sw-sales-channel-context');
        if (!$context instanceof SalesChannelContext || !$this->active($context)) {
            return;
        }
        $earliest = $this->earliest($context);
        $event->getDefinition()
            ->add('novaDeliveryPhone', new NotBlank(), new Regex('/^\+?[0-9 ()\/.-]{6,25}$/'))
            ->add('novaDeliveryDate', new NotBlank(), new Callback(static function ($value, ExecutionContextInterface $ctx) use ($earliest): void {
                $date = \DateTimeImmutable::createFromFormat('!Y-m-d', (string) $value);
                if ($date === false || $date->format('Y-m-d') < $earliest || (int) $date->format('N') > 5) {
                    $ctx->buildViolation('Ungültiger Wunschtag')->setCode('NOVA_DELIVERY_DATE')->addViolation();
                }
            }));
    }

    public function onCartConverted(CartConvertedEvent $event): void
    {
        $context = $event->getSalesChannelContext();
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null || !$this->active($context)) {
            return;
        }
        $phone = trim((string) preg_replace('/\s+/u', ' ', strip_tags((string) $request->request->get('novaDeliveryPhone', ''))));
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', (string) $request->request->get('novaDeliveryDate', ''));
        if ($phone === '' || $date === false) {
            return;
        }

        $order = $event->getConvertedCart();
        $order['customFields'] = array_merge($order['customFields'] ?? [], [
            'nova_delivery_phone' => mb_substr($phone, 0, 25),
            'nova_delivery_date' => $date->format('Y-m-d'),
        ]);
        $days = ['', 'Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];
        $line = \sprintf('%s: Telefon %s, Wunschtag %s, %s', $context->getShippingMethod()->getTranslation('name') ?? 'Lieferung',
            mb_substr($phone, 0, 25), $days[(int) $date->format('N')], $date->format('d.m.Y'));
        $comment = trim((string) ($order['customerComment'] ?? ''));
        $order['customerComment'] = $line . ($comment !== '' ? "\n\n" . $comment : '');
        $event->setConvertedCart($order);
    }

    private function active(SalesChannelContext $context): bool
    {
        $ids = $this->config->get(self::CONFIG . 'deliveryDetailsMethods', $context->getSalesChannelId());

        return \is_array($ids) && \in_array($context->getShippingMethod()->getId(), $ids, true);
    }

    /** Frühester Wunschtag: heute plus Vorlauf in Werktagen (Mo–Fr). */
    private function earliest(SalesChannelContext $context): string
    {
        $lead = max(0, $this->config->getInt(self::CONFIG . 'deliveryDetailsLeadDays', $context->getSalesChannelId()));
        $day = new \DateTimeImmutable('today', new \DateTimeZone('Europe/Berlin'));
        while ($lead > 0 || (int) $day->format('N') > 5) {
            $day = $day->modify('+1 day');
            if ((int) $day->format('N') <= 5) {
                --$lead;
            }
        }

        return $day->format('Y-m-d');
    }
}
