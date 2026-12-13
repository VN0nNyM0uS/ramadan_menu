/* ============================================================
   RAMADAN PROMOTIONS   (paid: MVR 500 per promotion displayed)
   Each promotion becomes one card in the "Ramadan Promotions" category
   and in the "Ramadan Promotions" strip on the homepage.

   To add a promotion:
   1. Save the artwork in  images/promotions/   (square, 800 x 800 px, JPG/PNG/WebP)
   2. Copy one { ... }, block below, paste it, and change the details.
   Newest or first-listed promotions appear first, so keep the list in the order you want shown.

   Fields
     id        short unique name, lowercase, no spaces
     business  name of the business or brand paying for the promotion
     title     the promotion headline, e.g. "Free dessert with every Iftar set"
     details   one or two short lines (optional)
     image     e.g. "images/promotions/my-promo.jpg"
     link      where the button goes (website, Instagram post, or WhatsApp link). Leave "" for no button.
     button    button text, default "View promotion"
     until     optional closing date shown on the card, e.g. "Until 15 Ramadan"

   The two entries below are SAMPLES. Delete them before going live.
   ============================================================ */
window.PROMOTIONS = [
  {
    id: "sample-promotion-1",
    business: "Sample Business One",
    title: "Replace with your Ramadan promotion",
    details: "Describe the promotion in one or two lines.",
    image: "images/promotions/sample-promotion-1.jpg",
    link: "",
    button: "View promotion",
    until: ""
  },
  {
    id: "sample-promotion-2",
    business: "Sample Business Two",
    title: "Another Ramadan promotion",
    details: "Describe the promotion in one or two lines.",
    image: "images/promotions/sample-promotion-2.jpg",
    link: "",
    button: "View promotion",
    until: ""
  }
];
