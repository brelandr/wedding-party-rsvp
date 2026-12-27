=== Wedding RSVP – Wedding Guest List, Meal Choices & RSVP Tracker ===
Contributors: brelandr
Tags: wedding, rsvp, guest list, wedding rsvp, meal choices
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 8.5.23
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

RSVP guest list for WordPress: personal invite links, meals, guest hub, CSV export, event capacity with a waitlist, and dashboard filters.

== Description ==

**[Live preview: Wedding Party RSVP Pro (Premium demo on InstaWP)](https://app.instawp.io/launch?s=wedding-rsvp-pro-demo&d=v2)** — open a temporary site with the full premium plugin pre-installed; no purchase required.

Stop chasing replies across group chats and reconciling spreadsheets the week before the wedding. Wedding Party RSVP gives planners and couples a single guest list inside WordPress—every RSVP, headcount, and meal note in one place from save-the-date to seating.

**Prefer a hosted wedding website?** The optional [Wedding RSVP site builder](https://weddingrsvp.pro) at weddingrsvp.pro provisions a branded subdomain with templates and this RSVP stack included. Self-hosted WordPress (this free plugin, with or without Pro) remains fully supported.

* **Less stress for your planning team** – Shared visibility in wp-admin replaces emailed spreadsheet copies.
* **Fewer last-minute surprises** – Clear statuses and follow-up help you confirm attendance earlier for catering and rentals.
* **Confidence at the venue** – One accurate count for who is attending, meals, and plus ones.
* **Faster setup** – Getting started checklist, Next steps for pending RSVPs, straggler filters (missing email, phone, or address), plus **Live demo** (WordPress Playground) and **Try Premium** (InstaWP) links on the Plugins screen.

**Companion apps (free):** **Wedding RSVP Companion** for iOS and Android works with this free plugin—coordinators and guests connect from **Wedding RSVP → Mobile App** (site URL, connect link, hub join link, or **Connect to Wedding RSVP App Network** for a short join code). No Pro license is required for core dashboard, guest list, and personal-link RSVP. [Apple App Store](https://apps.apple.com/us/app/wedding-rsvp-companion/id6797964225) and [Google Play](https://play.google.com/store/apps/details?id=pro.weddingrsvp.companion). With **Pro**, guests can upload photos they took during the event. Pro also adds reminders, push alerts, seating, and AI.

**Wedding Guest Bingo (included with Pro):** People who purchase Wedding Party RSVP Pro also receive Wedding Guest Bingo. It prints a QR code for each household. Guests scan it with their phone camera and tick a 5×5 card of other guests in the browser. It is a separate WordPress plugin, not a screen in the App Store or Google Play apps.

Guests open a **personal invitation link** (Party ID plus secure invite code) so households RSVP together. Collect adult entrée choices and dietary notes, set an **event capacity** so extra yes replies go on a waitlist, and **export** the guest list when catering or your venue needs numbers.

**Gift registry links:** Under **Wedding RSVP → Settings → Frontend Display**, add registry URLs (Amazon, Zola, etc.). Guests see them on the public RSVP page after opening their household with the personal invitation link.


== Try It Live - Preview This Plugin Instantly ==

Experience Wedding Party RSVP without installation: the blueprint installs the plugin from **WordPress.org**, creates sample guests (including dietary notes and dessert choices on **DAVIS-005**), sets event details for the **guest hub**, and sets the site homepage to a **Wedding RSVP** page with the `[wedding_rsvp_form]` shortcode. Log in as **admin** / **password** to explore wp-admin (e.g. **Wedding RSVP**).

[Preview on WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/brelandr/wedding-party-rsvp/main/blueprint.json)

The same blueprint ships in the plugin package as `blueprint.json` (repository root) and `assets/blueprints/blueprint.json`. WordPress.org also serves a copy from the plugin SVN for directory integration. **Example households** in the demo: `SMITH-001`, `JONES-002`, `DAVIS-005`. Open each from the personal invitation links on the demo RSVP page (Party ID plus invite code).

**Preview the premium plugin** — try Wedding Party RSVP Pro on a temporary demo site (no purchase required; hosted by InstaWP):

[Preview Wedding Party RSVP Pro on InstaWP](https://app.instawp.io/launch?s=wedding-rsvp-pro-demo&d=v2)

For a short visual overview of setup and the admin dashboard, see the walkthrough on the [plugin information page](https://landtechwebdesigns.com/wedding-party-rsvp-wordpress-plugin/) or the [Wedding RSVP YouTube channel](https://www.youtube.com/@Wedding-RSVP) (how-to videos for install, guest list, and day-to-day use).

== Screenshots ==

1. Public RSVP: guests open their personal invitation link to load the form (works with any WordPress theme).
2. Public RSVP: meal choices and dietary options after opening a personal invite link.
3. Admin dashboard with guest statistics and quick filters.
4. General settings: RSVP page URL, welcome title, and deadline.
5. Free plugin: Email and SMS screens link to Pro for batch invites (Pro adds sending from WordPress).
6. Embedding the RSVP form with the shortcode on a page.
7. Mobile-friendly guest list and actions in wp-admin.

Key Features (Free Version):

Guest Management: Add, edit, and delete unlimited guests.

Adult Menu Choices: Create and manage entrée options for your reception.

Dietary Restrictions: Guests can note allergies (Gluten Free, Vegan, etc.).

Dashboard Statistics: View real-time stats on accepted, declined, pending, and waitlisted RSVPs.

Event Capacity & Waitlist: Set a guest cap so extra yes replies go on a waitlist instead of overbooking your venue. Declines always get through, and you can offer a seat to a waitlisted guest in one click.

Mobile Friendly: Fully responsive Admin Dashboard.

Companion Mobile Apps: **Wedding RSVP Companion** for iOS and Android connects to this plugin via **Wedding RSVP → Mobile App**—no Pro license and no separate app subscription. Coordinators use Sign in on website; guests use the Party ID and invite code from their personal RSVP link. [Apple App Store](https://apps.apple.com/us/app/wedding-rsvp-companion/id6797964225) and [Google Play](https://play.google.com/store/apps/details?id=pro.weddingrsvp.companion). With Pro, guests can upload photos they took during the event.

Security: Built with WordPress best practices for data sanitization and escaping. Report vulnerabilities: https://weddingrsvp.pro/security/

**Admin menu visibility:** On **Wedding RSVP → Settings**, administrators can turn individual tools on or off (paste import, menu editor, gifts/thank-you, client summary, vendor packet, follow-up & day-of, caterer portal, audit log, and more) for a cleaner wp-admin. Pro sites use Pro’s module settings when licensed.

**Magic links (caterer portal & client summary):** Shared read-only URLs use a long random token in the link, not a WordPress login or nonce. Protect them like passwords: use HTTPS only, avoid sharing in public channels, revoke or regenerate if a link leaks, and set an expiry when possible.

Pro Features:
Upgrade to the Pro version to unlock:

Child Management: Track children and assign specific child meals.

Full Menu Course: Add Appetizers, Hors d'oeuvres, and Desserts (Pro 2.2.4+) with customizable menu section labels on the public form.

Registry Setup Wizard: Guided steps on **Registry hub** to pick stores (Amazon, Target, Walmart, Zola, and more), open each store’s registry-creation page, paste the links back, and show them on your RSVP page.

On-site Wish List: Add individual gifts from any store (name/photo/price can auto-fill from the product page). Guests reserve or mark gifts purchased on the RSVP page so nobody double-gifts.

Stripe Cash Fund: Suggested cash tiers with optional Contribute buttons via the couple’s own Stripe Checkout keys.

Gift CSV Import: Record gifts bought elsewhere onto guest rows (with a dry-run preview).

Guest Photo Gallery: Guests signed in to Wedding RSVP Companion with their Party ID and invite code can take or choose photos and upload them to your wedding (or other event) albums on your WordPress site. Moderators approve photos under **Wedding RSVP → Photo Gallery**; approved images can appear on the frontend with `[wpr_pro_guest_gallery]`.

Wedding Guest Bingo: Included with the purchase of Wedding Party RSVP Pro. Print one QR code per household from **Wedding RSVP → Guest Bingo**. Guests open a 5×5 card on their phone and tick off other guests. First names only.

App Network short join codes & extras: Free and Pro sites can **Connect to Wedding RSVP App Network** from **Wedding RSVP → Mobile App**. **Pro** also unlocks reminders, push, seating, AI, and guest photo gallery uploads in the app.

Admin Notes & Table Numbers: Organize your seating chart and keep private notes.

Email & SMS Invites: Send invitations directly from the dashboard.

Customization: Toggle visibility of fields and customize colors/fonts.

In-admin help: **Wedding RSVP → Help** documents free gift registries and explains these Pro gift tools with clear “Available in Pro” notes (even before you upgrade).

== How to Purchase Pro ==

Go to https://landtechwebdesigns.com/wedding-party-rsvp-wordpress-plugin/

Purchase the license key to unlock the full suite of features.

== Installation ==

Upload the wedding-party-rsvp folder to the /wp-content/plugins/ directory.

Activate the plugin through the 'Plugins' menu in WordPress.

Create a new Page (e.g., "RSVP").

Add the shortcode [wedding_rsvp_form] to the page content.

Go to Wedding RSVP -> Settings and set the "RSVP Page URL" to the link of the page you just created.

== Frequently Asked Questions ==

= Can I use this for events other than weddings? =
Yes! While tailored for weddings, it works for any event requiring basic RSVP tracking.

= How do I reset the guest list? =
Go to Settings and scroll to the bottom danger zone. Click **Erase all data & reset plugin** (exports first if you need a backup).

= Do I need Wedding Party RSVP Pro to use the companion apps? =
No. **Wedding RSVP Companion** for iOS and Android works with this free plugin. Open **Wedding RSVP → Mobile App** for your site URL, connect link, hub join link, or **Connect to Wedding RSVP App Network** (short join code; hub labels the listing Free). Coordinators sign in on the website; guests use the Party ID and invite code from their personal RSVP link. [Apple App Store](https://apps.apple.com/us/app/wedding-rsvp-companion/id6797964225) and [Google Play](https://play.google.com/store/apps/details?id=pro.weddingrsvp.companion). **Pro** is optional and adds event photo uploads from the app, reminders, push alerts, seating, and AI.

= Is there a Pro version? =
Yes. [Wedding Party RSVP Pro](https://landtechwebdesigns.com/wedding-party-rsvp-wordpress-plugin/) adds child guests, full menu courses (appetizers, hors d'oeuvres, desserts), customizable menu labels, seating notes, batch email and SMS, deeper styling, guest photo galleries via Wedding RSVP Companion, Wedding Guest Bingo (a phone QR card included with the Pro purchase), a registry setup wizard, an on-site wish list guests can reserve, Stripe cash fund tiers, and gift CSV import. The free plugin covers unlimited guests, adult entrées, dietary options, CSV import/export, guest hub summaries, gift registry links (with optional Amazon Associates / Skimlinks), and the public RSVP form. Open **Wedding RSVP → Help** in wp-admin for free guides plus plain-English Pro gift feature notes.

= Where can I watch setup videos? =
On the [Wedding RSVP YouTube channel](https://www.youtube.com/@Wedding-RSVP) — install, configure your event, guest list, seating, and more.

= Do guests need a WordPress account to RSVP? =
No. Guests open the **personal RSVP link** from their invitation email or text (Party ID plus a secure invite code in the URL). A Party ID alone does not load household details. No WordPress account is required.

= Why can’t guests RSVP with only a Party ID? =
Party IDs are short household codes that can appear in emails or print pieces. From 8.5.8 onward, loading or updating a household requires the signed invite token (`wgrsvp_t`) that invitation links already include. Share the full personal link (or Party ID + invite code) with each household—not the Party ID alone. On the guest list, use **Export invite links (CSV)** (or **Export CSV**, which now includes Invite code and Personal RSVP URL columns) to get every household’s link for email or mail merge.

= Does this work with the block editor? =
Yes. Add a Shortcode block (or the classic block) and paste `[wedding_rsvp_form]`. A block pattern is also available in the editor when the plugin is active.

= What PHP and WordPress versions do I need? =
Requires **WordPress 6.2** or later, **PHP 7.4** or later (aligned with WordPress 7 dropping PHP 7.2–7.3), and the plugin readme lists **Tested up to WordPress 7.2**. Use **PHP 8.x** on your host where possible—WordPress recommends current PHP releases for performance and security.

= Do you offer a hosted wedding website? =
Yes. If you prefer not to host WordPress yourself, the [Wedding RSVP site builder](https://weddingrsvp.pro) at **weddingrsvp.pro** can create a wedding site on a subdomain with templates and the RSVP plugins included. Couples and planners who already have WordPress can keep using this free plugin (and optional Pro) on their own site—the hosted builder is optional, not required.

= Can I use Wedding Party RSVP Pro together with the free plugin? =
Yes. Keep both plugins active: the free plugin provides the core guest list and RSVP form; Pro extends it with premium features when your license is valid.

= What guest data does Wedding Party RSVP store? =
Guest records live in your WordPress database (a custom table, usually `wp_wedding_rsvps` with your site prefix). Typical fields include Party ID, name, RSVP status, meal choice, and anything guests enter on the public form (for example email, phone, dietary notes, allergies, song request, message, address). Only users who can manage the plugin in wp-admin can view or edit that list.

= How can I export or erase a guest’s personal data? =
In wp-admin, use **Tools → Export Personal Data** and **Tools → Erase Personal Data** (WordPress 4.9.6+). This plugin registers an exporter and an eraser that match guest rows by **email address** stored on the guest record. Erasing removes all guest rows that use that email from the RSVP table—use only when appropriate for your jurisdiction and event.

= Can guests add the event to their calendar? =
Yes. In **Settings → Logistics**, set event title, start time, and optional venue; when enabled, guests who complete RSVP can download an **.ics** file (“Add to calendar”).

= How do I add gift registry links to the RSVP page? =
In **Wedding RSVP → Settings** (free) use **Frontend Display**; with **Pro**, use **Settings → Frontend text**. Enter an optional heading and one or more link labels with full **https** URLs (for example Amazon or Zola). Guests see them after opening their household with the personal RSVP link. For a step-by-step walkthrough (and notes on Pro tools), open **Wedding RSVP → Help**.

= Does Pro help me set up Amazon, Target, Walmart, and other registries? =
Yes — that is a **Pro** feature. Wedding Party RSVP Pro’s **Registry setup wizard** (on **Wedding RSVP → Registry hub**) walks you through picking stores, opening each store’s registry-creation page, pasting the share links back, and adding them to your RSVP page. The free plugin still lets you paste those links by hand under Settings. Read the wizard guide under **Wedding RSVP → Help** (marked Available in Pro), or the full manual under **Wedding RSVP → Documentation** when Pro is licensed.

= Can guests reserve gifts so nobody buys the same thing twice? =
That is a **Pro** feature called the **wish list** (on-site item registry). With Pro, you add individual gifts from any store on **Registry hub**; guests reserve or mark them purchased on the RSVP page. Free users can still list store registry links. See **Wedding RSVP → Help → Wish list** for the Pro guide (Available in Pro).

= Can I use my Amazon Associates (affiliate) tag on Amazon registry links? =
Yes, as an optional opt-in (off by default). Under the gift registry settings, check **Append my Amazon Associates tag** and enter your tracking ID (for example `yoursite-20`). Registry links that point to an Amazon site then get `?tag=your-id` appended so qualifying purchases credit your Associates account; links that already contain a `tag` parameter are left unchanged. **Affiliate disclosure:** whenever tagging is active, the plugin automatically displays “As an Amazon Associate I earn from qualifying purchases.” directly below the registry links, as required by the Amazon Associates Operating Agreement. **Your own ID is required on self-hosted sites:** if the checkbox is on but no tag is entered, tagging stays inactive (nothing is appended) and the settings screen shows a reminder with a sign-up link. Exception: on sites hosted on the plugin author’s **weddingrsvp.pro** network (sites the author owns and operates), the network’s Associates ID (`weddingrsvp-20`) is used automatically when the field is blank; this is stated next to the setting. The plugin itself contacts no Amazon API—the tag is only appended to outbound links you added.

= Can I earn commissions on non-Amazon registry links with Skimlinks? =
Yes, as an optional opt-in (off by default). Under the gift registry settings, check **Turn non-Amazon registry links into Skimlinks affiliate links** and enter your Skimlinks publisher ID (for example `123456X1234567`). Registry links pointing at stores in the Skimlinks merchant network (Target, Zola, Crate & Barrel, and thousands more — Amazon is not included) are then routed through the documented Skimlinks redirect (`go.skimresources.com`) so qualifying purchases credit your Skimlinks account. **No Skimlinks JavaScript is loaded** — only the outbound link URL changes. **Affiliate disclosure:** whenever wrapping is active, the plugin automatically displays an affiliate disclosure sentence below the registry links, as required by the FTC and Skimlinks publisher terms. **Your own publisher ID is required on self-hosted sites** and your domain must be registered in your Skimlinks account — commissions go to the account that owns the ID; if the checkbox is on but no ID is entered, wrapping stays inactive and the settings screen shows a reminder with a sign-up link. Exception: on sites hosted on the plugin author’s **weddingrsvp.pro** network (sites the author owns, operates, and has registered with Skimlinks), the network’s publisher ID is used automatically when the field is blank; this is stated next to the setting. Amazon links keep using the separate Amazon Associates option above.

= How do I paste a guest list instead of CSV? =
In **Wedding RSVP → Paste Guest List** (admin menu), paste names, emails, or phone lines, preview rows, then import. Imports are capped per request and require an administrator; see the on-screen notice after import.

= What is the Party ID preview on the RSVP page? =
When your site supports the Interactivity API, guests may see a short confirmation after the Party ID and invite code both match. The browser calls the read-only REST route `wgrsvp/v1/party-preview`. Without a valid invite code the route does not confirm whether a Party ID exists. With a valid code it returns a guest count and no first names or other household details. Requests are rate-limited per IP; adjust with the `wgrsvp_party_preview_rate_limit_max` filter if needed.

= How do I use the DataViews guest table on the Wedding Dashboard? =
When the admin bundle is built (`npm run build` in the plugin directory), **Wedding RSVP → Wedding Dashboard** opens the **DataViews** read-only table by default. Use **Classic table** / **DataViews table** on the dashboard toolbar to switch views; your choice is saved per user. The classic list remains below for bulk actions and editing. Override once with `?wgrsvp_dataview=1` or `?wgrsvp_dataview=0`.

== External Services ==

This plugin does not call third-party APIs for core RSVP storage. Optional behaviors:

* **Party ID preview (public REST)** — The `wgrsvp/v1/party-preview` endpoint is served by your own WordPress site. It requires a valid invite code before it confirms a guest count, and it never returns first names. It is rate-limited per visitor IP (default 40 requests per minute; filter `wgrsvp_party_preview_rate_limit_max`). No off-site service is contacted for this feature.

* **InstaWP (optional Pro preview)** — The readme **Try It Live** section and wp-admin may link to **InstaWP** (`app.instawp.io`) so administrators or visitors can open a **temporary** WordPress site preloaded with **Wedding Party RSVP Pro** to evaluate premium features. The user’s browser navigates to InstaWP; provisioning, session length, and data handling are governed by InstaWP, not by this plugin’s server-side code. See [InstaWP Terms of Service](https://instawp.com/terms/) and [InstaWP Privacy Policy](https://instawp.com/privacy-policy/).

* **WordPress AI Client (optional)** — **This feature is available on WordPress 7.0 and later** (the WordPress AI Client provides `wp_ai_client_prompt`; configure your provider under **Settings → Connectors** in WordPress). On older versions, AI wording controls are not shown. On **Wedding RSVP → General Settings**, “AI wording…” sends only the assistant instructions you trigger plus optional notes you type in the browser to the AI **provider configured in WordPress**. No guest list data is sent. Add your provider’s Terms and Privacy links to your site policies when you enable AI.

* **Guest Hub — Google Maps (optional link)** — After a successful RSVP (Interactivity flow) or on the thank-you page, the **Guest Hub** can show **Open in Google Maps** when **Settings → Logistics** includes an event location/venue. The plugin builds a standard `https://www.google.com/maps/search/?api=1&query=…` URL using that text; opening the link is done in the guest’s browser and sends the encoded venue string to **Google**. No server-to-server call is made by the plugin for this link. See [Google Maps Platform Terms of Service](https://developers.google.com/maps/terms) and [Google Privacy Policy](https://policies.google.com/privacy).

* **RSVP deadline reminder emails (optional)** — When enabled under **Settings → Logistics**, a daily scheduled task may send **wp_mail** reminders to guests with a pending RSVP (and optionally declined) on the days you configure before the **RSVP deadline**. Delivery uses your WordPress email configuration (SMTP plugin, host mail, etc.); no separate third-party API is required for email. **Wedding Party RSVP Pro** can optionally send the same guests an **SMS** via **Twilio** when that add-on is configured (see Pro readme External Services).

* **Multi-step drip journey emails (optional)** — When enabled under **Settings → Logistics**, an hourly scheduled task may send sequenced **wp_mail** follow-ups (up to a small fixed step count) to guests in a chosen segment. Delivery uses your WordPress email configuration; no separate third-party API is required for email. When the drip journey is enabled, it supersedes the legacy daily deadline reminder cron. SMS drip steps require **Wedding Party RSVP Pro** + Twilio (see Pro readme). Deleting the plugin drops drip tables/options; Erase Personal Data also removes drip rows for matching guest IDs.

* **Amazon Associates (optional, off by default)** — When the site owner enables Amazon Associates under gift registry settings and provides their Associate tag, Amazon registry links are rewritten in the guest’s browser to include the `tag=` query parameter. Opening such a link sends the guest’s browser to **Amazon**; standard request data is processed by Amazon under its policies. The plugin makes **no server-to-server calls** to Amazon for this feature. An Amazon Associates disclosure is shown automatically below the registry links while the tag is active. See the [Amazon Associates Operating Agreement](https://affiliate-program.amazon.com/help/operating/agreement) and [Amazon Privacy Notice](https://www.amazon.com/gp/help/customer/display.html?nodeId=468496).

* **Skimlinks affiliate links (optional, off by default)** — When the site owner enables the Skimlinks option under the gift registry settings and provides their Skimlinks publisher ID, non-Amazon registry links are rewritten to the documented Skimlinks redirect format (`https://go.skimresources.com/?id=…&url=…`). When a guest clicks such a link, their browser is sent to **Skimlinks** (Taboola), which records the click for commission attribution and redirects to the destination store; the destination URL and standard request data (such as IP address and user agent) are processed by Skimlinks at that time. The plugin makes **no server-to-server calls** to Skimlinks and loads **no Skimlinks JavaScript**. An affiliate disclosure is shown automatically below the registry links while the feature is active. See the [Skimlinks Publisher Terms](https://skimlinks.com/publisher-terms-and-conditions/) and [Skimlinks Privacy Policy](https://skimlinks.com/privacy-policies/).

* **Order prints partners (optional admin links)** — The guest list may show **Order prints** links to **Printful**, **Canva**, and **Gelato** so coordinators can order place cards and related stationery after exporting CSV/PDF. Opening a link is done in the administrator’s browser; the plugin makes **no server-to-server calls** and does **not** upload the guest list automatically. Links may include affiliate/referral tracking so **Land Tech Web Designs** can earn a commission at no extra cost to the site; an affiliate disclosure is shown with the panel. Destination URLs can be configured on the **weddingrsvp.pro** hub (Pro → Mobile App → hub settings). Site owners can hide the panel under **Settings → Frontend Display**. See [Printful Terms](https://www.printful.com/policies/terms-of-service), [Canva Terms](https://www.canva.com/policies/terms-of-use/), and [Gelato Terms](https://www.gelato.com/legal/terms).

* **Caterer portal (optional magic link)** — **Wedding RSVP → Caterer portal** lets administrators generate a secret URL that shows a **read-only** meal summary by table on your own site. No off-site API is called; anyone with the link can view the summary until you revoke or regenerate the token.

* **Client summary link (optional magic link)** — **Wedding RSVP → Client summary** lets administrators generate a secret URL that shows **aggregate** RSVP and meal/dietary **counts** on your own site (no guest names). No off-site API is called; anyone with the link can view the summary until you revoke or regenerate the token.

* **Wedding RSVP companion hub (optional)** — **Wedding RSVP → Mobile App** can **Connect to Wedding RSVP App Network**, which sends registration metadata to **https://weddingrsvp.pro** (`POST /wp-json/wpr-pro/v1/network/register`): site URL, wedding/party display name, optional partner names, optional logo URL, and optional city/state/ZIP. The hub verifies this site via `wgrsvp/v1/app-config`, stores directory metadata only (no guest list), and records tier **free**. Pairing without registration still works via site URL, connect link, or `/app/join?url=…`. When Pro is active, use Pro’s Mobile App Connect instead (hub records Pro). [Land Tech Privacy Policy](https://landtechwebdesigns.com/privacy-policy/)

* **Google reCAPTCHA v3 (optional guestbook)** — When reCAPTCHA v3 site and secret keys are available (Guestbook settings override, or inherited from **WSB Hub → Connection** on the same site), the public guestbook loads Google’s script from `https://www.google.com/recaptcha/api.js?render=…` and verifies submissions via `https://www.google.com/recaptcha/api/siteverify` (score + action `wgrsvp_guestbook`). Google may receive the captcha token and visitor IP at verify time. See [Google reCAPTCHA Terms](https://policies.google.com/terms) and [Google Privacy Policy](https://policies.google.com/privacy).

* **Cloudflare Turnstile (optional guestbook backup)** — When Turnstile site and secret keys are configured locally or on **WSB Hub → Connection** (used if Google is not set, or if reCAPTCHA fails to run), the guestbook loads `https://challenges.cloudflare.com/turnstile/v0/api.js` and verifies via `https://challenges.cloudflare.com/turnstile/v0/siteverify`. Cloudflare may receive the token and visitor IP at verify time. See [Cloudflare Terms](https://www.cloudflare.com/website-terms/) and [Cloudflare Privacy Policy](https://www.cloudflare.com/privacypolicy/).

== Third-party libraries ==

This plugin bundles **FPDF** (version 1.86, © Olivier Plathey) under `includes/lib/fpdf/` for optional **Export check-in PDF** in the guest list. FPDF is free software; see the header comment in `fpdf.php` for license terms.

== Upgrade Notice ==

= 8.5.23 =
Security release: companion app sign-in now returns only to the official app or an Expo address on your own computer or local network, so a crafted link cannot send the one-time sign-in code to an outside host. Update promptly.

= 8.5.22 =
Help, setup, and guest-facing copy now describe personal invitation links (Party ID plus invite code). Hub registration also requires a one-time site challenge.

= 8.5.21 =
Fix: Paste Guest List Preview button loads again (script enqueue used the wrong admin page hook).

= 8.5.20 =
Security: Wedding Site Admin cannot assign or edit Editor/Author accounts. Site admins can edit others’ pages and Menus; Themes/Customizer stay blocked.

= 8.5.12 =
Translation template regenerated without svn-checkout bloat; capacity lock is blog-prefixed for multisite.

= 8.5.11 =
Event capacity resolve/write is atomic under load; frontend CSS loads only on RSVP pages; translation template refreshed.

= 8.5.10 =
Guest list CSV and a new Export invite links export include invite codes and personal RSVP URLs for households that only received a Party ID.

= 8.5.9 =
Documentation: credits security researcher kta1kri for the responsible disclosure fixed in 8.5.8. No code changes. If you have not updated to 8.5.8 yet, update now for the invite-token security fix.

= 8.5.8 =
Security release: household RSVP data and companion guest sessions now require the personal invite code from invitation links. Update promptly. Share full personal RSVP links with guests, not Party ID alone.

== Changelog ==
= 8.5.23 =

* **Security:** Companion app sign-in (`/app/connect/`) now returns only to the official `wprsvp://auth` link, or to an Expo development link whose host is `localhost`, a `.local` name, or a private network address. A crafted Expo link pointing at an outside host is refused, so the one-time sign-in code cannot be sent off-site. Developers can allow another Expo host with the `wgrsvp_app_connect_allowed_expo_hosts` filter.

= 8.5.22 =

* **Docs:** In-admin Help, setup wizard, Playground demo, privacy text, and guest-facing copy now describe personal invitation links (Party ID plus invite code). A Party ID alone cannot open household details.
* **Docs:** Party preview help matches the invite-code gate. Without a valid invite code the preview does not confirm a Party ID; with a valid code it returns a guest count and no first names.
* **Security:** Hub wedding registration mints a one-time challenge, and the hub verifies that challenge on the wedding site before listing.

Earlier releases are listed in `changelog.txt`.
