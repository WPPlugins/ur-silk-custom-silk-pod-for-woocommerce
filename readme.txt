=== UR Silk: Custom Silk POD for WooCommerce ===
Contributors: ursilk
Tags: woocommerce, print on demand, dropshipping, custom silk, fulfillment
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Custom 100% mulberry silk scarves & silk pajamas print-on-demand and 100% blind dropshipping for WooCommerce stores.

== Description ==

**UR Silk: Custom Silk POD for WooCommerce** connects your WooCommerce store to [UR Silk Partners](https://partners.ursilk.com/) — a Hangzhou custom silk atelier operating since 2011 — for automated print-on-demand production, warehouse stock fulfillment, and 100% blind dropshipping of Grade 6A mulberry silk scarves and silk pajamas.

### Key Features

* **1-Click WooCommerce Connection:** Authorize your store using WooCommerce's native REST API approval flow — no manual API key copying needed.
* **1-Click Product Import (Zero Designs Needed):** Pull existing WooCommerce product photos, titles, and SKUs straight into UR Silk to complete silk specs (momme weight, size, hem, style).
* **Selective Variant Mapping:** Link individual silk scarf sizes or silk pajama sizes (S / M / L / XL) 1-to-1 to your Hangzhou stock. Other non-silk products in your store remain untouched.
* **Low-MOQ Samples & Bulk Warehouse Stock:** Order 1-piece samples or mixed-size bulk stock directly inside UR Silk Partners so paid customer orders ship quickly.
* **Automatic Paid Order Sync:** Paid WooCommerce orders (`processing`) containing mapped silk items sync automatically to your partner portal with live international shipping quotes.
* **100% Blind Fulfillment & 2-Way Carrier Tracking:** Parcels ship in neutral packaging with zero UR Silk branding or price invoices. Tracking numbers (USPS, DPD, Royal Mail, FedEx) sync back to your WooCommerce store automatically and display cleanly on your customer order page and Completed Order email.
* **WooCommerce HPOS Compatible:** Fully compatible with WooCommerce High-Performance Order Storage.

== External Services ==

This plugin connects your WooCommerce store to the external **UR Silk Partners** fulfillment service to enable custom silk manufacturing, order synchronization, and carrier tracking updates:

* **UR Silk Partners Portal** (`https://partners.ursilk.com/`) — Used when a store administrator clicks "Connect to UR Silk Partners" to link their store via WooCommerce REST API authorization, map products, manage Hangzhou silk inventory, and receive order/tracking updates.
* **UR Silk Edge Webhook Relay** (`https://ursilk-pod-gateway.pages.dev/`) — Used exclusively to receive WooCommerce REST API authorization callbacks and signed `order.updated` webhooks on behalf of `partners.ursilk.com`.

No data is transmitted to UR Silk until a store administrator explicitly authorizes the connection via WooCommerce's built-in REST API approval screen. When connected, product catalog details, shipping details for paid orders containing mapped silk products, and outbound shipment tracking updates are exchanged strictly for order fulfillment.

* Website: [https://ursilk.com/](https://ursilk.com/)
* Privacy Policy: [https://partners.ursilk.com/privacy-policy/](https://partners.ursilk.com/privacy-policy/)
* Support: bush@ursilk.com

== Installation ==

1. Install and activate **UR Silk: Custom Silk POD for WooCommerce** from the WordPress Plugin Directory (WooCommerce must be active).
2. Go to **WooCommerce -> UR Silk POD** in your WordPress Admin.
3. Click **Connect to UR Silk Partners**, sign in or create a free partner account, and approve WooCommerce REST API access.
4. Map your WooCommerce silk products/variants to your UR Silk designs and save.

== Frequently Asked Questions ==

= Is the plugin free to install? =

Yes. Installing this plugin and connecting your WooCommerce store to UR Silk Partners is completely free. You only pay UR Silk for physical silk production (samples or bulk stock) and international shipping when orders are fulfilled.

= Will my customers ever see UR Silk branding or pricing? =

No. Fulfillment is 100% blind — UR Silk never emails your buyers and never includes price invoices or UR Silk logos in parcels. Carrier tracking syncs back to your own WooCommerce store so your store notifies your customers.

= What if I also sell non-silk products from other suppliers? =

Only products and variations you explicitly link in UR Silk Partners are synced. All unlinked products in your WooCommerce store are ignored.

= Does this plugin work with WooCommerce HPOS? =

Yes, it declares and supports WooCommerce High-Performance Order Storage (HPOS) as well as legacy order storage.

== Screenshots ==

1. 1-click store connection and buyer tracking settings under WooCommerce -> UR Silk POD.
2. Selective product & size variant mapping inside UR Silk Partners.
3. Automatic carrier tracking sync displayed on WooCommerce orders.

== Changelog ==

= 1.0.0 =
* Initial release with 1-click WooCommerce REST API connection, HPOS compatibility, admin order tracking metabox, and blind customer order/email tracking display.
