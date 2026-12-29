=== PDFJuggle — PDF Tools ===
Contributors: prashant9745
Tags: pdf, pdf tools, merge pdf, split pdf, compress pdf
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add free & premium PDF tool cards (Merge, Split, Compress, PDF to Word, Sign, OCR and more) to any page with a shortcode. Connect your PDFJuggle account to unlock premium tools.

== Description ==

PDFJuggle gives your visitors one-click access to 24 popular PDF tools from [pdfjuggle.com](https://pdfjuggle.com) — Merge PDF, Split PDF, Compress PDF, PDF to Word, Word to PDF, PDF to Excel, PDF to JPG, JPG to PDF, Sign PDF, OCR, Protect PDF, Rotate PDF, Extract Pages, Delete Pages, AI Summarizer, Translate PDF, Edit PDF, Watermark PDF, Page Numbers, PDF to PPT, Excel to PDF, Compress Image, Background Remover and QR Code Generator.

**How it works (please read):** this plugin adds tool cards/buttons to your pages. When a visitor clicks a card, the tool opens on pdfjuggle.com and the file is processed **in the visitor's own browser** — files are never uploaded to your WordPress site or to any server.

**Free vs Premium:**

* **Free tools** (18 of 24) work for every visitor with no account — Merge, Split, Compress, PDF to Word, Word to PDF, PDF to Excel, PDF to JPG, JPG to PDF, Rotate, Extract Pages, Delete Pages, Watermark, Page Numbers, PDF to PPT, Excel to PDF, Compress Image, Background Remover and QR Code Generator. Free use on pdfjuggle.com includes a daily limit.
* **Premium tools** (6 of 24) — Sign PDF, OCR (Scan to Text), Protect PDF, AI Summarizer, Translate PDF and Edit PDF — are marked with a gold PREMIUM badge. They stay locked (lock icon, linking to the pricing page) until you connect a PDFJuggle Premium account in Settings → PDFJuggle.

**Connecting your account:** buy Premium on [pdfjuggle.com](https://pdfjuggle.com/pricing), then connect the same account here with your email + password, or with the plugin code from your PDFJuggle profile. The settings page then shows your plan, purchase date, expiry date and days left, with Renew, Refresh status and Disconnect buttons. Your password is sent securely to PDFJuggle once during connection and is never stored on your site; only an access token and your plan status are saved.

**Features:**

* Shortcode `[pdfjuggle]` — a clean grid of tool cards with icons, descriptions and FREE / PREMIUM badges.
* Shortcode `[pdfjuggle_tool slug="merge-pdf"]` — a single tool card/button.
* Settings page (Settings → PDFJuggle): connect your account, choose which tools to show, accent colour, and whether tools open in a new tab.
* No tracking. The only external requests are the account connection/status calls to pdfjuggle.com that you trigger from the settings page.

== Installation ==

1. Upload the `pdfjuggle` folder to `/wp-content/plugins/`, or install the ZIP from Plugins → Add New → Upload Plugin.
2. Activate the plugin through the Plugins menu in WordPress.
3. Go to Settings → PDFJuggle to choose which tools to show.
4. Add `[pdfjuggle]` to any post or page.
5. (Optional) Connect your PDFJuggle Premium account in Settings → PDFJuggle to unlock the premium tools.

== Frequently Asked Questions ==

= Does this plugin process PDFs on my server? =
No. The plugin only shows tool cards. Processing happens on pdfjuggle.com in the visitor's browser; files never leave the visitor's device.

= Does the plugin collect any data? =
No tracking of any kind. The plugin stores only its own display settings in your WordPress options table. If you connect a PDFJuggle account, it also stores an access token and your plan status (plan, purchase/expiry dates). The only external requests are the account login/status/logout calls to pdfjuggle.com that you trigger yourself from the settings page.

= Which tools are free and which are premium? =
Free: Merge PDF, Split PDF, Compress PDF, PDF to Word, Word to PDF, PDF to Excel, PDF to JPG, JPG to PDF, Rotate PDF, Extract Pages, Delete Pages, Watermark PDF, Page Numbers, PDF to PPT, Excel to PDF, Compress Image, Background Remover, QR Code Generator. Premium: Sign PDF, OCR (Scan to Text), Protect PDF, AI Summarizer, Translate PDF, Edit PDF.

= How does Premium work with this plugin? =
Buy Premium on pdfjuggle.com with your email address, then connect that same account in Settings → PDFJuggle (email + password, or your plugin code). Once connected, the premium tool cards unlock for your visitors and open the tools directly. The settings page shows your plan, when you purchased, when it expires and how many days are left, plus a Renew button.

= What is a plugin code? =
A plugin code is an alternative way to connect your PDFJuggle account without typing your password. You can find it in your profile on pdfjuggle.com. Enter your email and the code under "Use a plugin code instead" in Settings → PDFJuggle.

= Is my PDFJuggle password stored on my site? =
No. Your password is sent securely (HTTPS) to PDFJuggle once when you connect, and is never saved. Only the returned access token and your plan status are stored.

= Can I choose which tools are shown? =
Yes — in Settings → PDFJuggle, or per-shortcode with the `tools` attribute, e.g. `[pdfjuggle tools="merge-pdf,split-pdf,compress-pdf" columns="3"]`.

= Is it free? =
Yes — the plugin and 18 of the 24 tools are free. The 6 premium tools need a PDFJuggle Premium account, and free tool use on pdfjuggle.com includes a daily limit.

== Screenshots ==

1. Tool card grid added with the [pdfjuggle] shortcode, with FREE and PREMIUM badges.
2. Settings page (Settings → PDFJuggle) with connected Premium account profile.

== Changelog ==

= 1.2.2 =
* First WordPress.org release.
* Tool and pricing links updated to current pdfjuggle.com URLs.

= 1.1.0 =
* Professional redesign: tool cards now have icons, descriptions, FREE / PREMIUM badges and hover effects.
* Free vs Premium: Sign PDF, OCR, Protect PDF, AI Summarizer, Translate PDF and Edit PDF are Premium tools and stay locked until a Premium account is connected.
* New account section: connect your PDFJuggle account with email + password or a plugin code; profile card shows plan, purchase date, expiry date, days left with progress bar, Renew / Refresh status / Disconnect.
* Settings page redesigned into Account, Tools and Display sections.

= 1.0.0 =
* Initial release: [pdfjuggle] and [pdfjuggle_tool] shortcodes, settings page, 24 tools.
