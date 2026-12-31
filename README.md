<p align="center">
  <picture>
    <source media="(prefers-reduced-motion: reduce) and (prefers-color-scheme: dark)" srcset=".github/assets/loop-dark-still.webp">
    <source media="(prefers-reduced-motion: reduce)" srcset=".github/assets/loop-light-still.webp">
    <source media="(prefers-color-scheme: dark)" srcset=".github/assets/loop-dark.webp">
    <img src=".github/assets/loop-light.webp" alt="Looping 3D animation: three goods on pedestals, and the best price moves forward" width="480">
  </picture>
</p>

<h1 align="center">BestPrice for f-commerce</h1>

<p align="center">Your products on BestPrice, orders tracked with BestPrice 360, and the BestPrice badge.</p>

<p align="center">
  <a href="https://github.com/fossasoft/f-commerce-bestprice/releases/latest"><img src="https://img.shields.io/github/v/release/fossasoft/f-commerce-bestprice?style=flat-square&label=release&color=171717&labelColor=52525b" alt="Latest release"></a>
  <a href="https://f-commerce.io"><img src="https://img.shields.io/badge/f--commerce-2.9.0%20or%20newer-171717?style=flat-square&labelColor=52525b" alt="f-commerce: 2.9.0 or newer"></a>
  <a href="LICENSE.md"><img src="https://img.shields.io/badge/licence-GPL--3.0-171717?style=flat-square&labelColor=52525b" alt="licence: GPL-3.0"></a>
</p>

<p align="center">
  <a href="https://f-commerce.io">f-commerce.io</a> ·
  <a href="https://docs.f-commerce.io/extensions">Documentation</a> ·
  <a href="https://github.com/fossasoft/f-commerce-bestprice/releases/latest">Download</a> ·
  <a href="https://github.com/fossasoft/f-commerce-bestprice/issues">Report a problem</a> ·
  <a href="https://fossasoft.com">Fossasoft</a>
</p>

```sh
php fc package github https://github.com/fossasoft/f-commerce-bestprice
php fc extension install feed bestprice
php fc extension install analytics bestprice
```

## What it does

| | |
|---|---|
| **Product feed** | Stock, EAN, brand, sizes, color and attributes |
| **Without stock** | For each stock status: leave the products out, or list them with a longer delivery time |
| **BestPrice 360** | BestPrice learns which orders came from there, after the visitor accepts cookies |
| **The badge** | Show the BestPrice badge in your shop |
| **Languages** | English and Greek |

<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset=".github/assets/settings-dark.webp">
    <img src=".github/assets/settings-light.webp" alt="The settings page of BestPrice in the f-commerce admin" width="760">
  </picture>
</p>

## How it works

1. The shop writes an XML file with your products and makes it again every 30 minutes, when it is asked for.
2. BestPrice reads it from the address on the settings page.
3. When a visitor buys, BestPrice 360 reports the order.

## What you need

- f-commerce 2.9.0 or newer, with euro
- A shop account at BestPrice

## Install

**In the admin**

1. Open **Extensions > Installer > Add from GitHub** and paste:

   ```text
   https://github.com/fossasoft/f-commerce-bestprice
   ```

2. It adds two extensions: the feed in **Extensions > Extensions > Feeds** and BestPrice 360 in **Analytics**. Press **Install** beside the ones you want and then **Edit**.

**Over SSH**, in the shop's folder, run the commands at the top of this page.

**From a file:** download `bestprice.fcmod.zip` from the [latest release](https://github.com/fossasoft/f-commerce-bestprice/releases/latest) and upload it in **Extensions > Installer**. Keep the file name: it is the extension's code.

## The feed

Turn it on, save, and give the address on the settings page to BestPrice. It is an XML file that the shop makes again every 30 minutes, when it is asked for. Use the address of one language only.

| Setting | |
|---|---|
| Product number | The product ID or the model. Do not change it later: BestPrice would see new products. |
| Delivery time, in stock | For products with stock |
| Without stock | For each stock status: leave the products out, or list them with a longer delivery time. Choose a time only when the shop takes orders for them. |
| Options that are sizes | Each size goes with its own stock |
| Attribute that is the color | A product in many colors needs one product for each color |
| Leave out | Products, and categories with everything inside them |

Products without a picture, without a price, or not on sale are always left out. The brand comes from the manufacturer, and the MPN and EAN from the codes of the product; without an MPN the model is sent.

BestPrice reads the names of the fields when it sets up your shop. If it asks for a change, open an issue in this repository.

## BestPrice 360

Write the key that BestPrice gives you, or turn on only the badge. The shop loads the code only after the visitor accepts cookies, and leaves the extra cost of a payment method out of the total.

## Good to know

- It has not run with a real shop account yet. Ask BestPrice to check the feed when they set up your shop.

## Update

**Extensions > Installer > Check** looks for a new release here, then press **Update**. Your settings stay. To update by itself, turn on **Automatic updates** for the package and schedule this from the shop's folder:

```sh
php fc package auto-update
```

## Remove

Uninstall the feed in Extensions > Feeds and BestPrice 360 in Extensions > Analytics, then the package in Extensions > Installer.

## For developers

`./build.sh` writes `dist/bestprice.fcmod.zip` and its checksum. Raise the version in `package/install.json` for each release.

How extensions are made: [docs.f-commerce.io/extensions](https://docs.f-commerce.io/extensions).

## More for your shop

| | |
|---|---|
| Payments | [Piraeus Bank](https://github.com/fossasoft/f-commerce-piraeus-bank) · [myPOS](https://github.com/fossasoft/f-commerce-mypos) |
| Couriers | [ACS Courier](https://github.com/fossasoft/f-commerce-acs-courier) · [ELTA Courier](https://github.com/fossasoft/f-commerce-elta-courier) |
| Marketplaces and feeds | [Skroutz](https://github.com/fossasoft/f-commerce-skroutz) · [Product Feeds](https://github.com/fossasoft/f-commerce-product-feeds) |
| Analytics and ads | [Google Analytics and Ads](https://github.com/fossasoft/f-commerce-google) · [Meta Pixel](https://github.com/fossasoft/f-commerce-meta) · [TikTok Pixel](https://github.com/fossasoft/f-commerce-tiktok) |
| Search | [Smart Search](https://github.com/fossasoft/f-commerce-smart-search) |
| Alerts | [Telegram Alerts](https://github.com/fossasoft/f-commerce-telegram) |
| Languages | [Greek language pack](https://github.com/fossasoft/f-commerce-greek) |

The extensions that come with the shop are in the [catalog](https://f-commerce.io/marketplace).

## Licence

[GNU GPL version 3](LICENSE.md). This extension is made by Fossasoft. BestPrice did not make it and does not support it.

---

<p align="center">
  Made by <a href="https://fossasoft.com">Fossasoft</a> for <a href="https://f-commerce.io">f-commerce</a>, the free, open source shop you host yourself.<br>
  <a href="https://github.com/fossasoft/f-commerce">Source code</a> · <a href="https://docs.f-commerce.io">Documentation</a> · <a href="https://demo.f-commerce.io">Live demo</a> · <a href="https://discord.gg/4hR8AMYH6">Discord</a>
</p>
