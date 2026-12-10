# Quikbasket — Statamic Starter Kit

Quikbasket is a multi-department shop starter kit with nine catalogues: fashion, menswear, womenswear, kids, streetwear, jewellery, beauty, accessories, and homeware. One visual design; demo products and journal copy swap with a post-install catalogue setup. Marketing pages use one Page template and Theme sections. Products, journal posts, and categories are collections and a taxonomy the Control Panel edits.

## Live demo

[https://quickbasket-statmic.webbydemo.in](https://quickbasket-statmic.webbydemo.in)

The demo runs the current release, v1.0.4. Pick a catalogue on the first page.

Shoppers send an inquiry from the contact page or checkout. Journal posts take moderated comments. Nothing is charged and no card is taken. The kit ships two forms (inquiry and comment), so use **Statamic Pro** (Statamic Core includes one form).

Sign in and sign up use Statamic users. The password is hashed. A new account does not get Control Panel access. Forgot password emails a reset link when the site mail is configured.

## Account and shop session

Signed-in shoppers use `/account` like the HTML dashboard: Profile (name, email, password), Orders (sample inquiry rows — nothing is charged), Addresses (saved in the browser for that email), and Logout. `/account/orders` opens the Orders tab.

The heart and bag icons on a product save that product in the browser session and show it on /wishlist or /cart. Nothing is charged. The list lasts for the visit.

## Checkout inquiries

When a shopper sends an inquiry from /checkout, the server copies the session cart into that submission before it is saved and emailed:

- **Inquiry reference** — the same number the shopper sees on the confirmation page and invoice
- **Cart** — one line per product with quantity, size, colour, variant SKU, unit price, and line total, then the subtotal, any coupon, and the inquiry total
- **Inquiry total** — marked "not charged"

Editors see these as read-only fields under Forms → Inquiry, and the shop notification email lists them under the shopper's details. The cart is read on the server, so any cart values posted from the browser are ignored. Checkout is refused when the cart is empty, and a size or colour must match the product's Variants or its Sizes / Colors lists. Contact-page inquiries have no cart fields.

The notification goes to the `to:` address in `resources/forms/inquiry.yaml` (default `info@quikbasket.example`). Change it and configure your site mail before launch.

- /account
- /account/orders
- /cart
- /cart/empty
- /wishlist
- /compare

## Installation

Follow the [Starter Kit installation instructions](https://statamic.dev/starter-kits/installing-a-starter-kit).  
Requires **Statamic 5.x or 6.x** (PHP 8.2+ for Statamic 5; PHP 8.4+ for Statamic 6).

```bash
statamic new my-site webbycrown/quikbasket-statamic-theme

# or into an existing site
php please starter-kit:install webbycrown/quikbasket-statamic-theme
```

## After install — choose a catalogue

Starter-kit install is non-interactive. Run one command to apply a niche demo pack:

```bash
php please quikbasket:setup fashion
# or: menswear | womenswear | kids | streetwear | jewellery | beauty | accessories | homeware
```

The kit installs with the **fashion** catalogue. Each catalogue lives in `content/industries/{slug}` and brings its own products, journal posts, categories, shop menu, Home / Home two to seven / About pages, and Setting values (site name, logos, theme colours, SEO description, New Arrivals label, footer photos, popup and header images). Its photographs are in `public/assets/image/catalogues/{slug}`.

The command only copies content files. Before it runs, it lists exactly what it replaces:

- every Products entry, every Journal entry, and every Categories term (replaced by the catalogue's own)
- the Shop menu navigation tree
- the pages home, home-two, home-three, home-four, home-five, home-six, home-seven, and about
- these Setting fields: site_name, industry, industry_label, logo, logo_white, footer_logo, copyright, seo_description, theme_color, theme_color_soft, theme_color_dark, invoice_color, nav_new, footer_photos, popup_image, header_image

It does not write any file under `public/assets`, and it leaves other pages and Setting fields alone. Edits to the replaced entries, pages, and fields are lost, so run it before you customise the site. `php please quikbasket:setup fashion` returns the shipped fashion content exactly.

The command asks before it changes anything. Pass `--force` to skip that question:

```bash
php please quikbasket:setup jewellery --force
```

| Catalogue | Products | Categories |
|---|---|---|
| fashion | 35 | Tops & Knits, Dresses, Jeans & Trousers, Outerwear, Shoes & Accessories |
| menswear | 10 | Shirts, Knitwear, Denim, Coats & Jackets, Footwear |
| womenswear | 10 | Dresses, Tops, Knitwear, Outerwear, Shoes |
| kids | 10 | Tees, Dresses, Sets, Outerwear, Shoes & Boots |
| streetwear | 10 | Tees & Graphics, Hoodies, Denim & Cargos, Jackets, Trainers |
| jewellery | 14 | Necklaces, Pendants, Rings, Earrings, Bracelets |
| beauty | 10 | Face, Lips, Eyes, Body, Tools |
| accessories | 10 | Bags, Sunglasses, Belts, Scarves, Small Leather Goods |
| homeware | 10 | Table, Linen, Lighting, Storage, Decor |

Fashion ships 14 journal posts; every other catalogue ships 4 posts written for that catalogue. Every product has its own photograph, and a struck-through "was" price only shows when the compare price is higher than the price.

The install post-hook adds `QuikbasketServiceProvider` to `bootstrap/providers.php` when possible (it does not replace `AppServiceProvider`). If it is missing, register it yourself:

```php
// bootstrap/providers.php
App\Providers\QuikbasketServiceProvider::class,
```

Then refresh the Stache:

```bash
php please stache:refresh
```

Header links use the **header_menu** navigation. Utility links (Order Tracking, Help) use **utility_menu**. Shop mega-menu links use **shop_menu**. Category mega menus also use the **Categories** taxonomy. Footer columns use the footer navigation trees.

`/cart`, `/checkout`, `/wishlist`, and account routes are registered by `QuikbasketServiceProvider` (session bag and inquiry checkout). They are not Control Panel pages.

Setting globals ship in both layouts: `data:` in `content/globals/setting.yaml` (Statamic 5) and `content/globals/default/setting.yaml` (Statamic 6). Catalogue packs live under `content/industries/` (nine niches). Changing the Setting → Catalogue select alone does not swap products — run `php please quikbasket:setup {slug}` for that.

## Pages

| Page | URL | What you edit |
|---|---|---|
| Home | / | Theme sections for the hero, categories, about, products, video, trending, quotes, sale, service notes, and photos |
| Home two to seven | /home-two through /home-seven | Each page is its own stack of Theme sections. Product rows use the Products collection. Journal rows use the Journal collection. |
| Shop | /shop | Products collection with search, category, price, and sort filters. |
| Category | /categories/tops-knits and the other category terms | Categories taxonomy. The header menu lists these terms after New Arrivals. |
| Product | /products/oxford-shirt | Gallery, short text, price, and related products on the product |
| Checkout | /checkout | Cart summary plus inquiry (name, email, phone, address, notes). No card fields. Nothing is charged. |
| Inquiry received | /order-received | Confirmation with View Order and Download invoice |
| Inquiry / invoice | /order/{id} and /order/{id}/invoice | View the saved inquiry; invoice URL downloads a PDF directly |
| Journal | /blog | Journal collection. Read more label is the Journal section field. |
| Journal detail | /blog/studio-note | Title, image, body, and a comment form. New comments stay unpublished until an editor publishes them under Collections → Comments. |
| About | /about | Theme sections: story, why choose, video, team, reviews |
| Contact | /contact | Heading, text, and the inquiry form. Phone, email, and address come from Setting. |
| FAQ | /faq | Heading and question and answer rows. Toggles are buttons. |
| Privacy | /privacy | Heading and body |
| Terms | /terms | Heading and body |
| Sign in | /login, /register, /forgot-password, /reset-password | Statamic user account |
| Missing page | any unknown URL | 404 |

## Globals

Setting holds the site name, logo, light logo, footer logo, favicon, phone, email, address, map URL, copyright, social URLs, inquiry and comment button/success sentences, header promo text, footer column headings (including About / Following / Contact), footer photos, popup and header images, invoice PDF color (hex), demo coupons (SAVE10 / SAVE20 by default), cart shipping options, and the footer, popup, and cookie sentences. Coupon and shipping amounts only change the on-screen cart total. Nothing is charged.

The Instagram photo rows on Home, Home three, and Home six stay as those pictures until Setting has an access token for a professional Instagram account. With that token, those rows play the account reels and link to each reel. A Facebook Page connection can also set the user id on that same Setting section. Leave the token blank to keep the photos.

Menus: header, footer, utility (Order tracking and Help), and the footer columns for services, provided, resources, support, general, and helpful. Edit the labels in the Control Panel navigation trees.

## Collections

- Products
- Journal
- Comments (unpublished until an editor publishes; linked to a journal entry by ID)
- Pages

Categories is a taxonomy on Products.

Visitor comments on journal posts are rejected unless the linked entry is in the Journal (blogs) collection. The form stores that entry ID. New comments stay unpublished until an editor publishes them in the Control Panel.

Third-party scripts, the font licence, and the source of every image under `public/assets/image` are listed in THIRD_PARTY.md.

## Tailwind source

`public/assets/css/styles.css` is compiled with Tailwind CSS 3 from `resources/tailwind/`. To rebuild after changing templates:

```bash
cd resources/tailwind
npm install
npm run build
```

The build scans `resources/views`, `content`, and the theme scripts and writes `public/assets/css/styles.css`. It drops utility classes no template uses, so compare your pages before you deploy the rebuilt file, then bump the `?v=` query on `styles.css` in `resources/views/layout.antlers.html`.

## Support

Questions and issues: [github.com/webbycrown/quikbasket-statamic-theme/issues](https://github.com/webbycrown/quikbasket-statamic-theme/issues) or [WebbyCrown](https://www.webbycrown.com/custom-statamic-development-services-company/).

## Changelog

### v1.0.5

- `quikbasket:setup` copies content files only. Catalogue photographs live in `public/assets/image/catalogues/{slug}` and are never overwritten; switching back to fashion restores the shipped site. The confirmation lists every entry, page, menu, and Setting field it replaces.
- Every catalogue ships its own products (each with its own photograph), journal posts, categories, shop menu, and pages. Category slugs match their titles.
- All stock and scenery photographs are removed. Every shipped image and its source is listed in THIRD_PARTY.md.
- The "was" price only shows when the compare price is higher than the price.
- Popup and header images are Setting fields. Journal Instagram tiles use the Setting footer photos. Journal sidebars list the Categories taxonomy.
- The Shop page no longer repeats "Shop" in its breadcrumb.
- The Tailwind source ships in `resources/tailwind/`.

### v1.0.4

- Checkout inquiries save the server-side cart (products, quantities, size, colour, variant SKU, totals) and an inquiry reference on the submission. The Control Panel and the shop notification email both show them.
- Browser-posted cart values are ignored, an empty cart cannot be checked out, and unknown size/colour options are rejected
- Inquiry email has a subject and replies go to the shopper
- Checkout shows server field errors next to the matching field

### v1.0.3

- `composer.json` requires `statamic/cms: ^5.0 || ^6.0` so marketplace installs resolve on Statamic 6
- README states Statamic 5 and 6 support (PHP 8.4+ for Statamic 6)
- Install post-hook registers `QuikbasketServiceProvider` in `bootstrap/providers.php`

### v1.0.2

- Nine catalogue packs (`php please quikbasket:setup {slug}`) with per-catalogue theme colours
- Account, checkout inquiry, product variants, and checkout field validation

### v1.0.1

- Compatible with Statamic 5 and 6 (`statamic/cms: ^5.0 || ^6.0`)
- Setting globals ship in both the Statamic 5 `data:` layout and the Statamic 6 `content/globals/default/` layout
- README lists the live demo URL

### v1.0.0

- Header and shop menus use `nav:header_menu` and the Categories taxonomy instead of hard-coded paths.
- Popular journal posts and contact/shop/home links resolve from entries.
- Unused Font Awesome and duplicate Alpine (`cdn.min.js`) files are removed. `THIRD_PARTY.md` matches the scripts that ship.
- Demo photographs added (since replaced by original images; see THIRD_PARTY.md). The kit does not ship a demo video file.
- A checkout inquiry empties the session cart after it is saved. The contact form does not.
- Home pages use Theme sections. Installation notes are in the README.
