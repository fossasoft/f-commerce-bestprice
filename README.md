# BestPrice for f-commerce

- Product feed with stock, EAN, brand, sizes, color and attributes
- BestPrice 360: BestPrice learns which orders came from there
- The BestPrice badge
- English and Greek

Needs f-commerce 2.9.0 or newer, and euro.

## Install

In the admin, open **Extensions > Installer > Add from GitHub** and paste `https://github.com/fossasoft/f-commerce-bestprice`. It adds two extensions: the feed in **Extensions > Extensions > Feeds** and BestPrice 360 in **Analytics**. Press **Install** beside the ones you want and then **Edit**.

Or over SSH, in the shop's folder:

```sh
php fc package github https://github.com/fossasoft/f-commerce-bestprice
php fc extension install feed bestprice
php fc extension install analytics bestprice
```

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

## Build

`./build.sh` writes `dist/bestprice.fcmod.zip` and its checksum. Raise the version in `package/install.json` for each release.

This extension is made by Fossasoft. BestPrice did not make it and does not support it.
