<?php declare(strict_types=1);

namespace Nova\NovaTheme;

use Nova\NovaTheme\Gpsr\GpsrCustomFields;
use Nova\NovaTheme\Vehicle\VehicleCustomFields;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;
use Shopware\Storefront\Framework\ThemeInterface;

/**
 * Nova Theme – modernes, modulares und performantes Storefront-Theme.
 */
class NovaTheme extends Plugin implements ThemeInterface
{
    public function install(InstallContext $installContext): void
    {
        parent::install($installContext);
        $this->gpsrFields()?->install($installContext->getContext());
        $this->vehicleFields()?->install($installContext->getContext());
    }

    public function update(UpdateContext $updateContext): void
    {
        parent::update($updateContext);
        $this->gpsrFields()?->install($updateContext->getContext());
        $this->vehicleFields()?->install($updateContext->getContext());
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);
        if ($uninstallContext->keepUserData()) {
            return;
        }
        $this->gpsrFields()?->uninstall($uninstallContext->getContext());
        $this->vehicleFields()?->uninstall($uninstallContext->getContext());
        $this->container?->get(\Doctrine\DBAL\Connection::class)->executeStatement('DROP TABLE IF EXISTS `nova_remember_login`');
    }

    private function gpsrFields(): ?GpsrCustomFields
    {
        $repository = $this->container?->get('custom_field_set.repository');

        return $repository instanceof EntityRepository ? new GpsrCustomFields($repository) : null;
    }

    private function vehicleFields(): ?VehicleCustomFields
    {
        $repository = $this->container?->get('custom_field_set.repository');

        return $repository instanceof EntityRepository ? new VehicleCustomFields($repository) : null;
    }
}
