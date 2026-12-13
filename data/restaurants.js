/* ============================================================
   RESTAURANT LIST
   To add a restaurant: copy one { ... }, block, paste it below, and change the details.
   Photos go in the folder  images/restaurants/  – then write the file name here.

   The four entries below are SAMPLES so you can see how the site looks.
   Delete them and add your real restaurants.

   Fields
     id        short unique name, lowercase, no spaces (used in the page link)
     name      restaurant / café name
     area      must match one of the areas in data/site.js ("Malé" or "Hulhumalé")
     photo     main photo, e.g. "images/restaurants/my-cafe.jpg"   (recommended 800 x 600)
     gallery   extra photos / menu photos (optional)
     tags      any of: "Iftar", "Tharaweesh", "Offer"
     summary   one or two lines shown on the card
     address   street / location text (optional)
     phone     for the Call button (optional)
     whatsapp  digits only with country code, for the WhatsApp button (optional)
     offers    list of Ramadan offers: title, details, price (all optional except title)
     sponsor   (optional) banner just for this restaurant's page, overrides data/ads.js
   ============================================================ */
window.RESTAURANTS = [
  {
    id: "sample-restaurant-1",
    name: "Sample Restaurant One",
    area: "Malé",
    photo: "images/restaurants/sample-restaurant-1.jpg",
    gallery: [],
    tags: ["Iftar", "Tharaweesh"],
    summary: "Replace this sample with your real restaurant details.",
    address: "Malé",
    phone: "",
    whatsapp: "",
    offers: [
      { title: "Iftar Buffet", details: "Describe the offer here.", price: "MVR 000" },
      { title: "Tharaweesh Special", details: "Describe the offer here.", price: "" }
    ],
    sponsor: { image: "", link: "", alt: "" }
  },
  {
    id: "sample-restaurant-2",
    name: "Sample Café Two",
    area: "Hulhumalé",
    photo: "images/restaurants/sample-restaurant-2.jpg",
    gallery: [],
    tags: ["Iftar"],
    summary: "Replace this sample with your real café details.",
    address: "Hulhumalé",
    phone: "",
    whatsapp: "",
    offers: [ { title: "Iftar Set Menu", details: "Describe the offer here.", price: "MVR 000" } ]
  },
  {
    id: "sample-restaurant-3",
    name: "Sample Restaurant Three",
    area: "Malé",
    photo: "images/restaurants/sample-restaurant-3.jpg",
    gallery: [],
    tags: ["Iftar", "Offer"],
    summary: "Replace this sample with your real restaurant details.",
    address: "Malé",
    offers: [ { title: "Family Iftar Table", details: "Describe the offer here.", price: "" } ]
  },
  {
    id: "sample-restaurant-4",
    name: "Sample Restaurant Four",
    area: "Hulhumalé",
    photo: "images/restaurants/sample-restaurant-4.jpg",
    gallery: [],
    tags: ["Tharaweesh", "Offer"],
    summary: "Replace this sample with your real restaurant details.",
    address: "Hulhumalé",
    offers: []
  }
];
