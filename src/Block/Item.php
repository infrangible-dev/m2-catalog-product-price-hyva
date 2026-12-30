<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductPriceHyva\Block;

use Infrangible\CatalogProductPrice\Helper\FinalPrice;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Block\Product\AwareInterface;
use Magento\Framework\Pricing\SaleableInterface;
use Magento\Framework\View\Element\Template;

/**
 * Marks products in product lists whose final price has a label, so the styles show it; Hyvä hides the labels of
 * special prices there.
 */
class Item extends Template implements AwareInterface
{
    /** @var ProductInterface|null */
    private ?ProductInterface $product = null;

    /**
     * @param Template\Context $context
     * @param FinalPrice $finalPriceHelper
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected FinalPrice $finalPriceHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the product of the list.
     *
     * @return ProductInterface|null
     */
    public function getProduct(): ?ProductInterface
    {
        return $this->product;
    }

    /**
     * Sets the product of the list.
     *
     * @param ProductInterface $product
     *
     * @return $this
     */
    public function setProduct(ProductInterface $product): static
    {
        $this->product = $product;

        return $this;
    }

    /**
     * Checks whether the final price of the product has a label.
     *
     * @return bool
     */
    public function hasFinalPriceLabel(): bool
    {
        return $this->product instanceof SaleableInterface &&
            $this->finalPriceHelper->getLabel($this->product, '') !== '';
    }
}
