<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductPriceHyva\Test\Unit\Block;

use Infrangible\CatalogProductPrice\Helper\FinalPrice;
use Infrangible\CatalogProductPriceHyva\Block\Item;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template\Context;
use PHPUnit\Framework\TestCase;

/**
 * Tests whether products in product lists show the label of their final price.
 */
class ItemTest extends TestCase
{
    /**
     * A configured label is shown.
     *
     * @return void
     */
    public function testHasLabel(): void
    {
        $item = $this->createItem('Our price');
        $item->setProduct($this->createStub(Product::class));

        $this->assertTrue($item->hasFinalPriceLabel());
    }

    /**
     * Without configured label, the label stays hidden.
     *
     * @return void
     */
    public function testHasNoLabel(): void
    {
        $item = $this->createItem('');
        $item->setProduct($this->createStub(Product::class));

        $this->assertFalse($item->hasFinalPriceLabel());
    }

    /**
     * Without product, there is no label.
     *
     * @return void
     */
    public function testHasNoLabelWithoutProduct(): void
    {
        $item = $this->createItem('Our price');

        $this->assertNull($item->getProduct());
        $this->assertFalse($item->hasFinalPriceLabel());
    }

    /**
     * Creates the block with the label of the final price.
     *
     * @param string $label
     *
     * @return Item
     */
    private function createItem(string $label): Item
    {
        $finalPriceHelper = $this->createStub(FinalPrice::class);
        $finalPriceHelper->method('getLabel')->willReturn($label);

        return new Item($this->createStub(Context::class), $finalPriceHelper);
    }
}
