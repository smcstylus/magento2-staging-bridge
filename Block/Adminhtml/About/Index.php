<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_StagingBridge – About page block
 * ============================================================
 *
 * Supplies the two things the module catalogue cannot know: what the
 * bridge actually does, and the order in which a store owner would
 * set it up. Everything else comes from SMCstylus_MainCore.
 *
 * @package   SMCstylus_StagingBridge
 * @category  Block
 * @version   1.0.1
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\StagingBridge\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
{
    /**
     * @inheritdoc
     */
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_StagingBridge';
    }

    /**
     * @inheritdoc
     */
    public function getIconClass(): string
    {
        return 'ri-route-line';
    }

    /**
     * @inheritdoc
     */
    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smcstagingbridge/help/index');
    }

    /**
     * @inheritdoc
     */
    public function getCapabilityGroups(): array
    {
        return [
            [
                'label' => (string)__('What it does'),
                'items' => [
                    ['icon' => 'ri-route-line', 'title' => (string)__('Address pinning'), 'text' => (string)__('A plugin on Magento\'s Curl client pins .localhost hosts to the container\'s host gateway.')],
                    ['icon' => 'ri-shield-check-line', 'title' => (string)__('TLS kept intact'), 'text' => (string)__('Only the address is pinned; the certificate must still match the hostname and chain to a trusted authority.')],
                    ['icon' => 'ri-focus-3-line', 'title' => (string)__('Scoped'), 'text' => (string)__('Acts only on the reserved .localhost TLD, and only when a host gateway is actually mapped in.')],
                ],
            ],
            [
                'label' => (string)__('Requirements'),
                'items' => [
                    ['icon' => 'ri-router-line', 'title' => (string)__('Host gateway'), 'text' => (string)__('docker-compose.yml must map host.docker.internal via extra_hosts: host-gateway.')],
                    ['icon' => 'ri-shield-keyhole-line', 'title' => (string)__('Development CA'), 'text' => (string)__('The mkcert root certificate must be trusted in the image, or TLS verification fails despite the pinned address.')],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Map the host gateway'),
                'text' => (string)__('Add host.docker.internal:host-gateway to extra_hosts in docker-compose.yml.'),
            ],
            [
                'title' => (string)__('Trust the development CA'),
                'text' => (string)__('Copy the mkcert root certificate into the image and run update-ca-certificates, or calls will fail TLS verification.'),
            ],
            [
                'title' => (string)__('Disable on live'),
                'text' => (string)__('Run php bin/magento module:disable SMCstylus_StagingBridge before deploying to production; it has no purpose there.'),
            ],
        ];
    }
}
