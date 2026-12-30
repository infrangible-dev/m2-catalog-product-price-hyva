# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer, PHP 8.1 or newer and Hyvä Theme 1.3.11 or newer. Use version 1.x for older
  versions.
- Requires `infrangible/m2-catalog-product-price` 2.0.
- `Block\Price::getProductData()` is replaced by `getPricesJson()`, with the format of the option prices of configurable
  products. `Block\Item::getProduct()` and `Block\Price::getProduct()` return null without product.
- The global JavaScript functions `updateFinalPrice()`, `updateOldPrice()`, `updateInformation()` and
  `waitForPriceElement()` are removed.
- Added elements have own CSS classes: `catalog-product-price-label`, `catalog-product-price-information` and
  `catalog-product-price-line`.
- `hyva-themes/magento2-default-theme` is no longer required, so the module also works with the CSP version of the
  theme.

### Changed

- The layout updates only apply to Hyvä themes.
- Labels are added as text, not as HTML.
- Product lists need no script for every product.

### Fixed

- Product lists keep the configured label when a variant with a special price is selected.

### Added

- Unit tests.
