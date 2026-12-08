/* ==========================================================================
   SITE SETTINGS — the one file you edit for everyday changes.

   Change a value, save the file, upload it to the website (or refresh the page
   if you are previewing on your computer). Contact details change on every
   page at once.

   Keep the quotation marks ("...") and the commas exactly as they are.
   ========================================================================== */
window.RMA_CONFIG = {

  /* ---- Contact details (used in the header, footer, contact page, buttons) ---- */
  phoneDisplay: "0717 409 202",          // how the number is shown on the page
  phoneIntl: "+254717409202",            // for tap-to-call links (no spaces)
  whatsappNumber: "254717409202",        // WhatsApp number, country code first, no + or spaces
  phoneOfficeDisplay: "0184 315 957",    // office / landline
  phoneOfficeIntl: "+254184315957",
  email: "",                             // e.g. "info@rmamenya.co.ke"  (leave blank until you have one)
  address: "Unit F2, Divyam Office Suites, Cedar Road, off Lantana Road, Westlands, Nairobi, Kenya",
  hours: "Mon – Fri, 8am – 5pm",
  admitted: "20 November 2025",          // date admitted to the Roll of Advocates (rule 5(1)(c) allows stating this)

  /* ---- Switches ------------------------------------------------------------ */
  // Photographs of advocates: currently ON at the owner's request.
  // Note: the Advocates (Marketing and Advertising) Rules, 2014, rule 5(2)(b), prohibit
  // pictures of advocates in advertisements. If you decide the website must comply
  // strictly, change this to false and every photo disappears site-wide (a logo panel
  // takes its place).
  showPhotos: true,

  // Practice-area descriptions: rule 5(1) lists what an advertisement may contain and does
  // not name "areas of practice". Set to false to hide every practice-area block site-wide.
  showPracticeAreas: true,

  /* ---- Contact form -------------------------------------------------------- */
  // Leave "" to send enquiries through WhatsApp (works immediately, no setup).
  // To receive form enquiries by email instead, paste a form-service address here,
  // e.g. "https://formsubmit.co/ajax/YOUR-RANDOM-ID". Test it after every change.
  formEndpoint: "",

  /* ---- Map ------------------------------------------------------------------ */
  // What the Google map searches for. Use your exact building address when you have it.
  mapQuery: "Divyam Office Suites, Cedar Road, Westlands, Nairobi, Kenya"
};
