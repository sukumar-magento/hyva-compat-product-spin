<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatProductSpin\Plugin;

use Hyva\Theme\Service\CurrentTheme;
use Magento\Catalog\Block\Product\Image;
use Magento\Framework\Escaper;

/**
 * Shows the base module's "360°" product list badge on Hyvä.
 *
 * The base module marks the image block and inserts the badge into Luma's "product-image-wrapper" markup.
 * Hyvä renders a bare <img>, so the image is wrapped in a positioned span that holds the badge.
 */
class ListingBadgePlugin
{
    /**
     * Data key set on the image block by Mage2Expert\ProductSpin\Plugin\Catalog\ProductImagePlugin.
     */
    private const FLAG = 'mage2expert_spin_badge';

    /**
     * @param CurrentTheme $currentTheme
     * @param Escaper $escaper
     */
    public function __construct(
        private readonly CurrentTheme $currentTheme,
        private readonly Escaper $escaper
    ) {
    }

    /**
     * Wrap the image and add the badge.
     *
     * @param Image $subject
     * @param mixed $html
     * @return mixed
     */
    public function afterToHtml(Image $subject, $html)
    {
        if (!$subject->getData(self::FLAG) || !is_string($html) || trim($html) === ''
            || str_contains($html, 'm2e-spin-badge') || !$this->currentTheme->isHyva()
        ) {
            return $html;
        }
        $badge = '<span class="m2e-spin-badge" title="' . $this->escaper->escapeHtmlAttr(__('360° view available'))
            . '">' . $this->escaper->escapeHtml(__('360°')) . '</span>';

        return '<span class="m2e-spin-image">' . $html . $badge . '</span>';
    }
}
