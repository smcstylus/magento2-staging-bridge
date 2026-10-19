<?php
/**
 * SMCstylus_StagingBridge – Module Registration.
 *
 * Staging-only helper. It lets a Magento staging container reach
 * the other local services on the same machine, which are
 * published under the reserved `.localhost` TLD.
 *
 * Disable it on live: it has no purpose there, and a module that
 * does nothing in production should not be running in production.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-staging-bridge
 */

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'SMCstylus_StagingBridge',
    __DIR__
);
