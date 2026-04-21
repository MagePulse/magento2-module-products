# MagePulse Products Magento 2 Module

[![License][ico-license]][link-license]
[![Total Downloads][ico-downloads]][link-downloads]
[![Latest Stable Version][ico-version]][link-version]

This module adds product counts, type breakdown, stock status, and category totals to the MagePulse Collector payload.

## Payload

Data is collected under the `products` key within the `mainGroup` of the MagePulse Collector payload:

```json
{
  "products": {
    "total_enabled": 150,
    "total_disabled": 25,
    "by_type": {
      "simple": 120,
      "configurable": 30,
      "virtual": 10,
      "bundle": 8,
      "downloadable": 5,
      "grouped": 2
    },
    "out_of_stock": 8,
    "total_categories": 45,
    "visible_in_catalogue": 160
  }
}
```

### Fields

| Field | Type | Description |
| --- | --- | --- |
| `total_enabled` | `int` | Count of enabled products |
| `total_disabled` | `int` | Count of disabled products |
| `by_type` | `object` | Product counts keyed by product type ID (e.g. `simple`, `configurable`) |
| `out_of_stock` | `int` | Count of stock-managed items currently out of stock |
| `total_categories` | `int` | Count of categories (excludes root category) |
| `visible_in_catalogue` | `int` | Count of products visible in catalogue or both catalogue and search |

[ico-license]: https://poser.pugx.org/magepulse/magento2-module-products/license
[ico-downloads]: https://poser.pugx.org/magepulse/magento2-module-products/downloads
[ico-version]: https://poser.pugx.org/magepulse/magento2-module-products/v/stable

[link-license]: ./LICENSE.md
[link-downloads]: https://packagist.org/packages/magepulse/magento2-module-products
[link-version]: https://packagist.org/packages/magepulse/magento2-module-products
