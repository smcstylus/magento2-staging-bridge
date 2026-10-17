<?php
/**
 * ============================================================
 *  SMCstylus_StagingBridge – Module Registration
 * ============================================================
 *
 * Staging-only helper. It lets a Magento staging container reach
 * the other local services on the same machine, which are
 * published under the reserved `.localhost` TLD.
 *
 * Disable it on live: it has no purpose there, and a module that
 * does nothing in production should not be running in production.
 *
 * @package   SMCstylus_StagingBridge
 * @category  Registration
 * @version   1.0.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'SMCstylus_StagingBridge',
    __DIR__
);
