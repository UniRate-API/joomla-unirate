<?php

/**
 * @package     UniRate.Module
 * @copyright   (C) 2026 UniRate API
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var array $result */
/** @var string $base */
/** @var \Joomla\Registry\Registry $params */

$decimals = max(0, min(8, (int) $params->get('decimals', 4)));
?>
<div class="mod-unirate">
<?php if (!empty($result['error'])) : ?>
    <p class="mod-unirate__error"><?php echo Text::_($result['error']); ?></p>
<?php else : ?>
    <table class="table table-sm mod-unirate__table">
        <caption><?php echo Text::sprintf('MOD_UNIRATE_CAPTION', htmlspecialchars($base, ENT_QUOTES, 'UTF-8')); ?></caption>
        <tbody>
        <?php foreach ($result['rates'] as $code => $rate) : ?>
            <tr>
                <th scope="row"><?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?></th>
                <td class="text-end"><?php echo number_format($rate, $decimals); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php if ((int) $params->get('show_credit', 0) === 1) : ?>
    <p class="mod-unirate__credit small"><?php echo Text::_('MOD_UNIRATE_CREDIT'); ?> <a href="https://unirateapi.com">UniRate API</a></p>
<?php endif; ?>
</div>
