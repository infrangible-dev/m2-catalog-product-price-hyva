# Infrangible Catalog Product Price Hyvä

Shows the labels, information texts and the information line of `infrangible/m2-catalog-product-price` in stores with a
Hyvä theme.

## How it works

- On product pages, a script adds them to the price box of Hyvä. For configurable products they change with the selected
  variant.
- In product lists, the base module renders them; the styles show the labels of special prices, which Hyvä hides.
- Labels are plain text. Information texts may contain the HTML tags that the base module allows, for example links.
- Layout changes are in `hyva_` layout handles, so stores with other themes in the same installation are not affected.
- Inline scripts are registered with the Content Security Policy of Hyvä, so the module also works with the CSP
  version of the theme.
- The styles are plain CSS for Tailwind CSS 3 (Hyvä 1.3) and 4 (Hyvä 1.4 and newer).

## Configuration

The module has no settings of its own, it uses the ones of `infrangible/m2-catalog-product-price`.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer
- Hyvä Theme 1.3.11 or newer
- `infrangible/m2-catalog-product-price` 2.0

## Installation

```bash
composer require infrangible/m2-catalog-product-price-hyva
bin/magento module:enable Infrangible_CatalogProductPriceHyva
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

Generate the styles of the Hyvä theme again afterwards (`bin/magento hyva:config:generate`, then `npm run build` in the
folder `web/tailwind` of the theme).

## License

Infrangible Catalog Product Price Hyvä is licensed under the MIT License - see the LICENSE file for details.
