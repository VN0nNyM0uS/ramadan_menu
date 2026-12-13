/* ============================================================
   ADVERTISING SLOTS
   1. Put the sponsor's banner image in  images/ads/
   2. Write its file name below.  Leave "" for an empty slot.
   Recommended sizes (pixels, any image format: jpg / png / webp / gif):
     Main Sponsor         desktop 970 x 90     mobile 320 x 100
     Restaurant page      300 x 250
     Rotating banner      desktop 728 x 90     mobile 320 x 100
   ============================================================ */
window.ADS = {

  /* PACKAGE 1 – MAIN SPONSOR (one exclusive sponsor)  MVR 20,000
     Shown directly below the logo, above the restaurant list. */
  mainSponsor: {
    desktop: "",      // e.g. "images/ads/main-sponsor-desktop.jpg"   (970 x 90)
    mobile:  "",      // e.g. "images/ads/main-sponsor-mobile.jpg"    (320 x 100)
    link:    "",      // where the banner goes when clicked, e.g. "https://example.com"
    alt:     "Main Sponsor"
  },

  /* PACKAGE 2 – RESTAURANT PAGE SPONSOR   (price on request)
     Default banner shown on EVERY restaurant page, below the restaurant name.
     To sponsor just one restaurant, set "sponsor" inside that restaurant in data/restaurants.js */
  restaurantPage: {
    image: "",        // e.g. "images/ads/restaurant-pages/sponsor.jpg"  (300 x 250)
    link:  "",
    alt:   "Restaurant Page Sponsor"
  },

  /* PACKAGE 3 – HOMEPAGE ROTATING BANNER   MVR 2,000 per 20-second slot
     Bottom of the homepage. Add one block per advertiser; each gets one slot in the rotation. */
  rotating: [
    // {
    //   desktop: "images/ads/rotating/advertiser-a-desktop.jpg",   // 728 x 90
    //   mobile:  "images/ads/rotating/advertiser-a-mobile.jpg",    // 320 x 100
    //   link:    "https://example.com",
    //   alt:     "Advertiser A"
    // },
  ]
};
