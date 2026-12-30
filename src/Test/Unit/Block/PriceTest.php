<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductPriceHyva\Test\Unit\Block;

use FeWeDev\Base\Json;
use Infrangible\CatalogProductPrice\Helper\FinalPrice;
use Infrangible\CatalogProductPrice\Helper\Information;
use Infrangible\CatalogProductPrice\Helper\OldPrice;
use Infrangible\CatalogProductPriceHyva\Block\Price;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product;
use Magento\Framework\Pricing\Amount\AmountInterface;
use Magento\Framework\View\Element\Template\Context;
use PHPUnit\Framework\TestCase;

/**
 * Tests the labels and texts of the price for the JavaScript of the product page.
 */
class PriceTest extends TestCase
{
    /**
     * The JSON has the format of the option prices of configurable products.
     *
     * @return void
     */
    public function testReturnsPrices(): void
    {
        $this->assertSame(
            [
                'finalPrice'       => ['displayLabel' => 'Now', 'information' => 'incl. VAT'],
                'oldPrice'         => ['displayLabel' => 'Before', 'information' => ''],
                'priceInformation' => ['displayLabel' => 'RRP', 'price' => 12.5, 'information' => '']
            ],
            json_decode($this->createPrice($this->createStub(Product::class))->getPricesJson(), true)
        );
    }

    /**
     * Without product, the JSON is an empty object.
     *
     * @return void
     */
    public function testReturnsEmptyObjectWithoutProduct(): void
    {
        $this->assertSame('{}', $this->createPrice(null)->getPricesJson());
    }

    /**
     * Creates the block for the product of the page.
     *
     * @param Product|null $product
     *
     * @return Price
     */
    private function createPrice(?Product $product): Price
    {
        $registryHelper = $this->createStub(Registry::class);
        $registryHelper->method('registry')->willReturn($product);

        $finalPriceHelper = $this->createStub(FinalPrice::class);
        $finalPriceHelper->method('getLabel')->willReturn('Now');
        $finalPriceHelper->method('getInformation')->willReturn('incl. VAT');

        $oldPriceHelper = $this->createStub(OldPrice::class);
        $oldPriceHelper->method('getLabel')->willReturn('Before');
        $oldPriceHelper->method('getInformation')->willReturn('');

        $amount = $this->createStub(AmountInterface::class);
        $amount->method('getValue')->willReturn(12.5);

        $informationHelper = $this->createStub(Information::class);
        $informationHelper->method('getLabel')->willReturn('RRP');
        $informationHelper->method('getPrice')->willReturn($amount);
        $informationHelper->method('getInformation')->willReturn('');

        return new Price(
            $this->createStub(Context::class),
            $registryHelper,
            $finalPriceHelper,
            $oldPriceHelper,
            $informationHelper,
            new Json()
        );
    }
}
