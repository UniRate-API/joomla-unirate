<?php

/**
 * @package     UniRate.Module
 * @copyright   (C) 2026 UniRate API
 * @license     GNU General Public License version 2 or later
 */

namespace UniRate\Module\UniRate\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Helper\HelperFactoryAwareInterface;
use Joomla\CMS\Helper\HelperFactoryAwareTrait;

\defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher implements HelperFactoryAwareInterface
{
    use HelperFactoryAwareTrait;

    protected function getLayoutData(): array
    {
        $data   = parent::getLayoutData();
        $params = $data['params'];
        $helper = $this->getHelperFactory()->getHelper('UniRateHelper');

        $data['base']   = $helper->normaliseCode((string) $params->get('base', 'USD')) ?: 'USD';
        $data['result'] = $helper->getRates($params);

        return $data;
    }
}
