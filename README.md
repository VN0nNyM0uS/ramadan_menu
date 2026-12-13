# Roadha.online website

Open `index.html` in a browser to preview. To publish, upload the **whole folder** to any web host (the site is plain HTML, so no database or server software is needed).

## Where things go

| Folder | What to put there |
|---|---|
| `images/restaurants/` | Restaurant photos. Card photo recommended **800 × 600 px**, JPG, under 300 KB. Menu or gallery photos go here too. |
| `images/hero/` | Optional Ramadan banner photo named `ramadan-mubarak.jpg` (**1600 × 400 px**). If it is missing, the green branded banner is shown. |
| `images/promotions/` | Artwork for paid **Ramadan Promotions** (square, **800 × 800 px**). |
| `images/ads/` | Main Sponsor banners. |
| `images/ads/rotating/` | Rotating banner artwork. |
| `images/ads/restaurant-pages/` | Restaurant Page Sponsor banners. |
| `images/brand/` | Logo files (already included, do not change). |

## What to edit (all in the `data/` folder, using any text editor)

- `data/site.js`: email, phone, WhatsApp, social links, hero text, areas.
- `data/restaurants.js`: add, change or remove restaurants and their Ramadan offers. Four **sample** restaurants are included. Delete them before going live.
- `data/promotions.js`: add a Ramadan Promotion (MVR 500 per promotion). It appears in the homepage strip and in the Ramadan Promotions category. Two **sample** promotions are included. Delete them before going live.
- `data/ads.js`: connect sponsor banners to the three ad packages.

## Ad slots (matching the media kit)

| Package | Where it appears | Desktop size | Mobile size |
|---|---|---|---|
| 1 · Main Sponsor (MVR 20,000) | Below the logo, above the restaurant list | 970 × 90 | 320 × 100 |
| 2 · Restaurant Page Sponsor | Below the restaurant name, before the offers | 300 × 250 | 300 × 250 |
| 3 · Homepage Rotating Banner (MVR 2,000 / 20 sec) | Bottom of the homepage | 728 × 90 | 320 × 100 |

Steps for a new sponsor: put the image in the matching `images/ads/` folder, then write its file name and click-through link in `data/ads.js`. Empty slots show an "Advertise here" box that opens an email to you. To hide empty slots, set `showEmptySlots: false` in `data/site.js`.

## Adding a restaurant

1. Save the photo in `images/restaurants/` (for example `blue-cafe.jpg`).
2. In `data/restaurants.js`, copy one restaurant block, paste it below, change the details and the photo file name.
3. Save. The restaurant appears on the homepage with its own page.
