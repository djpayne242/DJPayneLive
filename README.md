# Dj Payne Live — djpayne.live

A modern, dark, sophisticated booking website for **Dj Payne Live**, built for WordPress + WooCommerce (what djpayne.live already runs).

| Folder | What it is |
|---|---|
| `djpayne-live-theme/` | The website design: Home, Services, About, Book, Contact, header/footer, mobile menu. |
| `djpayne-bookings/` | The booking engine: packages, services and add-ons, live pricing, instant invoices, credit-card payment (deposit or full), and the DJ dashboard. |
| `dist/` | Ready-to-upload ZIP files of both. |

## What customers get
1. **Choose** a package (or build their own from DJ, MC, sound, booths, lighting and effects) and see the price update live.
2. **Event details**: date (fully booked dates are refused), start/end time (extra hours priced automatically), guests and venue.
3. **Their details** + optional 25% new-client discount → **an invoice is created instantly** (e.g. `DJP-2026-0001`) and emailed to them.
4. On the invoice page they **pay a 50% deposit or the full amount by credit card**, and can come back to the same link to pay the balance. The invoice can be printed or saved as PDF.

## What the DJ gets (WordPress admin → **DJ Bookings**)
- **Bookings & Invoices**: upcoming events, outstanding balance, money collected this month; open any booking for client/event details, payments, and history.
- **New invoice** (on the spot): pick items, add custom lines (travel, etc.) and discounts, watch the total live, then **Create & take card payment** (hand the phone/tablet to the client), **Create & email**, or just create and copy the link for WhatsApp/text.
- Record **cash / bank transfer** payments, cancel or edit invoices.
- **Packages & Services**: edit prices, hours, photos and "what's included" lists.
- **Settings**: deposit %, new-client discount, VAT, bookings per day, blocked dates, minimum notice, invoice prefix, terms.

## Install on djpayne.live
1. **Back up the site** first (your host's backup tool or a plugin like UpdraftPlus).
2. WordPress admin → **Plugins → Add New → Upload** → `dist/djpayne-bookings.zip` → Activate. (This creates the starter packages and services.)
3. **Appearance → Themes → Add New → Upload** → `dist/djpayne-live-theme.zip` → Activate. (This creates/uses the Home, Services, About, Book and Contact pages and the main menu. Old `/request-quote/` and `/pricing/` links redirect to the new pages.)
4. **Turn on card payments**: WooCommerce → Settings → **Payments** → enable a card gateway that supports The Bahamas (e.g. PayPal Payments — accepts cards without a PayPal account, or your bank's gateway such as First Atlantic Commerce / Plug'n Pay). Invoices are paid through WooCommerce's secure "Pay for order" page, so any WooCommerce card gateway works.
5. **Email**: install an SMTP plugin (e.g. WP Mail SMTP) so invoice and receipt emails reliably reach inboxes.
6. Review **DJ Bookings → Packages & Services** and **Settings**, and **Appearance → Customize → DJ Payne Live** (phone, hours, hero text, social links).
7. Elementor pages: the new theme renders Home/Services/About/Contact/Book itself, so you can deactivate Elementor and Forminator when you're happy.

## Shortcodes
- `[djp_booking]` — booking form (already on the Book page)
- `[djp_packages]` — package cards
- `[djp_services kind="service,addon" limit="8"]` — service cards

## Development / testing
Tested locally on WordPress 6.x + WooCommerce with a test card gateway: online booking, live pricing, 25% discount, extra-hour pricing, invoice creation, deposit + balance card payments, on-the-spot admin invoices, cash payments, and layouts at 390/412/768/1280/1440 px.
