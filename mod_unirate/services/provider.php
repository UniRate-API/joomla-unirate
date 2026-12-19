<?php

/**
 * @package     UniRate.Module
 * @copyright   (C) 2026 UniRate API
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\Service\Provider\Module;
use Joomla\CMS\Extension\Service\Provider\ModuleDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\HelperFactory;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->registerServiceProvider(new ModuleDispatcherFactory('\\UniRate\\Module\\UniRate'));
        $container->registerServiceProvider(new HelperFactory('\\UniRate\\Module\\UniRate\\Site\\Helper'));
        $container->registerServiceProvider(new Module());
    }
};
