<div align="center">

**English** · [Français](README.fr.md)

# Maxcode Product Question for Magento 2

**A "Have a question about this product?" block on the product page that opens your contact form with the product already mentioned. Free, no core override.**

![License: free EULA](https://img.shields.io/badge/license-free%20EULA-1E4FA3)
![Magento 2.4](https://img.shields.io/badge/Magento-2.4.x-F26322)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4)
![Packagist](https://img.shields.io/packagist/v/maxcode/module-product-question?color=0F1E4D)

</div>

## What it does

- **A question block on every product page**, at the bottom of the buying column: a title, a short text and a
  button.
- **The contact form opens with the message already started**: product name and reference. Your customer only
  has to write the question, and you know which product it is about.
- **Signed links.** The pre-filled message only appears for a link issued by the product page. A forged address
  pre-fills nothing and reveals no product (useful when some products are reserved for certain customers).
- **Editable texts**: title, text and button label, for each store view. Left empty, a default text is used.
- **Works with your theme.** The block keeps a fixed name, so a theme can move it; the contact form works as
  long as its message field keeps the `comment` id.
- **Translated** into English and French. **Unit tests** included.

## Installation

```bash
bin/magento maintenance:enable
composer require "maxcode/module-product-question:*"
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy fr_FR en_US
bin/magento cache:flush
bin/magento maintenance:disable
```

- **Update**: the same commands, with `composer update "maxcode/*"` instead of the `composer require` line.
- Replace `fr_FR en_US` with the languages of your store and its admin.
- Developer mode: skip `setup:di:compile` and `setup:static-content:deploy`.

The module has no database schema. Requirements: Magento Open Source or Adobe Commerce 2.4.x, PHP 8.2 or later.

## Usage

Go to **Stores > Configuration > Maxcode by eBusiness360.fr > Product Question**:

| Setting | Role |
|---|---|
| Show the question block on product pages | turns the block on or off |
| Title, Text, Button label | texts of the block, per store view (empty = default text) |

Open a product page, click the button: the contact form shows a message such as
*My question is about the product "Name" (ref. SKU):*.

## For developers

| Piece | Role |
|---|---|
| `view/frontend/layout/catalog_product_view.xml` | the block `maxcode.product.question` in `product.info.main` |
| `view/frontend/layout/contact_index_index.xml` | pre-fills the `comment` field of the contact form |
| `ViewModel/ProductQuestion` | settings, link and message |
| `Model/LinkSigner` | signs the link with the site's encryption key |

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License and support

Free for any number of Magento installations that you own or operate. You receive the full source code and may
adapt it to your needs; redistribution is not allowed. See [LICENSE](LICENSE) (free-module EULA).

Provided as is, **without support or update commitment**. For questions and paid services:
[ebusiness360.fr](https://www.ebusiness360.fr/contact/).
