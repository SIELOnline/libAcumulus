Requirements for the Acumulus web shop extensions
=================================================

Note that this information will be updated regularly but will be out-of-date
even faster. So the quick changelog here should give you an idea of the
recentness of this information.

Quick changelog:
- System requirements: valid for our version 8.7.
- Supported shops and versions: December 2025.
- Supported PHP versions: December 2025.

System Requirements
-------------------

- PHP:
    * Minimum version: 8.2, older versions WILL fail.
    * Recommended version: 8.3 or newer. Soon, shortly after security support for 8.2 stops 
      8.3 will become our minimally required version.
    * See the PHP versions table further below for which PHP versions can be used for
      which shop (version).
- Database:
    * MySQL: 5.6 or later.
    * MariaDB: 10.0 or later.

Supported shops and versions
----------------------------
The tags below are also used further on in this overview to indicate to which
shop(s) a change applies (if no tag is mentioned, ALL may be assumed).

Notes:

- The supported versions column is tricky:
  - We only use the latest (locally installed) version of a shop for testing. New features
    of our module may, unknowingly, use features of the shop that are only available as of
    the version used for testing. This can occur, because it is often not clear when a new
    API feature became available.
- VirtueMart 4.6.0 has not yet been tested but will be in the (near) future.
- Joomla 6 has not yet been tested but will be in the (near) future.

| Tag | Shop             | Version used for testing | Supported versions                  |
|-----|------------------|--------------------------|-------------------------------------|
| ALL | All webshops.    |                          |                                     |
| HS  | HikaShop (JOO)   | 6.1.0 (starter)          | >= 4.0.0                            |
| JOO | Joomla (+ HS)    | 5.4.0                    | >= 4.2.5                            | 
| MA  | Magento          | 2.4.9 (community)        | >= 2.4, 2.3 might still work        |
| OC  | OpenCart         | ~~3.0.3.9~~              | >= 3.0.3.9                          |
|     |                  | 4.0.2.3                  | >= 4.0                              |
| PS  | PrestaShop       | 9.2.0 (and 9.0.0)        | >= 8.1                              |
| VM  | VirtueMart (JOO) | 4.4.4                    | >= 4.0.5                            |
| JOO | Joomla (+ VM)    | 5.4.0                    | >= 4.2.5                            |
| WHM | WHMCS            | 9.0.8                    | >= 9.0.8                            |
| WC  | WooCommerce      | 11.3.1                   | >= 5.0 (9.1 for stock management!)  |
|     | WordPress        | 7.1.5                    | >= 5.9 (earlier versions WILL fail) |

Supported PHP versions
----------------------
This is an overview of which PHP versions can be used with the supported shops.

Notes:
- PHP 8.6 has not yet been used in testing.
- Latest, or almost latest, point releases are used of the listed PHP versions.
- WooCommerce is listed in combination with the WordPress version used at that moment.
  Note that most warnings on PHP 8.4+ come from other (popular) plugins, though
  WooCommerce itself also emitted some warnings.
- Other installed plugins/modules may not have been updated to the latest PHP version as
  supported by the shop or our plugin, or may already require a newer version than the
  shop does. This table cannot keep track of that.
- HikaShop changelog: 4.7.2 first fix mentioning 8.2; 5.1.0 last fix mentioning 8.2
- HikaShop changelog: 5.1.1 first fix mentioning 8.3; 6.0.0 last fix mentioning 8.3
- HikaShop changelog: 6.0.0 first fix mentioning 8.4;
- Joomla 5.4 still emits quite some warnings on 8.4.
- OpenCart 3.0.3.9 is not said to be compatible with PHP 8.2, so will no longer be
  supported. However, since, version 3.0.4.1 has been released which is said to be
  compatible with PHP 8.x: we will test that and update the table below.  

| Tag | Shop Version      | 8.2 | 8.3 | 8.4 | 8.5 | Remarks                                       |
|-----|-------------------|-----|-----|-----|-----|-----------------------------------------------|
| JOO | 4.4.6             | ❓   | ❓   | ❓   | ❓  |                                               |
| JOO | 5.4               | ✅   | ✅   | ❌   | ❓  | Warnings on PHP8.4+ (Implicit nullable types) |
| HS  | 6.1.0 (starter)   | ✅   | ✅   | ❌   | ❓  |                                               |
| MA  | 2.4.9 (community) | ✅   | ✅   | ✅   | ✅  |                                               |
| OC  | ~~3.0.3.9~~       | ❌   | ❌   | ❌   | ❓  | 3.0.3.9 is said to be compatible with PHP 8.1 |
|     | 4.0.2.3           | ❓   | ❓   | ❓   | ❓  |                                               |
|     | 4.1.0.3           | ✅   | ✅   | ❓   | ❓  |                                               |
| PS  | 9.2               | ✅   | ✅   | ✅   | ✅  |  |
| VM  | 4.4.8             | ✅   | ✅   | ✅   | ❓  | Warnings on PHP8.4+ (Implicit nullable types) |
| WHM | 9.0.8             | ✅   | ✅   | ✅   | ❓  |
| WC  | 10.3.3            | ✅   | ✅   | ✅   | ✅  | Warnings on PHP8.4+ (Implicit nullable types) |
