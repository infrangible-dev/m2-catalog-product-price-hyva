<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductPriceHyva\Block;

use FeWeDev\Base\Json;
use Infrangible\CatalogProductPrice\Helper\FinalPrice;
use Infrangible\CatalogProductPrice\Helper\Information;
use Infrangible\CatalogProductPrice\Helper\OldPrice;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template;

/**
 * The labels, information texts and the information line of the price of the product page, for the JavaScript that
 * adds them to the price box of Hyvä.
 */
class Price extends Template
{
    /**
     * @param Template\Context $context
     * @param Registry $registryHelper
     * @param FinalPrice $finalPriceHelper
     * @param OldPrice $oldPriceHelper
     * @param Information $informationHelper
     * @param Json $json
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Registry $registryHelper,
        protected FinalPrice $finalPriceHelper,
        protected OldPrice $oldPriceHelper,
        protected Information $informationHelper,
        protected Json $json,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the product of the page.
     *
     * @return Product|null
     */
    public function getProduct(): ?Product
    {
        $product = $this->registryHelper->registry('product');

        return $product instanceof Product ? $product : null;
    }

    /**
     * Returns the labels and texts of the product as JSON, in the format of the option prices of configurable products.
     *
     * Labels are plain text, information texts are HTML with the tags that the helper allows.
     *
     * @return string
     */
    public function getPricesJson(): string
    {
        $product = $this->getProduct();

        if ($product === null) {
            return '{}';
        }

        return $this->json->encode([
            'finalPrice'       => [
                'displayLabel' => $this->finalPriceHelper->getLabel($product, ''),
                'information'  => $this->finalPriceHelper->getInformation($product)
            ],
            'oldPrice'         => [
                'displayLabel' => $this->oldPriceHelper->getLabel($product, ''),
                'information'  => $this->oldPriceHelper->getInformation($product)
            ],
            'priceInformation' => [
                'displayLabel' => $this->informationHelper->getLabel($product, ''),
                'price'        => $this->informationHelper->getPrice($product)?->getValue(),
                'information'  => $this->informationHelper->getInformation($product)
            ]
        ]) ?? '{}';
    }
}
