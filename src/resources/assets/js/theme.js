/* =====================================================================
   VITRIN — theme.js  v1.1
   Zero-dependency interactive layer:
   - Icon sprite injector (lucide outlines)
   - VITRIN Slide Engine: transform-based, RTL-native, drag with mouse
     + touch, momentum, snap-to-item, click suppression while sliding
   - Hero slider (autoplay + swipe)
   - Digikala-style mega menu (auto-injected on every page)
   - Product gallery lightbox (official / buyers tabs + grid mode)
   - Review modals (guest flow + buyer 3-step wizard)
   - Countdowns, tabs, accordions, qty, comments, scrollspy, counters
   ===================================================================== */
(function () {
  "use strict";

  /* ---------------- Persian digits ---------------- */
  var FA = "۰۱۲۳۴۵۶۷۸۹";
  function fa(n) {
    return String(n).replace(/\d/g, function (d) { return FA[+d]; });
  }
  function faNum(n) {
    return fa(Number(n).toLocaleString("en-US").replace(/,/g, "٬"));
  }

  /* ---------------- Icon sprite (lucide outlines) ---------------- */
  var ICONS = {
    search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>',
    mic: '<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" x2="12" y1="19" y2="22"/>',
    camera: '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/>',
    bell: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
    user: '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    userplus: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/>',
    cart: '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
    basket: '<path d="m5 11 4-7"/><path d="m19 11-4-7"/><path d="M2 11h20"/><path d="M3.5 11 5 19.5A1.8 1.8 0 0 0 6.8 21h10.4a1.8 1.8 0 0 0 1.8-1.5L20.5 11"/><line x1="9" x2="9" y1="15" y2="17"/><line x1="15" x2="15" y1="15" y2="17"/><line x1="12" x2="12" y1="15" y2="17"/>',
    heart: '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
    star: '<path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>',
    chevl: '<path d="m15 18-6-6 6-6"/>',
    chevr: '<path d="m9 18 6-6-6-6"/>',
    chevd: '<path d="m6 9 6 6 6-6"/>',
    menu: '<line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>',
    x: '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
    flame: '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
    truck: '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
    shield: '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
    headset: '<path d="M3 14v-3a9 9 0 0 1 18 0v3"/><path d="M3 14a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3Z"/><path d="M21 14a2 2 0 0 0-2-2h-1a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3Z"/>',
    card: '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
    refresh: '<path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M21 21v-5h-5"/>',
    wallet: '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
    banknote: '<rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>',
    gift: '<path d="M3 8h18v4H3z"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 4.8 0 0 1 12 8a4.8 4.8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>',
    tag: '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>',
    percent: '<line x1="19" x2="5" y1="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
    clock: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
    timer: '<line x1="10" x2="14" y1="2" y2="2"/><line x1="12" x2="15" y1="14" y2="11"/><circle cx="12" cy="14" r="8"/>',
    sparkles: '<path d="M9.94 15.5A2 2 0 0 0 8.5 14.06l-6.14-1.58a.5.5 0 0 1 0-.96L8.5 9.94A2 2 0 0 0 9.94 8.5l1.58-6.14a.5.5 0 0 1 .96 0l1.58 6.14a2 2 0 0 0 1.44 1.44l6.14 1.58a.5.5 0 0 1 0 .96l-6.14 1.58a2 2 0 0 0-1.44 1.44l-1.58 6.14a.5.5 0 0 1-.96 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/><path d="M4 17v2"/><path d="M5 18H3"/>',
    crown: '<path d="M11.56 3.27a.5.5 0 0 1 .88 0l2.95 5.6a1 1 0 0 0 1.52.3l4.28-3.67a.5.5 0 0 1 .8.52l-2.83 10.25a1 1 0 0 1-.96.73H5.8a1 1 0 0 1-.96-.73L2.02 6.02a.5.5 0 0 1 .8-.52l4.27 3.67a1 1 0 0 0 1.52-.3z"/><path d="M5 21h14"/>',
    play: '<path d="m6 3 14 9-14 9V3z"/>',
    video: '<path d="m22 8-6 4 6 4V8Z"/><rect width="14" height="12" x="2" y="6" rx="2"/>',
    headphones: '<path d="M3 14v-3a9 9 0 0 1 18 0v3"/><path d="M3 14a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3Z"/><path d="M21 14a2 2 0 0 0-2-2h-1a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3Z"/>',
    news: '<path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0V9"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/>',
    book: '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>',
    grid: '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
    layers: '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/>',
    package: '<path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="m7.5 4.3 9 5.2"/>',
    laptop: '<path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/>',
    shirt: '<path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>',
    home: '<path d="M3 10a2 2 0 0 1 .71-1.53l7-6a2 2 0 0 1 2.58 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2h-5v-6a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v6H5a2 2 0 0 1-2-2z"/>',
    dumbbell: '<path d="M6.5 6.5 17.5 17.5"/><rect width="4" height="9" x="2" y="7.5" rx="1.5" transform="rotate(-45 4 12)"/><rect width="4" height="9" x="18" y="7.5" rx="1.5" transform="rotate(45 20 12)"/><path d="M8 8l8 8"/>',
    gamepad: '<line x1="6" x2="10" y1="11" y2="11"/><line x1="8" x2="8" y1="9" y2="13"/><line x1="15" x2="15.01" y1="12" y2="12"/><line x1="18" x2="18.01" y1="10" y2="10"/><path d="M17.32 5H6.68a4 4 0 0 0-4 3.6C2.6 9.4 2 14.5 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.4-1.4a2 2 0 0 1 1.4-.6h4.4a2 2 0 0 1 1.4.6L16 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.5-.6-6.6-.68-7.4a4 4 0 0 0-4-3.6z"/>',
    car: '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
    wrench: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
    pin: '<path d="M20 10c0 5-5.54 10.19-7.4 11.8a1 1 0 0 1-1.2 0C9.54 20.19 4 15 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
    phone: '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
    mail: '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
    send: '<path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4z"/>',
    instagram: '<rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
    message: '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
    chat: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
    thumbup: '<path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/>',
    thumbdown: '<path d="M17 14V2"/><path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z"/>',
    eye: '<path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0"/><circle cx="12" cy="12" r="3"/>',
    share: '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/>',
    bookmark: '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>',
    printer: '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/>',
    link: '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
    check: '<path d="M20 6 9 17l-5-5"/>',
    checkc: '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
    /* فاز ۲۳۴ — آیکن هشدار برای توست‌های خطا (رمز/کد اشتباه و…) */
    alert: '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/>',
    plus: '<path d="M5 12h14"/><path d="M12 5v14"/>',
    minus: '<path d="M5 12h14"/>',
    trash: '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>',
    filter: '<path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/>',
    sliders: '<line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/><line x1="14" x2="14" y1="2" y2="6"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="16" x2="16" y1="18" y2="22"/>',
    list: '<line x1="8" x2="21" y1="6" y2="6"/><line x1="8" x2="21" y1="12" y2="12"/><line x1="8" x2="21" y1="18" y2="18"/><line x1="3" x2="3.01" y1="6" y2="6"/><line x1="3" x2="3.01" y1="12" y2="12"/><line x1="3" x2="3.01" y1="18" y2="18"/>',
    arrowl: '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
    arrowr: '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
    arrowup: '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
    quote: '<path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/>',
    award: '<circle cx="12" cy="8" r="6"/><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11"/>',
    medal: '<path d="M7.2 15 2.66 7.14a.5.5 0 0 1 .43-.74h4.79c.33 0 .63.18.79.47l3.38 5.98 3.34-5.96c.16-.3.46-.49.8-.49h4.75a.5.5 0 0 1 .44.74L16.79 15"/><circle cx="12" cy="17" r="5"/><path d="M12 15.2l.8 1.5h1.6l-1.2 1.1.4 1.6-1.6-.9-1.6.9.4-1.6-1.2-1.1h1.6z"/>',
    calendar: '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
    trend: '<path d="M22 7 13.5 15.5 8.5 10.5 2 17"/><path d="M16 7h6v6"/>',
    gem: '<path d="M6 3h12l4 6-10 13L2 9Z"/><path d="M11 3 8 9l4 13 4-13-3-6"/><path d="M2 9h20"/>',
    zap: '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>',
    store: '<path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 7v13a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V7"/><path d="M9 21v-6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v6"/>',
    moon: '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
    sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>',
    help: '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" x2="12.01" y1="17" y2="17"/>',
    info: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
    external: '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
    image: '<rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21"/>',
    imageplus: '<path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7"/><line x1="16" x2="22" y1="5" y2="5"/><line x1="19" x2="19" y1="2" y2="8"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21"/>',
    rotate: '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
    download: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
    coins: '<circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/><path d="M7 6h1v4"/><path d="m16.71 13.88.7.71-2.82 2.82"/>',
    ticket: '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><line x1="13" x2="13" y1="5" y2="7"/><line x1="13" x2="13" y1="11" y2="13"/><line x1="13" x2="13" y1="17" y2="19"/>',
    leaf: '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
    smile: '<circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" x2="9.01" y1="9" y2="9"/><line x1="15" x2="15.01" y1="9" y2="9"/>',
    bulb: '<path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/>',
    target: '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
    compass: '<circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-2.12 6.36-6.36 2.12 2.12-6.36z"/>',
    smartphone: '<rect width="14" height="20" x="5" y="2" rx="2"/><line x1="12" x2="12.01" y1="18" y2="18"/>',
    rss: '<path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/>',
    at: '<circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/>',
    zoomin: '<circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/><line x1="11" x2="11" y1="8" y2="14"/><line x1="8" x2="14" y1="11" y2="11"/>',
    globe: '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
    sofa: '<path d="M20 9V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v3"/><path d="M2 11a2 2 0 0 1 4 0v2h12v-2a2 2 0 0 1 4 0v5a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z"/><line x1="4" x2="20" y1="18" y2="18"/>',
    stethoscope: '<path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/>',
    paperclip: '<path d="m21.44 11.72-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
    history: '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>'
  };

  function injectSprite() {
    if (document.getElementById("vit-sprite")) return;
    var svg = '<svg xmlns="http://www.w3.org/2000/svg" style="display:none" id="vit-sprite">';
    Object.keys(ICONS).forEach(function (k) {
      svg += '<symbol id="i-' + k + '" viewBox="0 0 24 24">' + ICONS[k] + "</symbol>";
    });
    svg += "</svg>";
    var holder = document.createElement("div");
    holder.innerHTML = svg;
    document.body.insertBefore(holder.firstChild, document.body.firstChild);
  }
  function ico(name, cls) {
    return '<svg class="ic ' + (cls || "") + '"><use href="#i-' + name + '"/></svg>';
  }

  /* =====================================================================
     VITRIN SLIDE ENGINE — transform-based, RTL-native
     - drag with mouse & touch (pointer events), momentum + snap
     - click/tap on links is suppressed when the user actually slides
     - arrows step a full viewport (snapped to item edges), dots track pages
     ===================================================================== */
  var ENGINE_CLS = "vit-engine";

  function collectBoundaries(track, gap, max) {
    var items = Array.prototype.filter.call(track.children, function (el) {
      return el.nodeType === 1;
    });
    var bs = [0];
    var acc = 0;
    for (var i = 0; i < items.length - 1; i++) {
      acc += items[i].getBoundingClientRect().width + gap;
      if (acc < max) bs.push(acc);
    }
    bs.push(max);
    return bs;
  }

  function setupTrack(track) {
    if (track.__vitEngine) return;
    track.__vitEngine = true;
    track.classList.add(ENGINE_CLS);

    var rtl = (getComputedStyle(track).direction === "rtl");
    var scope = track.closest("[data-rail-scope]") || track.closest("section") || track.parentElement;
    var prevBtn = scope ? scope.querySelector("[data-rail-prev]") : null;
    var nextBtn = scope ? scope.querySelector("[data-rail-next]") : null;
    var dotsWrap = scope ? scope.querySelector("[data-dots]") : null;

    var pos = 0, max = 0, gap = 14, bounds = [0, 0];
    var raf = null;

    function measure() {
      var cs = getComputedStyle(track);
      gap = parseFloat(cs.columnGap || cs.gap) || 0;
      var items = Array.prototype.filter.call(track.children, function (el) { return el.nodeType === 1; });
      var content = 0;
      items.forEach(function (it) { content += it.getBoundingClientRect().width; });
      content += gap * Math.max(0, items.length - 1);
      max = Math.max(0, content - track.clientWidth);
      bounds = collectBoundaries(track, gap, max);
      pos = Math.min(pos, max);
      apply(false);
      updateUI();
    }

    function xOf(p) { return rtl ? p : -p; }
    function apply(animate) {
      if (raf) cancelAnimationFrame(raf);
      raf = requestAnimationFrame(function () {
        track.style.transition = animate ? "transform .5s cubic-bezier(.22,.61,.36,1)" : "none";
        track.style.transform = "translate3d(" + xOf(pos).toFixed(1) + "px,0,0)";
      });
    }
    function nearest(v) {
      var best = bounds[0], d = Math.abs(v - bounds[0]);
      for (var i = 1; i < bounds.length; i++) {
        var dd = Math.abs(v - bounds[i]);
        if (dd < d) { d = dd; best = bounds[i]; }
      }
      return best;
    }
    function nextOf(v, minDelta) {
      for (var i = 0; i < bounds.length; i++) {
        if (bounds[i] > v + (minDelta || 2)) return bounds[i];
      }
      return max;
    }
    function prevOf(v, minDelta) {
      for (var i = bounds.length - 1; i >= 0; i--) {
        if (bounds[i] < v - (minDelta || 2)) return bounds[i];
      }
      return 0;
    }

    function updateUI() {
      if (prevBtn) prevBtn.classList.toggle("off", pos <= 2);
      if (nextBtn) nextBtn.classList.toggle("off", pos >= max - 2);
      if (dotsWrap) {
        var pages = max > 0 ? Math.max(2, Math.ceil(max / Math.max(1, track.clientWidth))) : 1;
        var cur = Math.min(pages - 1, Math.round(pos / Math.max(1, track.clientWidth)));
        if (dotsWrap.children.length !== pages) {
          dotsWrap.innerHTML = "";
          for (var i = 0; i < pages; i++) dotsWrap.appendChild(document.createElement("i"));
        }
        Array.prototype.forEach.call(dotsWrap.children, function (d, i) {
          d.classList.toggle("on", i === cur);
        });
      }
    }

    /* arrows */
    if (prevBtn) prevBtn.addEventListener("click", function () { pos = prevOf(pos, track.clientWidth * 0.4); apply(true); updateUI(); });
    if (nextBtn) nextBtn.addEventListener("click", function () { pos = nextOf(pos, track.clientWidth * 0.4); apply(true); updateUI(); });
    if (dotsWrap) {
      dotsWrap.addEventListener("click", function (e) {
        var idx = Array.prototype.indexOf.call(dotsWrap.children, e.target);
        if (idx < 0) return;
        pos = Math.min(max, idx * track.clientWidth);
        pos = nearest(pos);
        apply(true); updateUI();
      });
    }

    /* --- drag (mouse + touch) ---
       فاز ۲۳۲ — کلیک روی کارت‌های داخل ریل دوباره کار می‌کند:
       • preventDefault روی pointerdown حذف شد؛ این فراخوانی رویدادهای
         سازگاری موس (mousedown/mouseup/click) را نمی‌کشت و کلیک روی لینکِ
         تصویر و عنوان کارت‌ها را مسدود می‌کرد (گزارش کاربر).
       • کلاس dragging و setPointerCapture فقط بعد از عبور از آستانهٔ کشیدن
         (۸px) فعال می‌شوند؛ در نتیجه کلیک ساده بدون کشیدن به مقصد درست
         (لینک کارت) می‌رسد و صفحهٔ محصول باز می‌شود.
       • اگر «کشیدن» واقعی رخ دهد (بیش از آستانه)، کلیکِ همان ژست سرکوب
         می‌شود تا هنگام اسلایدکردن ریل، کاربر ناخواسته وارد تک‌صفحهٔ محصول
         نشود؛ پرچم سرکوب پس از پایان سیکل رویداد خودبه‌خود پاک می‌شود. */
    var drag = null, suppress = false, suppressT = null;
    var DRAG_T = 8;

    track.addEventListener("click", function (e) {
      if (suppress) {
        e.preventDefault(); e.stopPropagation();
        suppress = false;
        clearTimeout(suppressT);
      }
    }, { capture: true, passive: false });

    track.addEventListener("pointerdown", function (e) {
      if (e.button !== undefined && e.button !== 0) return;
      drag = { sx: e.clientX, startPos: pos, moved: 0, samples: [], id: e.pointerId, captured: false };
    });

    track.addEventListener("pointermove", function (e) {
      if (!drag || e.pointerId !== drag.id) return;
      var dx = e.clientX - drag.sx;
      drag.moved = Math.max(drag.moved, Math.abs(dx));
      if (drag.moved < DRAG_T) return; /* زیر آستانه = کلیک، نه کشیدن */
      if (!drag.captured) {
        drag.captured = true;
        track.classList.add("dragging");
        try { track.setPointerCapture(e.pointerId); } catch (err) {}
      }
      var p = drag.startPos + (rtl ? dx : -dx);
      /* rubber band at edges */
      if (p < 0) p *= 0.3;
      if (p > max) p = max + (p - max) * 0.3;
      pos = Math.max(0, Math.min(max, p));
      apply(false);
      var now = performance.now();
      drag.samples.push({ t: now, x: e.clientX });
      if (drag.samples.length > 6) drag.samples.shift();
      updateUI();
    });

    function endDrag(e) {
      if (!drag || (e && e.pointerId !== drag.id)) return;
      var d = drag; drag = null;
      track.classList.remove("dragging");
      if (d.moved > DRAG_T) {
        /* فقط پس از اسلاید واقعی، کلیک بعدی سرکوب می‌شود */
        suppress = true;
        clearTimeout(suppressT);
        suppressT = setTimeout(function () { suppress = false; }, 300);
        /* فاز ۲۳۹ — لایهٔ دوم سرکوب در سطح سند (vit-spa.js): با هر اسلاید واقعی،
           mouseup/clickِ ژستِ در جریان و بلافاصله بعدش بلعیده می‌شود تا حتی اگر
           هندلر track به هر دلیلی نرسیده باشد، «سوایپ ← پرش به تک‌صفحه» رخ ندهد */
        if (typeof window.vitrinSuppressAfterSwipe === "function") {
          try { window.vitrinSuppressAfterSwipe(); } catch (err) { /* بی‌اثر */ }
        }
      }
      /* momentum */
      var v = 0;
      if (d.samples.length >= 2) {
        var a = d.samples[0], b = d.samples[d.samples.length - 1];
        var dt = b.t - a.t;
        if (dt > 0) v = (b.x - a.x) / dt; /* px per ms, physical */
      }
      var vLogical = rtl ? v : -v;
      var glide = pos + vLogical * 160;
      if (Math.abs(vLogical) > 0.25) {
        if (vLogical > 0) pos = Math.min(max, Math.max(nextOf(pos, 2), nearest(Math.max(glide, 0))));
        else pos = Math.max(0, Math.min(prevOf(pos, 2), nearest(glide)));
      } else {
        pos = nearest(pos);
      }
      pos = Math.max(0, Math.min(max, pos));
      apply(true);
      updateUI();
    }
    track.addEventListener("pointerup", endDrag);
    track.addEventListener("pointercancel", endDrag);
    track.addEventListener("pointerleave", function (e) { if (drag && e.pointerType === "mouse") endDrag(e); });

    window.addEventListener("resize", measure);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(measure);
    /* wait a frame for layout */
    requestAnimationFrame(measure);
    setTimeout(measure, 350);

    return { measure: measure };
  }

  function initRails() {
    document.querySelectorAll(".rail-track, .amz-track").forEach(setupTrack);
  }

  /* ---------------- Hero slider (autoplay + swipe) ---------------- */
  function initHeroes() {
    document.querySelectorAll("[data-hero]").forEach(function (hero) {
      var slides = hero.querySelectorAll(".hero-slide");
      var dotsWrap = hero.querySelector(".hero-dots");
      if (!slides.length) return;
      var idx = 0, timer = null;
      function show(i) {
        idx = (i + slides.length) % slides.length;
        slides.forEach(function (s, j) { s.classList.toggle("on", j === idx); });
        if (dotsWrap) {
          Array.prototype.forEach.call(dotsWrap.children, function (d, j) { d.classList.toggle("on", j === idx); });
        }
      }
      function play() { stop(); timer = setInterval(function () { show(idx + 1); }, 5200); }
      function stop() { if (timer) clearInterval(timer); timer = null; }
      if (dotsWrap) {
        dotsWrap.innerHTML = "";
        slides.forEach(function (_, j) {
          var d = document.createElement("i");
          if (j === 0) d.classList.add("on");
          d.addEventListener("click", function () { stop(); show(j); play(); });
          dotsWrap.appendChild(d);
        });
      }
      var np = hero.querySelector(".a-next"), pp = hero.querySelector(".a-prev");
      if (np) np.addEventListener("click", function () { stop(); show(idx + 1); play(); });
      if (pp) pp.addEventListener("click", function () { stop(); show(idx - 1); play(); });

      /* swipe / mouse-drag to change slide + click suppression */
      var suppress = false, start = null;
      hero.addEventListener("click", function (e) {
        if (suppress) { e.preventDefault(); e.stopPropagation(); suppress = false; }
      }, { capture: true, passive: false });
      hero.addEventListener("pointerdown", function (e) {
        if (e.button !== undefined && e.button !== 0) return;
        start = { x: e.clientX, y: e.clientY, id: e.pointerId, moved: 0 };
      }, { passive: true });
      hero.addEventListener("pointermove", function (e) {
        if (!start || e.pointerId !== start.id) return;
        start.moved = Math.max(start.moved, Math.abs(e.clientX - start.x));
      }, { passive: true });
      hero.addEventListener("pointerup", function (e) {
        if (!start || e.pointerId !== start.id) return;
        var dx = e.clientX - start.x;
        var moved = start.moved;
        start = null;
        if (moved > 46) {
          suppress = true;
          if (dx < 0) show(idx + 1); else show(idx - 1);
          play();
        } else if (moved > 8) {
          suppress = true;
        }
        /* فاز ۲۳۹ — سرکوب سند (vit-spa.js) بعد از ژست‌های دارای حرکت افقی hero */
        if (suppress && typeof window.vitrinSuppressAfterSwipe === "function") {
          try { window.vitrinSuppressAfterSwipe(); } catch (err) { /* بی‌اثر */ }
        }
      }, { passive: true });
      hero.addEventListener("pointercancel", function () { start = null; });

      hero.addEventListener("mouseenter", stop);
      hero.addEventListener("mouseleave", play);
      show(0); play();
    });
  }

  /* ---------------- Countdowns ---------------- */
  function initCountdowns(scope) {
    var els = (scope || document).querySelectorAll("[data-countdown]");
    els.forEach(function (el) {
      var left = parseInt(el.getAttribute("data-countdown"), 10) || 3600;
      var D = el.querySelector(".cd-d"), H = el.querySelector(".cd-h"), M = el.querySelector(".cd-m"), S = el.querySelector(".cd-s");
      if (!H || !M || !S) return;
      function render() {
        if (left < 0) left = parseInt(el.getAttribute("data-countdown"), 10) || 3600;
        /* فاز ۲۲۹ — وقتی خانهٔ روز (.cd-d) وجود دارد، ساعت باقی‌ماندهٔ همان
           روز نمایش داده می‌شود (کمتر از ۲۴)؛ در حالت قدیمی ساعتِ کل. */
        var d = Math.floor(left / 86400);
        var h = D ? Math.floor((left % 86400) / 3600) : Math.floor(left / 3600);
        var m = Math.floor((left % 3600) / 60), s = left % 60;
        if (D) D.textContent = fa(d);
        H.textContent = fa(h < 10 ? "0" + h : h);
        M.textContent = fa(m < 10 ? "0" + m : m);
        S.textContent = fa(s < 10 ? "0" + s : s);
        left--;
      }
      render();
      setInterval(render, 1000);
    });
  }

  /* ---------------- Tabs ---------------- */
  function initTabs(scope) {
    var root = scope || document;
    root.querySelectorAll("[data-tabs]").forEach(function (box) {
      var btns = box.querySelectorAll("[data-tab]");
      var panels = box.querySelectorAll(":scope [data-panel]");
      btns.forEach(function (btn) {
        btn.addEventListener("click", function () {
          var id = btn.getAttribute("data-tab");
          btns.forEach(function (b) { b.classList.toggle("on", b === btn); });
          panels.forEach(function (p) { p.classList.toggle("on", p.getAttribute("data-panel") === id); });
        });
      });
    });
    root.querySelectorAll(".minitabs").forEach(function (mt) {
      mt.querySelectorAll("button").forEach(function (b) {
        b.addEventListener("click", function () {
          mt.querySelectorAll("button").forEach(function (x) { x.classList.toggle("on", x === b); });
        });
      });
    });
  }

  /* ---------------- Accordions (FAQ) ---------------- */
  function initAcc(scope) {
    (scope || document).querySelectorAll(".acc-head").forEach(function (h) {
      h.addEventListener("click", function () {
        h.parentElement.classList.toggle("open");
      });
    });
  }

  /* ---------------- Inline gallery (thumbs) ---------------- */
  function initGallery(scope) {
    (scope || document).querySelectorAll("[data-gallery]").forEach(function (g) {
      var main = g.querySelector(".gal-main img");
      g.querySelectorAll(".gal-thumbs button").forEach(function (b) {
        b.addEventListener("click", function (e) {
          e.preventDefault();
          g.querySelectorAll(".gal-thumbs button").forEach(function (x) { x.classList.toggle("on", x === b); });
          var img = b.querySelector("img");
          if (main && img) main.src = img.src;
        });
      });
      var mainBox = g.querySelector(".gal-main");
      if (mainBox) {
        mainBox.classList.add("gal-clickable");
        mainBox.addEventListener("click", function () {
          if (typeof window.VitrinLightboxOpen === "function") window.VitrinLightboxOpen();
        });
      }
    });
  }

  /* =====================================================================
     LIGHTBOX — gallery overlay with official/buyers tabs, grid mode
     config: window.VITRIN_GALLERY = { official:[{src,alt,video?}], buyers:[...] }
     ===================================================================== */
  var LB = { el: null, tab: "official", idx: 0, data: null };

  function lbEnsure() {
    if (LB.el) return LB.el;
    var ov = document.createElement("div");
    ov.className = "lb-ov";
    ov.innerHTML =
      '<button class="lb-close" aria-label="بستن">' + ico("x") + "</button>" +
      '<div class="lb-tabs" role="tablist">' +
        '<button class="on" data-lbtab="official">رسمی</button>' +
        '<button data-lbtab="buyers">خریداران</button>' +
      "</div>" +
      '<div class="lb-stage">' +
        '<button class="lb-nav lb-prev" aria-label="قبلی">' + ico("chevr") + "</button>" +
        '<div class="lb-frame"><img alt="تصویر محصول"><div class="lb-play">' + ico("play") + "</div></div>" +
        '<button class="lb-nav lb-next" aria-label="بعدی">' + ico("chevl") + "</button>" +
        '<div class="lb-counter"></div>' +
      "</div>" +
      '<div class="lb-strip-wrap"><div class="lb-strip"></div></div>' +
      '<button class="lb-gridbtn" aria-label="نمایش همه">' + ico("grid") + "<span>تصاویر همه</span></button>" +
      '<div class="lb-grid" hidden></div>';
    document.body.appendChild(ov);
    LB.el = ov;

    ov.querySelector(".lb-close").addEventListener("click", lbClose);
    ov.addEventListener("click", function (e) { if (e.target === ov) lbClose(); });
    ov.querySelector('[data-lbtab="official"]').addEventListener("click", function () { lbTab("official"); });
    ov.querySelector('[data-lbtab="buyers"]').addEventListener("click", function () { lbTab("buyers"); });
    ov.querySelector(".lb-prev").addEventListener("click", function () { lbStep(-1); });
    ov.querySelector(".lb-next").addEventListener("click", function () { lbStep(1); });
    ov.querySelector(".lb-gridbtn").addEventListener("click", lbToggleGrid);
    ov.querySelector(".lb-grid").addEventListener("click", function (e) {
      var b = e.target.closest("[data-i]");
      if (b) {
        LB.idx = +b.getAttribute("data-i");
        lbToggleGrid();
        lbRender();
      }
    });
    document.addEventListener("keydown", function (e) {
      if (!LB.el || !LB.el.classList.contains("on")) return;
      if (e.key === "Escape") lbClose();
      if (e.key === "ArrowLeft") lbStep(1);
      if (e.key === "ArrowRight") lbStep(-1);
    });
    /* swipe on stage */
    var sx = null;
    var stage = ov.querySelector(".lb-stage");
    stage.addEventListener("pointerdown", function (e) { sx = { x: e.clientX, id: e.pointerId }; }, { passive: true });
    stage.addEventListener("pointerup", function (e) {
      if (!sx || e.pointerId !== sx.id) return;
      var dx = e.clientX - sx.x; sx = null;
      if (Math.abs(dx) > 45) lbStep(dx < 0 ? 1 : -1);
    }, { passive: true });
    return ov;
  }

  function lbList() {
    return (LB.tab === "buyers" ? LB.data.buyers : LB.data.official) || [];
  }
  function lbTab(t) {
    LB.tab = t; LB.idx = 0;
    LB.el.querySelectorAll(".lb-tabs button").forEach(function (b) { b.classList.toggle("on", b.getAttribute("data-lbtab") === t); });
    lbBuildStrip();
    lbRender();
  }
  function lbStep(d) {
    var list = lbList();
    if (!list.length) return;
    LB.idx = (LB.idx + d + list.length) % list.length;
    lbRender();
  }
  function lbToggleGrid() {
    var grid = LB.el.querySelector(".lb-grid");
    var show = grid.hidden;
    if (show) {
      var all = [];
      LB.data.official.forEach(function (it, i) { all.push({ it: it, i: i, tab: "official" }); });
      (LB.data.buyers || []).forEach(function (it, i) { all.push({ it: it, i: i, tab: "buyers" }); });
      grid.innerHTML = all.map(function (o) {
        var label = o.tab === "buyers" ? '<span class="lb-gridtag">' + ico("user", "ic12") + " خریدار</span>" : "";
        return '<button data-i="' + o.i + '" data-tab="' + o.tab + '"><img src="' + o.it.src + '" alt="' + (o.it.alt || "") + '">' + label + "</button>";
      }).join("");
    }
    grid.hidden = !show;
    LB.el.querySelector(".lb-stage").hidden = show;
    LB.el.querySelector(".lb-strip-wrap").hidden = show;
  }

  function lbBuildStrip() {
    var strip = LB.el.querySelector(".lb-strip");
    var html = "";
    (LB.data.official || []).forEach(function (it, i) {
      html += '<button data-i="' + i + '"' + (it.video ? ' class="has-video"' : "") + "><img src=\"" + it.src + '" alt=""><span class="lb-vicon">' + ico("play") + "</span></button>";
    });
    if ((LB.data.buyers || []).length) {
      html += '<span class="lb-divider">' + ico("user", "ic14") + " تصاویر کاربران</span>";
      LB.data.buyers.forEach(function (it, i) {
        html += '<button data-i="' + i + '" class="lb-buyer"><img src="' + it.src + '" alt=""></button>';
      });
    }
    strip.innerHTML = html;
    strip.querySelectorAll("button").forEach(function (b) {
      b.addEventListener("click", function () {
        LB.idx = +b.getAttribute("data-i");
        lbRender();
      });
    });
  }

  function lbRender() {
    var list = lbList();
    if (!list.length) return;
    var it = list[Math.min(LB.idx, list.length - 1)];
    var img = LB.el.querySelector(".lb-frame img");
    img.src = it.src;
    img.alt = it.alt || "تصویر محصول";
    LB.el.querySelector(".lb-play").style.display = it.video ? "grid" : "none";
    LB.el.querySelector(".lb-counter").textContent = fa(LB.idx + 1) + " از " + fa(list.length);
    LB.el.querySelectorAll(".lb-strip button").forEach(function (b, i) {
      b.classList.toggle("on", +b.getAttribute("data-i") === LB.idx && b.classList.contains("lb-buyer") === (LB.tab === "buyers"));
    });
  }

  function lbOpen(tab, idx) {
    if (!window.VITRIN_GALLERY) return;
    LB.data = window.VITRIN_GALLERY;
    lbEnsure();
    LB.el.classList.add("on");
    document.body.style.overflow = "hidden";
    lbTab(tab || "official");
    if (idx) { LB.idx = idx; lbRender(); }
  }
  function lbClose() {
    if (!LB.el) return;
    LB.el.classList.remove("on");
    document.body.style.overflow = "";
    LB.el.querySelector(".lb-grid").hidden = true;
    LB.el.querySelector(".lb-stage").hidden = false;
    LB.el.querySelector(".lb-strip-wrap").hidden = false;
  }
  window.VitrinLightboxOpen = function () { lbOpen("official", 0); };

  /* =====================================================================
     THEME (light/dark) — lantern dark mode, persisted in localStorage
     toggle button is auto-injected into every .hacts header group
     ===================================================================== */
  function initTheme() {
    var saved = null;
    try { saved = localStorage.getItem("vit-theme"); } catch (e) {}
    if (saved === "dark" || saved === "light") {
      document.documentElement.setAttribute("data-theme", saved);
    }
    /* every .hacts header group + the standalone checkout bar */
    var hosts = Array.prototype.slice.call(document.querySelectorAll(".hacts"));
    document.querySelectorAll(".ch-theme").forEach(function (h) {
      if (!h.querySelector(".htheme")) hosts.push(h);
    });
    hosts.forEach(function (acts) {
      if (acts.querySelector(".htheme")) return;
      var b = document.createElement("button");
      b.className = "htheme";
      b.type = "button";
      b.setAttribute("aria-label", "تغییر تم روشن و تیره");
      b.setAttribute("title", "تغییر تم روشن / تیره");
      b.innerHTML =
        '<svg class="ic ic18 i-moon"><use href="#i-moon"/></svg>' +
        '<svg class="ic ic18 i-sun"><use href="#i-sun"/></svg>';
      if (acts.classList.contains("hacts")) acts.insertBefore(b, acts.firstChild);
      else acts.appendChild(b);
      b.addEventListener("click", function () {
        var cur = document.documentElement.getAttribute("data-theme") === "dark" ? "light" : "dark";
        document.documentElement.setAttribute("data-theme", cur);
        try { localStorage.setItem("vit-theme", cur); } catch (e) {}
        try { document.cookie = "vit-theme=" + cur + ";path=/;max-age=31536000;SameSite=Lax"; } catch (e) {}
      });
    });
  }

  /* ---------------- Qty steppers ---------------- */
  function initQty(scope) {
    (scope || document).querySelectorAll(".qty").forEach(function (q) {
      /* فاز ۲۳۵ — استپرهای سبد خرید (.cartline) اسکریپت خودشان را دارند
         (مین/ماکس واقعی + PUT)؛ هندلر نمایشی اینجا با آنها تداخل نمی‌کند */
      if (q.closest(".cartline")) return;
      var v = q.querySelector(".qv");
      var dec = q.querySelector("[data-d='-1']"), inc = q.querySelector("[data-d='1']");
      var val = parseInt((v.textContent || "1").replace(/[۰-۹]/g, function (c) { return FA.indexOf(c); }), 10) || 1;
      function set(n) { val = Math.max(1, Math.min(99, n)); v.textContent = fa(val); }
      if (dec) dec.addEventListener("click", function () { set(val - 1); });
      if (inc) inc.addEventListener("click", function () { set(val + 1); });
    });
  }

  /* ---------------- Favorite toggles ---------------- */
  function initFavs(scope) {
    (scope || document).querySelectorAll(".pfav").forEach(function (b) {
      /* دکمه‌های لایووایر (wire:id) و موتور علاقه‌مندی تک‌محصول (data-vit-fav)
         مدیریت خودشان را دارند — فقط فال‌بک‌های ساده تغییر ظاهر می‌دهند */
      if (b.hasAttribute("wire:id") || b.hasAttribute("data-vit-fav")) return;
      b.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        b.classList.toggle("on");
      });
    });
    (scope || document).querySelectorAll("[data-toggle]").forEach(function (b) {
      b.addEventListener("click", function (e) {
        e.preventDefault();
        b.classList.toggle("on");
      });
    });
  }

  /* ---------------- Comment likes ---------------- */
  function initComments(scope) {
    (scope || document).querySelectorAll("[data-like]").forEach(function (b) {
      b.addEventListener("click", function () {
        b.classList.toggle("liked");
        var n = b.querySelector("span");
        if (!n) return;
        var cur = parseInt((n.textContent || "0").replace(/[۰-۹]/g, function (c) { return FA.indexOf(c); }), 10) || 0;
        cur += b.classList.contains("liked") ? 1 : -1;
        n.textContent = fa(Math.max(0, cur));
      });
    });
    (scope || document).querySelectorAll("[data-replyto]").forEach(function (b) {
      b.addEventListener("click", function () {
        var form = document.querySelector("#comment-form");
        if (!form) return;
        form.scrollIntoView({ behavior: "smooth", block: "center" });
        var ta = form.querySelector("textarea");
        if (ta) ta.focus();
      });
    });
  }

  /* =====================================================================
     PRODUCT CARDS — wrap card images into links (open product page)
     فاز ۲۳۲ — تصویر و عنوان کارت محصول لینک واقعی می‌گیرند: به‌جای
     «product.html» قالبی، آدرس محصول از لینک‌های خود کارت خوانده می‌شود
     (لینک عنوان یا دکمهٔ مشاهده) تا کلیک روی تصویر هم به تک‌صفحهٔ محصول برود
     ===================================================================== */
  function linkifyCards() {
    document.querySelectorAll(".pcard .pimg img").forEach(function (img) {
      var parent = img.parentElement;
      if (parent.tagName === "A" || parent.querySelector(":scope > a.pimg-link")) return;
      var card = img.closest(".pcard");
      var src = card ? (card.querySelector("a.pname") || card.querySelector("a.padd")) : null;
      var href = src ? src.getAttribute("href") : "";
      if (!href || href === "product.html") return;
      var a = document.createElement("a");
      a.className = "pimg-link";
      a.href = href;
      a.setAttribute("aria-label", img.alt || "مشاهده محصول");
      parent.insertBefore(a, img);
      a.appendChild(img);
    });
  }

  /* =====================================================================
     MEGA MENU — Digikala style (right category rail + content panel)
     injected into every .cat-menu so all pages share one implementation
     ===================================================================== */
  /* VITRIN theme patch: real categories injected from Blade (window.VITRIN_MEGA) */
  var MEGA = (Array.isArray(window.VITRIN_MEGA) && window.VITRIN_MEGA.length) ? window.VITRIN_MEGA : [
    {
      t: "کالای دیجیتال", icon: "smartphone",
      cols: [
        { t: "اپل", items: ["آیفون", "آیپد", "مک‌بوک", "اپل واچ", "ایرپاد", "مک‌مینی", "اجسور اپل"] },
        { t: "سامسونگ", items: ["گلکسی S سری", "گلکسی A سری", "گلکسی Z فولد و فلیپ", "گلکسی تب", "گلکسی واچ", "بادج و گجت"] },
        { t: "شیائومی", items: ["گوشی شیائومی", "ردمی نوت", "پوکو", "ردمی پد", "شیائومی واچ", "لوازم جانبی"] }
      ],
      hot: ["لپ‌تاپ", "آیفون", "مک‌بوک", "قاب گوشی", "پاوربانک"],
      banner: { t: "ایونت‌های گیمینگ", s: "انتشار تا ۱۲ مهر", c: "#7c3aed" }
    },
    {
      t: "موبایل و تبلت", icon: "phone",
      cols: [
        { t: "گوشی موبایل", items: ["گوشی اپل", "گوشی سامسونگ", "گوشی شیائومی", "گوشی نوکیا", "گوشی آنر", "گوشی اکسپریا"] },
        { t: "تبلت", items: ["تبلت اپل", "تبلت سامسونگ", "ردمی پد", "تبلت لنوو", "قلم و لوازم"] },
        { t: "لوازم جانبی", items: ["قاب و گلس", "پاوربانک", "شارژر و کابل", "هولدر و پایه", "حافظه جانبی"] }
      ],
      hot: ["آیفون ۱۸", "گلکسی S26", "پاوربانک", "گلس نانو"],
      banner: { t: "شگفت‌انگیز موبایل", s: "تا ۵۰٪ تخفیف", c: "#e62e4d" }
    },
    {
      t: "لپ‌تاپ و کامپیوتر", icon: "laptop",
      cols: [
        { t: "لپ‌تاپ", items: ["لپ‌تاپ گیمینگ", "اولترابوک", "لپ‌تاپ اداری", "مک‌بوک", "لپ‌تاپ دانشجویی"] },
        { t: "قطعات کامپیوتر", items: ["کارت گرافیک", "پردازنده", "رم و حافظه", "مادربورد", "پاور و کیس"] },
        { t: "لوازم جانبی", items: ["موس و کیبورد", "مانیتور", "هدست گیمینگ", "کیف و کوله", "دوک شارژی"] }
      ],
      hot: ["لپ‌تاپ گیمینگ", "مانیتور ۱۸۰", "SSD", "کولر لپ‌تاپ"],
      banner: { t: "جشنواره لپ‌تاپ", s: "اقساط تا ۱۲ ماه", c: "#0e9f6e" }
    },
    {
      t: "آرایشی و بهداشتی", icon: "stethoscope",
      cols: [
        { t: "آرایش صورت", items: ["کرم پودر", "رژ لب", "رژگونه", "سایه و مداد چشم", "پنکیک"] },
        { t: "مراقبت پوست", items: ["کرم ضدآفتاب", "مرطوب‌کننده", "سرم ویزاتمین", "ماسک صورت", "شست‌وشو"] },
        { t: "عطر و ادکلن", items: ["عطر زنانه", "ادکلن مردانه", "بادی اسپلش", "ست هدیه عطر"] }
      ],
      hot: ["ضدآفتاب", "سرم C", "عطر زنانه", "ریش‌تراش"],
      banner: { t: "فروشگاه زیبایی اوپا", s: "تا ۴۰٪ تخفیف", c: "#db2777" }
    },
    {
      t: "خانه و آشپزخانه", icon: "home",
      cols: [
        { t: "لوازم برقی", items: ["جاروبرقی", "ماشین لباسشویی", "یخچال و فریزر", "پلوپز و سرخ‌کن", "چای‌ساز"] },
        { t: "سرویس و پذیرایی", items: ["سرویس غذاخوری", "ظروف پیرکس", "قاشق چنگال", "سرویس چای"] },
        { t: "دکوراسیون", items: ["روشنایی", "فرش و گلیم", "پرده و موکت", "ساعت دیواری"] }
      ],
      hot: ["سرخ‌کن بدون روغن", "جارو رباتیک", "پلوپز", "روشنایی LED"],
      banner: { t: "خانه‌تکانی اوپایی", s: "کمتر از ۳۹۹ هزار", c: "#ea580c" }
    },
    {
      t: "مد و پوشاک", icon: "shirt",
      cols: [
        { t: "زنانه", items: ["مانتو و پالتو", "شومیز و بلوز", "کیف زنانه", "کفش زنانه", "شال و روسری"] },
        { t: "مردانه", items: ["تیشرت و پیراهن", "شلوار جین", "کفش مردانه", "کاپشن", "کلاه"] },
        { t: "ورزشی", items: ["کفش رانینگ", "لباس ورزشی", "کوله ورزشی", "جوراب اسپرت"] }
      ],
      hot: ["مانتو مجلسی", "کفش رانینگ", "کاپشن پافر", "کیف دوشی"],
      banner: { t: "مد روز پاییزی", s: "تا ۶۰٪ تخفیف", c: "#b45309" }
    },
    {
      t: "سوپرمارکت اوپا", icon: "basket",
      cols: [
        { t: "خواروبار", items: ["برنج و حبوبات", "روغن و لبنیات", "چای و قهوه", "تن‌ماهی و کنسرو"] },
        { t: "تنقلات", items: ["شکلات و آبنبات", "چیپس و پفک", "مغزیجات", "بیسکویت"] },
        { t: "شوینده و بسته‌بندی", items: ["مایع ظرفشویی", "پودر لباسشویی", "دستمال کاغذی", "فویل و سلفون"] }
      ],
      hot: ["برنج ایرانی", "قهوه اسپرسو", "مغزیجات", "پروتئین"],
      banner: { t: "سبد سوپرمارکت", s: "ارسال رایگان از ۵۰۰ هزار", c: "#16a34a" }
    },
    {
      t: "کتاب و لوازم تحریر", icon: "book",
      cols: [
        { t: "کتاب چاپی", items: ["رمان و داستان", "روانشناسی", "کمک‌درسی کنکور", "کودک و نوجوان"] },
        { t: "لوازم تحریر", items: ["نوشت‌افزار", "دفتر و کوله", "ملزومات اداری", "ابزار نقاشی"] }
      ],
      hot: ["کتاب کمک‌درسی", "خودکار ترک", "کوله دانشجویی"],
      banner: { t: "جشنواره کتاب اوپا", s: "۲۵٪ تخفیف", c: "#2563eb" }
    },
    {
      t: "اسباب‌بازی و کودک", icon: "smile",
      cols: [
        { t: "اسباب‌بازی", items: ["عروسک پولیشی", "لگو و ساختنی", "ماشین کنترلی", "پازل و فکری"] },
        { t: "سیسمونی", items: ["کالسکه و کریر", "صندلی ماشین", "ساک لوازم", "پوشک و مرطوب‌کننده"] }
      ],
      hot: ["لگو", "کالسکه", "عروسک", "ترولی"],
      banner: { t: "دنیای کودکان", s: "تا ۳۵٪ تخفیف", c: "#f59e0b" }
    },
    {
      t: "ورزش و سفر", icon: "dumbbell",
      cols: [
        { t: "کمپینگ و سفر", items: ["چادر و کوله", "کفش کوهنوردی", "چراغ قوه", "فلاسک و یخ‌دان"] },
        { t: "بدنسازی", items: ["دمبل و هالتر", "تردمیل و دوچرخه", "مکمل ورزشی", "لباس تمرین"] }
      ],
      hot: ["کوله کوهنوردی", "دمبل", "تردمیل", "چادر"],
      banner: { t: "چالش تناسب اوپا", s: "اقساط تجهیزات", c: "#059669" }
    },
    {
      t: "خودرو و ابزار", icon: "car",
      cols: [
        { t: "لوازم خودرو", items: ["ضبط و مانیتور", "دوربین دنده‌عقب", "روکش صندلی", "بخار و شست‌وشو"] },
        { t: "ابزار و یراق", items: ["درل و پیچ‌گوشتی", "جعبه ابزار", "نردبان", "لوازم برق ساختمان"] }
      ],
      hot: ["دوربین خودرو", "درل شارژی", "جعبه ابزار"],
      banner: { t: "کارگاه اوپا", s: "تا ۳۰٪ تخفیف", c: "#475569" }
    },
    {
      t: "ساعت و زیورآلات", icon: "gem",
      cols: [
        { t: "ساعت", items: ["ساعت مچی مردانه", "ساعت زنانه", "اسمارت واچ", "ساعت بچه‌گانه"] },
        { t: "زیورآلات", items: ["گردنبند", "دستبند", "انگشتر", "گوشواره", "ست نقره"] }
      ],
      hot: ["اسمارت واچ", "نقره زنانه", "ساعت کاسیو"],
      banner: { t: "گالری اوپا", s: "ارسال در جعبه کادو", c: "#a21caf" }
    },
    {
      t: "هدیه و صنایع دستی", icon: "gift",
      cols: [
        { t: "کارت هدیه", items: ["گیفت‌کارت اوپا", "گیفت‌کارت گیم", "کارت شارژ"] },
        { t: "صنایع دستی", items: ["ظروف سفالی", "تابلو و قاب", "بافت و ترمه", "شمع و عطر"] }
      ],
      hot: ["گیفت‌کارت", "ست کادویی", "تابلو مینیمال"],
      banner: { t: "ست‌های کادویی", s: "برای هر مناسبت", c: "#9333ea" }
    }
  ];

  /* =================================================================
     SIDEBAR MEGA (v1.4, mockup-3) — start-side rail of categories +
     a switchable content panel (columns / hot searches / banner),
     height capped at 410px. Rendered into every .mega container.
     ================================================================= */
  /* VITRIN theme patch: item helper — string or {t, href} */
  function megaItemLabel(it) { return (it && typeof it === "object") ? (it.t || "") : String(it || ""); }
  function megaItemHref(it, fallback) { return (it && typeof it === "object" && it.href) ? it.href : fallback; }

  function buildMegaSidebar(root, mega) {
    if (mega.classList.contains("mside") && mega.querySelector(".mside-rail")) return;
    mega.classList.add("mside");
    mega.innerHTML =
      '<ul class="mside-rail" aria-label="دسته‌های اصلی">' +
        MEGA.map(function (c, i) {
          return '<li data-i="' + i + '"' + (i === 0 ? ' class="on"' : "") + ">" +
            '<button type="button" class="mritem"><span class="mico">' + ico(c.icon, "ic16") +
            '</span><span class="clamp1">' + c.t + "</span></button></li>";
        }).join("") +
      "</ul>" +
      '<div class="mside-body">' +
        MEGA.map(function (c, i) {
          var cols = c.cols.map(function (col) {
            /* عنوان مادر (mct) هم لینک‌دار شد — کلیک روی آن به صفحهٔ همان دسته می‌رود */
            return '<div class="mv-col"><a class="mct" href="' + megaItemHref(col, "category.html") + '">' + col.t + "</a><ul>" +
              col.items.map(function (it) { return '<li><a href="' + megaItemHref(it, "category.html") + '">' + megaItemLabel(it) + "</a></li>"; }).join("") +
            "</ul></div>";
          }).join("");
          return '<div class="mview' + (i === 0 ? " on" : "") + '" data-i="' + i + '">' +
            '<div class="mv-head">' +
              '<span class="mv-ico">' + ico(c.icon, "ic20") + "</span>" +
              '<span class="mv-t"><b>دسته‌بندی ' + c.t + "</b><i>همه زیرمجموعه‌های این دسته را ببینید</i></span>" +
              '<a class="mv-all" href="' + (c.href || "category.html") + '">صفحه محصولات ' + c.t + ' ' + ico("chevl", "ic14") + '</a>' +
            "</div>" +
            '<div class="mv-cols">' + cols + "</div>" +
            '<div class="mv-foot">' +
              (c.hot && c.hot.length ? '<div class="mv-hot"><span class="mh-t">' + ico("flame", "ic14") + " جستجوه‌های پرتکرار در " + c.t + "</span>" +
                c.hot.map(function (h) { return '<a class="fchip" href="' + megaItemHref(h, "category.html") + '">' + megaItemLabel(h) + "</a>"; }).join("") +
              "</div>" : "") +
              (c.banner ? '<a class="mv-banner"' + (c.banner.img ? ' style="--bc:' + (c.banner.c || "#e62e4d") + ';background-image:linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)),url(' + c.banner.img + ')"' : ' style="--bc:' + (c.banner.c || "#e62e4d") + '"') + ' href="' + (c.banner.href || "category.html") + '"><b>' + c.banner.t + "</b><i>" + c.banner.s +
                '</i><span class="mvb-btn">' + ico("chevl", "ic12") + " مشاهده پیشنهاد</span></a>" : "") +
            "</div>" +
          "</div>";
        }).join("") +
      "</div>";
    var lis = Array.prototype.slice.call(mega.querySelectorAll(".mside-rail li"));
    var views = Array.prototype.slice.call(mega.querySelectorAll(".mview"));
    function activate(i) {
      lis.forEach(function (li) { li.classList.toggle("on", li.getAttribute("data-i") === String(i)); });
      views.forEach(function (v) { v.classList.toggle("on", v.getAttribute("data-i") === String(i)); });
    }
    lis.forEach(function (li) {
      var i = li.getAttribute("data-i");
      li.addEventListener("mouseenter", function () { activate(i); });
      li.querySelector(".mritem").addEventListener("click", function (e) {
        e.preventDefault(); activate(i);
      });
    });
  }

  function initMegaMenu() {
    document.querySelectorAll(".cat-menu").forEach(function (root) {
      /* opt-in accordion menu (.mega-dk, height 410px) — only when the page asks for it */
      if (root.hasAttribute("data-mega-dk")) { buildMegaAccordion(root); return; }

      /* default: Digikala-style sidebar mega menu (v1.4, height 410px) */
      var mega = root.querySelector(".mega");
      if (!mega) return;
      buildMegaSidebar(root, mega);

      var closeTimer = null;
      function openNow() {
        if (closeTimer) { clearTimeout(closeTimer); closeTimer = null; }
        root.classList.add("open");
      }
      function closeLater() {
        /* forgiving hover-intent: stay open for a moment so the user can
           travel from the button to the menu without it snapping shut */
        if (closeTimer) clearTimeout(closeTimer);
        closeTimer = setTimeout(function () {
          root.classList.remove("open");
          closeTimer = null;
        }, 280);
      }
      root.addEventListener("mouseenter", openNow);
      root.addEventListener("mouseleave", closeLater);
      mega.addEventListener("mouseenter", openNow);

      var btn = root.querySelector(".catbtn");
      if (btn) {
        btn.addEventListener("click", function (e) {
          e.stopPropagation();
          root.classList.toggle("open");
        });
      }
      document.addEventListener("click", function (e) {
        if (!root.contains(e.target)) root.classList.remove("open");
      });
      document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") root.classList.remove("open");
      });
    });
  }

  /* accordion variant — enabled with <div class="cat-menu" data-mega-dk> */
  function buildMegaAccordion(root) {
    root.innerHTML =
      '<button class="catbtn" type="button" aria-haspopup="true">' + ico("grid", "ic18") + " دسته‌بندی کالاها " + ico("chevd", "ic14") + "</button>" +
      '<div class="mega-dk">' +
        '<div class="mdk-head">' + ico("grid", "ic16") + "<span>دسته‌بندی کالاها</span>" +
          '<button class="mdk-close" type="button" aria-label="بستن">' + ico("x", "ic16") + "</button>" +
        "</div>" +
        '<ul class="mdk-acc no-sb">' +
          MEGA.map(function (c) {
            var subs = c.cols.map(function (col) {
              /* عنوان مادر در حالت آکاردئون هم لینک‌دار شد */
              return '<div class="mdk-subcol"><a class="mdk-subtitle" href="' + megaItemHref(col, "category.html") + '">' + ico(c.icon, "ic12") + " " + col.t + "</a>" +
                '<div class="mdk-subgrid">' +
                  col.items.map(function (it) { return '<a href="' + megaItemHref(it, "category.html") + '">' + megaItemLabel(it) + "</a>"; }).join("") +
                "</div></div>";
            }).join("");
            return '<li>' +
              '<button class="mdk-item" type="button">' +
                '<span class="mdk-mico">' + ico(c.icon, "ic16") + "</span>" +
                '<span class="mdk-name">' + c.t + "</span>" +
                '<span class="mdk-chev">' + ico("chevd", "ic14") + "</span>" +
              "</button>" +
              '<div class="mdk-sub"><div class="mdk-subin"><div class="mdk-subwrap">' + subs +
                '<a class="mdk-all" href="' + (c.href || "category.html") + '">' + ico("external", "ic12") + " مشاهده همه کالاهای «" + c.t.replace(" اوپا", "") + "»</a>" +
              "</div></div></div>" +
            "</li>";
          }).join("") +
        "</ul>" +
        '<div class="mdk-foot2">' +
          '<a class="mdk-fpromo" href="index.html">' + ico("flame", "ic14") + " شگفت‌انگیز امروز اوپا</a>" +
          '<a class="mdk-fall" href="' + (window.VITRIN_NAV && window.VITRIN_NAV.category ? window.VITRIN_NAV.category : "category.html") + '" aria-label="همه دسته‌ها">' + ico("layers", "ic16") + "</a>" +
        "</div>" +
      "</div>";

    var lis = Array.prototype.slice.call(root.querySelectorAll(".mdk-acc > li"));
    function openLi(li) {
      lis.forEach(function (l) { l.classList.toggle("open", l === li); });
    }
    lis.forEach(function (li) {
      li.querySelector(".mdk-item").addEventListener("click", function (e) {
        e.stopPropagation();
        var was = li.classList.contains("open");
        openLi(was ? null : li);
      });
      li.addEventListener("mouseenter", function () { openLi(li); });
    });
    root.querySelector(".catbtn").addEventListener("click", function (e) {
      e.stopPropagation();
      var open = root.classList.toggle("open");
      document.querySelectorAll(".cat-menu.open").forEach(function (m) { if (m !== root) m.classList.remove("open"); });
      if (open && lis[0]) openLi(lis[0]);
    });
    root.querySelector(".mdk-close").addEventListener("click", function (e) {
      e.stopPropagation();
      root.classList.remove("open");
    });
    document.addEventListener("click", function (e) {
      if (!root.contains(e.target)) root.classList.remove("open");
    });
  }

  /* =====================================================================
     REVIEW MODALS — guest simple flow + buyer 3-step wizard
     config: window.VITRIN_PRODUCT = { title, img, color, seller, price }
     ===================================================================== */
  var MOD_CSS_READY = false;

  function prodSummary(p) {
    if (!p) return "";
    return '<div class="rv-prod"><img src="' + p.img + '" alt="">' +
      '<div class="rv-prodt"><b>' + p.title + "</b>" +
      '<div class="rv-prodm">' + (p.color ? '<span class="dot" style="background:#b8a894"></span> ' + p.color : "") +
      (p.seller ? " <i>•</i> " + p.seller : "") + (p.price ? " <i>•</i> " + p.price : "") + "</div></div></div>";
  }

  function modalShell(title, stepLabel) {
    var ov = document.createElement("div");
    ov.className = "rv-ov";
    ov.innerHTML =
      '<div class="rv-modal" role="dialog" aria-modal="true">' +
        '<div class="rv-head"><b class="rv-title">' + title + "</b>" +
          (stepLabel ? '<span class="rv-step">' + stepLabel + "</span>" : "") +
          '<button class="rv-x" aria-label="بستن">' + ico("x") + "</button></div>" +
        '<div class="rv-body"></div>' +
      "</div>";
    document.body.appendChild(ov);
    document.body.style.overflow = "hidden";
    function close() { ov.remove(); document.body.style.overflow = ""; document.removeEventListener("keydown", esc); }
    function esc(e) { if (e.key === "Escape") close(); }
    document.addEventListener("keydown", esc);
    ov.addEventListener("click", function (e) { if (e.target === ov) close(); });
    ov.querySelector(".rv-x").addEventListener("click", close);
    return { ov: ov, body: ov.querySelector(".rv-body"), close: close };
  }

  function guestModal(cfg) {
    var m = modalShell("ثبت دیدگاه");
    m.body.innerHTML =
      prodSummary(cfg) +
      '<div class="rv-label">متن دیدگاه:<b class="req">*</b></div>' +
      '<textarea class="rv-ta" placeholder="نظر خود را در مورد این کالا با کاربران دیگر به اشتراک بگذارید..."></textarea>' +
      '<div class="rv-row">' +
        '<div class="rv-select">' + ico("user", "ic14") + "<select><option>ارسال با نام شما</option><option>علی ر.</option><option>ناشناس</option></select>" + ico("chevd", "ic14") + "</div>" +
        '<label class="rv-anon"><input type="checkbox"><span class="box">' + ico("check", "ic12") + "</span> ثبت به‌صورت ناشناس</label>" +
      "</div>" +
      '<button class="rv-submit" disabled>ثبت دیدگاه</button>' +
      '<div class="rv-note">ثبت دیدگاه به معنی موافقت با <a href="#">قوانین انتشار دیدگاه‌ها</a> است.</div>';
    var ta = m.body.querySelector(".rv-ta");
    var btn = m.body.querySelector(".rv-submit");
    ta.addEventListener("input", function () {
      btn.disabled = ta.value.trim().length < 3;
      btn.classList.toggle("ready", !btn.disabled);
    });
    btn.addEventListener("click", function () {
      m.body.innerHTML = '<div class="rv-done"><span class="rv-doneic">' + ico("checkc") + '</span><b>دیدگاه شما ثبت شد</b><p>پس از تأیید کارشناسان اوپا، دیدگاه شما منتشر خواهد شد.</p><button class="rv-submit ready">بستن</button></div>';
      m.body.querySelector(".rv-submit").addEventListener("click", m.close);
    });
  }

  function buyerModal(cfg) {
    var m = modalShell("ثبت امتیاز و دیدگاه", "مرحله ۱ از ۳");
    var rating = 0, step = 1;
    m.body.innerHTML =
      prodSummary(cfg) +
      '<div class="rv-q">به این کالا چه امتیازی می‌دهید؟</div>' +
      '<div class="rv-stars">' + [1, 2, 3, 4, 5].map(function (n) {
        return '<button type="button" data-r="' + n + '"><span class="rs">' + ico("star") + "</span><span class=\"rn\">" + fa(n) + "</span></button>";
      }).join("") + "</div>" +
      '<button class="rv-submit" disabled>ادامه</button>';

    var btn = m.body.querySelector(".rv-submit");
    var stepEl = m.ov.querySelector(".rv-step");
    m.body.querySelectorAll(".rv-stars button").forEach(function (b) {
      b.addEventListener("click", function () {
        rating = +b.getAttribute("data-r");
        m.body.querySelectorAll(".rv-stars button").forEach(function (x, j) {
          x.classList.toggle("sel", j < rating);
        });
        btn.disabled = false;
        btn.classList.add("ready");
      });
    });
    btn.addEventListener("click", function () {
      if (step === 1) {
        step = 2;
        stepEl.textContent = "مرحله ۲ از ۳";
        m.body.innerHTML =
          '<div class="rv-mini">' +
            '<div class="rv-mini-stars">' + [1, 2, 3, 4, 5].map(function (n) {
              return '<span class="' + (n <= rating ? "on" : "") + '">' + ico("star") + "</span>";
            }).join("") + "</div>" +
            '<span class="rv-mini-t">امتیاز شما: ' + fa(rating) + " از " + fa(5) + "</span>" +
          "</div>" +
          '<div class="rv-label">متن دیدگاه:<b class="req">*</b></div>' +
          '<textarea class="rv-ta" placeholder="تجربه‌تان از این کالا را با دیگران به اشتراک بگذارید..."></textarea>' +
          '<div class="frow g10">' +
            '<input class="inp" type="text" placeholder="مزایا (با ویرگول جدا کنید)">' +
            '<input class="inp" type="text" placeholder="معایب (با ویرگول جدا کنید)">' +
          "</div>" +
          '<div class="rv-row">' +
            '<div class="rv-select">' + ico("user", "ic14") + "<select><option>ارسال با نام شما</option><option>علی ر.</option><option>ناشناس</option></select>" + ico("chevd", "ic14") + "</div>" +
            '<label class="rv-anon"><input type="checkbox"><span class="box">' + ico("check", "ic12") + "</span> ثبت به‌صورت ناشناس</label>" +
          "</div>" +
          '<div class="rv-q2">آیا می‌خواهید عکس یا ویدیویی از این کالا اضافه کنید؟</div>' +
          '<button class="rv-addmedia" type="button">' + ico("imageplus", "ic18") + " افزودن عکس و ویدیو</button>" +
          '<div class="rv-note">ایمیل و شماره تماس شما هرگز نمایش داده نمی‌شود.</div>' +
          '<div class="rv-btns"><button class="btn btn-ghost" data-back>بازگشت</button><button class="rv-submit" disabled>ثبت امتیاز و دیدگاه</button></div>';
        var ta = m.body.querySelector(".rv-ta");
        var sub = m.body.querySelector(".rv-submit");
        ta.addEventListener("input", function () {
          sub.disabled = ta.value.trim().length < 3;
          sub.classList.toggle("ready", !sub.disabled);
        });
        m.body.querySelector(".rv-addmedia").addEventListener("click", function () {
          this.classList.toggle("picked");
          this.innerHTML = this.classList.contains("picked")
            ? ico("checkc", "ic18") + " ۲ فایل انتخاب شد"
            : ico("imageplus", "ic18") + " افزودن عکس و ویدیو";
        });
        m.body.querySelector("[data-back]").addEventListener("click", function () { m.close(); });
        sub.addEventListener("click", function () {
          step = 3;
          stepEl.textContent = "مرحله ۳ از ۳";
          m.body.innerHTML =
            '<div class="rv-done"><span class="rv-doneic ok">' + ico("checkc") + "</span><b>دیدگاه شما با موفقیت ثبت شد</b>" +
            "<p>پس از تأیید کارشناسان اوپا منتشر خواهد شد.</p>" +
            '<span class="rv-points">' + ico("coins", "ic16") + " +۲۵ امتیاز اوپاکلاب</span>" +
            '<button class="rv-submit ready">بستن</button></div>';
          m.body.querySelector(".rv-submit").addEventListener("click", m.close);
        });
      }
    });
  }

  function initReviewModals(scope) {
    (scope || document).querySelectorAll("[data-modal-review]").forEach(function (b) {
      b.addEventListener("click", function () { guestModal(window.VITRIN_PRODUCT || null); });
    });
    (scope || document).querySelectorAll("[data-modal-review-buyer]").forEach(function (b) {
      b.addEventListener("click", function () { buyerModal(window.VITRIN_PRODUCT || null); });
    });
  }

  /* =====================================================================
     CHECKOUT — address picker, express/normal shipping, time slots,
     payment methods, order submit state (sidebar + mobile bar)
     ===================================================================== */
  function initCheckout() {
    var root = document.querySelector("[data-checkout]");
    if (!root) return;

    /* address picker */
    var addrBar = root.querySelector("[data-co-addr-text]");
    var picker = root.querySelector("[data-co-addr-picker]");
    var addrToggle = root.querySelector("[data-co-addr-toggle]");
    root.querySelectorAll("[data-co-addr]").forEach(function (card) {
      card.addEventListener("click", function () {
        root.querySelectorAll("[data-co-addr]").forEach(function (c) { c.classList.toggle("on", c === card); });
        var t = card.getAttribute("data-co-addr");
        if (addrBar && t) addrBar.textContent = t;
        if (picker) picker.hidden = true;
      });
    });
    if (addrToggle && picker) {
      addrToggle.addEventListener("click", function () { picker.hidden = !picker.hidden; });
    }

    /* shipping method switch (express / normal) */
    root.querySelectorAll("[data-co-ship]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var id = btn.getAttribute("data-co-ship");
        root.querySelectorAll("[data-co-ship]").forEach(function (b) { b.classList.toggle("on", b === btn); });
        root.querySelectorAll("[data-co-ship-panel]").forEach(function (p) {
          p.hidden = p.getAttribute("data-co-ship-panel") !== id;
        });
      });
    });

    /* time slots + express windows — any pick arms the order button */
    function armOrder() {
      if (!root.classList.contains("co-ready")) {
        root.classList.add("co-ready");
        root.querySelectorAll("[data-co-when-label]").forEach(function (el) {
          el.textContent = root.getAttribute("data-co-last-when") || "";
        });
      }
    }
    root.querySelectorAll("[data-co-slot]").forEach(function (slot) {
      slot.addEventListener("click", function () {
        root.querySelectorAll("[data-co-slot]").forEach(function (s) { s.classList.toggle("on", s === slot); });
        root.setAttribute("data-co-last-when", slot.getAttribute("data-co-slot"));
        armOrder();
      });
    });
    root.querySelectorAll("[data-co-quick]").forEach(function (q) {
      q.addEventListener("click", function () {
        root.querySelectorAll("[data-co-quick]").forEach(function (x) { x.classList.toggle("on", x === q); });
        root.setAttribute("data-co-last-when", "ارسال فوری • " + q.getAttribute("data-co-quick"));
        armOrder();
      });
    });

    /* payment methods */
    var payLabel = root.querySelector("[data-co-pay-label]");
    root.querySelectorAll("[data-co-pay]").forEach(function (m) {
      m.addEventListener("click", function () {
        root.querySelectorAll("[data-co-pay]").forEach(function (x) { x.classList.toggle("on", x === m); });
        if (payLabel) payLabel.textContent = m.getAttribute("data-co-pay") || "";
      });
    });

    /* submit */
    function submitFlow() {
      if (!root.classList.contains("co-ready")) {
        var zone = root.querySelector("[data-co-slotzone]");
        if (!zone || zone.offsetParent === null) zone = root.querySelector(".co-ship");
        if (zone) {
          zone.scrollIntoView({ behavior: "smooth", block: "center" });
          zone.classList.remove("co-nudge");
          void zone.offsetWidth;
          zone.classList.add("co-nudge");
        }
        return;
      }
      var done = root.querySelector("[data-co-done]");
      if (!done) return;
      var serial = root.querySelector("[data-co-serial]");
      if (serial) {
        var code = Math.floor(100000 + Math.random() * 900000);
        serial.textContent = "کد سفارش: VTR-" + fa(14030915) + "-" + fa(code);
      }
      var payNote = root.querySelector("[data-co-pay-note]");
      if (payNote && payLabel) {
        payNote.textContent = " روش پرداخت: " + payLabel.textContent + ".";
      }
      done.classList.add("on");
      document.body.style.overflow = "hidden";
    }
    root.querySelectorAll("[data-co-submit]").forEach(function (b) { b.addEventListener("click", submitFlow); });
    root.querySelectorAll("[data-co-done-close]").forEach(function (b) {
      b.addEventListener("click", function () {
        var done = root.querySelector("[data-co-done]");
        if (done) done.classList.remove("on");
        document.body.style.overflow = "";
      });
    });

    /* discount code — apply / error + reflected in the summary */
    var disc = root.querySelector("[data-co-disc]");
    if (disc) {
      var dInput = disc.querySelector("[data-co-disc-input]");
      var dMsg = disc.querySelector("[data-co-disc-msg]");
      var dApply = function () {
        var v = ((dInput && dInput.value) || "").trim();
        if (dMsg) dMsg.classList.remove("err");
        if (v.length < 4) {
          if (dMsg) {
            dMsg.hidden = false;
            dMsg.classList.add("err");
            dMsg.querySelector("span").innerHTML =
              "کد تخفیف معتبر نیست! کد باید حداقل ۴ نویسه باشد و با حروف لاتین وارد شود.";
          }
          return;
        }
        if (dMsg) {
          dMsg.hidden = false;
          dMsg.querySelector("span").innerHTML =
            "کد تخفیف <b>" + v.toUpperCase() + "</b> با موفقیت اعمال شد — <b class=\"green\">۲۳٬۴۹۰٬۰۰۰ تومان تخفیف</b>";
        }
        if (dInput) dInput.value = "";
        var row = root.querySelector("[data-co-disc-row]");
        if (row) row.hidden = false;
        root.querySelectorAll("[data-co-total]").forEach(function (t) {
          t.innerHTML = "۴۴۶٬۳۲۹٬۰۰۰ <small class=\"fs10 fw7\">تومان</small>";
        });
        var tm = root.querySelector("[data-co-total-m]");
        if (tm) tm.innerHTML = "۴۴۶٬۳۲۹٬۰۰۰ <small class=\"fs10 fw7 sub\">تومان</small>";
      };
      var dBtn = disc.querySelector("[data-co-disc-apply]");
      if (dBtn) dBtn.addEventListener("click", dApply);
      if (dInput) dInput.addEventListener("keydown", function (e) { if (e.key === "Enter") dApply(); });
    }
  }

  /* ---------------- Reading progress + scrollspy + sticky buy + to-top ----------------
     فاز ۲۳۶/۲۳۷ — کل هدر sticky است (خواستهٔ کاربر) و در همهٔ حالت‌ها ثابت
     می‌ماند. فقط «نوار منوها» (.hnav) هوشمند است: با اسکرول به پایین مخفی و
     با اسکرول به بالا به‌صورت لایهٔ شناور زیر هدر نمایش داده می‌شود.
     مهم: منو هرگز ارتفاع سند را عوض نمی‌کند (position:absolute) — چون تغییر
     ارتفاع داخل هدر sticky باعث پرش اسکرول (scroll anchoring کروم) و
     چشمک‌زدن مداوم مخفی/نمایش می‌شد. فقط کلاس جابه‌جا می‌شود؛ بدون reflow. */
  function initScrollFX() {
    var bar = document.querySelector(".read-progress i");
    var toTop = document.querySelector(".to-top");
    var stickyBuy = document.querySelector(".sticky-buy");
    var buybox = document.querySelector("[data-buybox]");

    /* --- موتور نوار منوها (هدر sticky + منوی شناور جهت‌دار) --- */
    var hdr = document.querySelector("body > header");
    var nav = hdr ? hdr.querySelector(".hnav") : null;
    if (nav && !document.querySelector("[data-checkout]")) {
      var navTrigger = 0;   /* انتهای هدر در جریان طبیعی سند */
      var navShown = false;
      var lastY = window.scrollY || 0;

      var navMeasure = function () {
        navTrigger = (hdr.offsetTop || 0) + (hdr.offsetHeight || 0);
      };
      var navShow = function () {
        if (navShown) return;
        nav.classList.add("vit-nav-show");
        navShown = true;
      };
      var navHide = function () {
        if (!navShown) return;
        nav.classList.remove("vit-nav-show");
        navShown = false;
      };
      navMeasure();
      /* وضعیت اولیه — بالای صفحه منو نمایان است */
      if ((window.scrollY || 0) <= navTrigger + 2) navShow();

      var rT = null;
      window.addEventListener("resize", function () {
        clearTimeout(rT);
        rT = setTimeout(function () { navMeasure(); }, 120);
      });
      /* بارگذاری دیرهنگام فونت/تصاویر می‌تواند ارتفاع هدر را عوض کند */
      window.addEventListener("load", navMeasure);
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(navMeasure);

      window.addEventListener("scroll", function () {
        var y = window.scrollY || document.documentElement.scrollTop;
        /* موبایل/تبلت (≤820px): نوار منو اصلاً نمایش داده نمی‌شود */
        if (window.innerWidth <= 820) { lastY = y; return; }
        if (y <= navTrigger + 2) {
          /* بالای صفحه — منو نمایان */
          navShow();
        } else if (y > lastY + 4) {
          /* اسکرول به پایین — فقط منو مخفی می‌شود (بدون تغییر ارتفاع سند) */
          navHide();
        } else if (y < lastY - 4) {
          /* اسکرول به بالا — منوی شناور نمایش داده می‌شود */
          navShow();
        }
        lastY = y;
      }, { passive: true });
    }

    function onScroll() {
      var st = window.scrollY || document.documentElement.scrollTop;
      var h = document.documentElement.scrollHeight - window.innerHeight;
      if (bar) bar.style.width = (h > 0 ? Math.min(100, (st / h) * 100) : 0) + "%";
      if (toTop) toTop.classList.toggle("show", st > 600);
      if (stickyBuy && buybox) {
        var r = buybox.getBoundingClientRect();
        stickyBuy.classList.toggle("show", r.bottom < 80);
      }
    }
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
    if (toTop) toTop.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

    var links = document.querySelectorAll('.toc a[href^="#"]');
    if (links.length) {
      var map = {};
      links.forEach(function (l) {
        var t = document.querySelector(l.getAttribute("href"));
        if (t) map[t.id] = l;
      });
      var obs = new IntersectionObserver(function (ents) {
        ents.forEach(function (en) {
          if (en.isIntersecting && map[en.target.id]) {
            links.forEach(function (l) { l.classList.remove("on"); });
            map[en.target.id].classList.add("on");
          }
        });
      }, { rootMargin: "-20% 0px -60% 0px" });
      Object.keys(map).forEach(function (id) { obs.observe(document.getElementById(id)); });
    }
  }

  /* ---------------- Counters ---------------- */
  function initCounters(scope) {
    var els = (scope || document).querySelectorAll("[data-count]");
    if (!els.length) return;
    var obs = new IntersectionObserver(function (ents) {
      ents.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target;
        obs.unobserve(el);
        var to = parseInt(el.getAttribute("data-count"), 10);
        var suf = el.getAttribute("data-suffix") || "";
        var t0 = null;
        function tick(ts) {
          if (!t0) t0 = ts;
          var p = Math.min(1, (ts - t0) / 1200);
          var v = Math.round(to * (1 - Math.pow(1 - p, 3)));
          el.textContent = faNum(v) + suf;
          if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
      });
    }, { threshold: 0.4 });
    els.forEach(function (el) { obs.observe(el); });
  }

  /* ---------------- Reveal ---------------- */
  function initReveal(scope) {
    var els = (scope || document).querySelectorAll(".reveal");
    if (!els.length) return;
    var obs = new IntersectionObserver(function (ents) {
      ents.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("in"); obs.unobserve(en.target); }
      });
    }, { threshold: 0.08 });
    els.forEach(function (el) { obs.observe(el); });
  }

  /* ---------------- Fake forms ---------------- */
  function initForms(scope) {
    (scope || document).querySelectorAll("[data-fakeform]").forEach(function (f) {
      f.addEventListener("submit", function (e) {
        e.preventDefault();
        var btn = f.querySelector("button[type='submit']");
        if (!btn) return;
        btn.innerHTML = '<svg class="ic ic16"><use href="#i-check"/></svg> ثبت شد';
        btn.disabled = true;
      });
    });
    (scope || document).querySelectorAll(".otp-row input").forEach(function (inp, i, arr) {
      inp.addEventListener("input", function () {
        if (inp.value && arr[i + 1]) arr[i + 1].focus();
      });
      inp.addEventListener("keydown", function (e) {
        if (e.key === "Backspace" && !inp.value && arr[i - 1]) arr[i - 1].focus();
      });
    });
  }

  /* ---------------- More/less (SEO block + بخش‌های تک‌صفحهٔ محصول) ----------------
     فاز ۲۳۲ — سازوکار عمومی «نمایش بیشتر/کمتر»:
     • بلوک‌های دارای پایهٔ .vit-clamp کلمپ بلوکی می‌گیرند (معرفی/مشخصات/
       دیدگاه‌ها/پرسش‌ها در تک‌صفحهٔ محصول)
     • بلوک‌های قدیمی (.seo-block.clamped با کلمپ p) سر جای خود می‌مانند
     • اگر محتوای بلوک کوتاه‌تر از ارتفاع کلمپ باشد، دکمه مخفی می‌شود */
  function initMoreLess(scope) {
    (scope || document).querySelectorAll("[data-moreless]").forEach(function (btn) {
      var block = document.querySelector(btn.getAttribute("data-moreless"));
      if (!block) { btn.hidden = true; return; }
      /* اگر محتوا کوتاه‌تر از ارتفاع کلمپ است، دکمه اصلاً نمایش داده نمی‌شود */
      requestAnimationFrame(function () {
        var mh = parseInt(getComputedStyle(block).maxHeight, 10);
        if (isFinite(mh) && block.scrollHeight <= mh + 24) { btn.hidden = true; }
      });
      btn.addEventListener("click", function () {
        var clamped = block.classList.toggle("vit-clamped");
        btn.textContent = clamped ? "نمایش بیشتر" : "نمایش کمتر";
      });
    });
  }

  /* ---------------- Poll ---------------- */
  function initPolls(scope) {
    (scope || document).querySelectorAll(".pollrow").forEach(function (b) {
      b.addEventListener("click", function () {
        var wrap = b.closest("[data-poll]");
        if (!wrap || wrap.dataset.done) return;
        wrap.dataset.done = "1";
        wrap.querySelectorAll(".pollrow").forEach(function (r) {
          var fill = r.querySelector(".fill");
          if (fill) fill.style.width = (fill.getAttribute("data-w") || 0) + "%";
        });
      });
    });
  }

  /* =====================================================================
     PROFILE — sidebar tabs + switches + mobile quick chips
     ===================================================================== */
  function initProfile(scope) {
    var root = document.querySelector("[data-profile]");
    if (root) {
      var btns = Array.prototype.slice.call(root.querySelectorAll("[data-pf-tab]"));
      var panels = Array.prototype.slice.call(root.querySelectorAll("[data-pf-panel]"));
      function show(id) {
        btns.forEach(function (b) {
          b.classList.toggle("on", b.getAttribute("data-pf-tab") === id);
        });
        panels.forEach(function (p) {
          p.classList.toggle("on", p.getAttribute("data-pf-panel") === id);
        });
        window.scrollTo({ top: 0, behavior: "smooth" });
      }
      btns.forEach(function (b) {
        b.addEventListener("click", function (e) {
          e.preventDefault();
          show(b.getAttribute("data-pf-tab"));
        });
      });
    }
    /* toggles */
    (scope || document).querySelectorAll(".switch").forEach(function (sw) {
      sw.addEventListener("click", function () { sw.classList.toggle("on"); });
    });
  }

  /* =====================================================================
     MOBILE APP SHELL — bottom nav + in-header search + side menu drawer +
     floating filter FAB + filter bottom sheet. Skip on checkout/auth/product.
     ===================================================================== */
  function initMobileUI() {
    if (
      document.querySelector("[data-checkout]") ||
      document.querySelector("[data-nomnav]") ||
      document.querySelector(".sticky-buy")
    ) return;
    /* VITRIN theme patch: real nav injected from Blade (window.VITRIN_NAV.items) */
    var items = (window.VITRIN_NAV && Array.isArray(window.VITRIN_NAV.items) && window.VITRIN_NAV.items.length) ? window.VITRIN_NAV.items : [
      { id: "home", href: "index.html", icon: "home", label: "خانه" },
      { id: "category", href: "category.html", icon: "grid", label: "دسته‌بندی" },
      { id: "cart", href: "cart.html", icon: "cart", label: "سبد خرید", fab: true, badge: "" },
      { id: "blog", href: "blog.html", icon: "news", label: "مجله" },
      { id: "profile", href: "profile.html", icon: "user", label: "پروفایل" }
    ];
    var active = (window.VITRIN_NAV && window.VITRIN_NAV.active) || "";
    var nav = document.createElement("nav");
    nav.className = "m-nav";
    nav.setAttribute("aria-label", "ناوبری موبایل");
    nav.innerHTML = items.map(function (it) {
      var on = (it.id && it.id === active) ? " on" : "";
      if (it.fab) {
        return '<a class="m-fablink' + on + '" href="' + it.href + '" aria-label="' + it.label + '">' +
          '<span class="m-fab"><svg class="ic"><use href="#i-' + it.icon + '"/></svg></span>' +
          (it.badge ? '<i class="cnt">' + it.badge + "</i>" : "") + it.label + "</a>";
      }
      return '<a class="' + it.icon + on + '" href="' + it.href + '">' +
        '<svg class="ic"><use href="#i-' + it.icon + '"/></svg><span>' + it.label + "</span></a>";
    }).join("");
    document.body.appendChild(nav);

    /* app-style header: the search pill moves INSIDE the header row,
       next to the mark-only logo (mockup-2) */
    var wrap = document.querySelector("header .hmain .wrap-w");
    if (wrap && !document.querySelector(".m-search")) {
      var bar = document.createElement("div");
      bar.className = "m-search";
      bar.innerHTML =
        '<form class="box" data-fakeform onsubmit="return false;">' +
          '<svg class="ic ic18 sub"><use href="#i-search"/></svg>' +
          '<input type="text" placeholder="جستجوی محصولات...">' +
        "</form>";
      var logo = wrap.querySelector(".brandlogo");
      if (logo) logo.insertAdjacentElement("afterend", bar); else wrap.appendChild(bar);
    }

    /* category page: floating filter FAB + filter bottom sheet (presence-based) */
    if (document.querySelector(".cat-layout")) {
      buildFilterSheet();
    }
  }

  /* =====================================================================
     فاز ۲۲۹ — منوی کناری مدرن موبایل (mdrawer)
     هدر یک دکمهٔ همبرگر دارد (hburger)؛ کلیک روی آن کشویی از سمت راست با
     کارت حساب، میان‌برها، دسته‌بندی‌های آکاردئونی و لینک‌های بیشتر باز می‌شود.
     بستن: بک‌دراپ، دکمهٔ ضربدر، Esc.
     ===================================================================== */
  function initMobileMenu() {
    var drawer = document.querySelector(".mdrawer-ov");
    var burger = document.querySelector(".hburger");
    if (!drawer || !burger) return;

    function open() {
      drawer.classList.add("on");
      drawer.setAttribute("aria-hidden", "false");
      burger.setAttribute("aria-expanded", "true");
      document.body.style.overflow = "hidden";
      var x = drawer.querySelector(".md-x");
      if (x) x.focus();
    }
    function close() {
      drawer.classList.remove("on");
      drawer.setAttribute("aria-hidden", "true");
      burger.setAttribute("aria-expanded", "false");
      document.body.style.overflow = "";
    }

    burger.addEventListener("click", open);
    drawer.addEventListener("click", function (e) { if (e.target === drawer) close(); });
    var xb = drawer.querySelector(".md-x");
    if (xb) xb.addEventListener("click", close);
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") close(); });
    /* کلیک روی هر لینک داخل منو → بستن کشویی تا صفحهٔ مقصد دیده شود */
    drawer.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () { close(); });
    });
  }

  /* =====================================================================
     فاز ۲۲۹ — آکاردئون فیلترها (دسکتاپ + شیت موبایل)
     هر .fgroup که عنوان (.ftitle) و گزینه دارد به آکاردئون تبدیل می‌شود:
     • فقط عنوان دیده می‌شود؛ کلیک → باز شدن بدنه با ارتفاع محدود و اسکرول داخلی
     • گروهی که فیلتر تیک‌خورده دارد، پیش‌فرض باز می‌شود
     • تعداد گزینه‌های انتخاب‌شده روی سرگروه نمایش داده می‌شود
     «جستجو در این دسته» و «محدوده قیمت» استاتیک می‌مانند.
     ===================================================================== */
  function initFilterAccordions() {
    document.querySelectorAll(".filters .fgroup").forEach(function (grp) {
      if (grp.getAttribute("data-facc") === "1" || grp.getAttribute("data-facc") === "0") return;
      var title = grp.querySelector(":scope > .ftitle");
      var items = grp.querySelectorAll(":scope > .fitem, :scope > .price-range, :scope > .row");
      var isSearch = grp.querySelector(":scope > input.inp");
      if (!title || !items.length || isSearch) return;
      grp.setAttribute("data-facc", "1");

      /* بدنه: همهٔ فرزندان بعد از عنوان */
      var body = document.createElement("div");
      body.className = "fbody";
      Array.prototype.slice.call(grp.children).forEach(function (ch) {
        if (ch === title) return;
        body.appendChild(ch);
      });
      grp.appendChild(body);

      /* دکمهٔ سرگروه */
      var head = document.createElement("button");
      head.type = "button";
      head.className = "fhead";
      head.setAttribute("aria-expanded", "false");
      var tClone = title.cloneNode(true);
      tClone.classList.add("ftitle");
      tClone.style.marginBottom = "0";
      head.appendChild(tClone);
      var hmeta = document.createElement("span");
      hmeta.className = "fh-meta";
      head.appendChild(hmeta);
      title.replaceWith(head);

      function countChecked() {
        return body.querySelectorAll("input[type=checkbox]:checked").length;
      }
      function paintMeta() {
        var n = countChecked();
        hmeta.innerHTML = n > 0 ? '<b class="fh-cnt">' + fa(n) + "</b>" + ico("chevd", "ic14") : ico("chevd", "ic14");
      }
      function setOpen(openState) {
        grp.classList.toggle("open", openState);
        head.setAttribute("aria-expanded", openState ? "true" : "false");
      }
      head.addEventListener("click", function () { setOpen(!grp.classList.contains("open")); });

      /* گروه دارای فیلتر فعال → پیش‌فرض باز */
      setOpen(countChecked() > 0);
      paintMeta();

      /* به‌روزرسانی شمارنده روی هر تغییر داخل گروه */
      body.addEventListener("change", paintMeta);
    });
  }

  /* filter bottom sheet — clones the desktop .filters content */
  function buildFilterSheet() {
    var filters = document.querySelector(".cat-layout .filters");
    if (!filters || document.querySelector(".fsheet")) return;
    var ov = document.createElement("div");
    ov.className = "fsheet-ov";
    ov.innerHTML =
      '<div class="fsheet" role="dialog" aria-modal="true" aria-label="فیلترها">' +
        '<div class="fsh-head"><b>' + ico("sliders", "ic16") + " فیلترها</b>" +
          '<button type="button" class="fsh-x" aria-label="بستن">' + ico("x", "ic16") + "</button></div>" +
        '<div class="fsh-body"></div>' +
        '<div class="fsh-foot">' +
          '<button type="button" class="btn btn-ghost fsh-clear">حذف فیلترها</button>' +
          '<button type="button" class="btn btn-red fsh-apply">اعمال فیلترها</button>' +
        "</div>" +
      "</div>";
    document.body.appendChild(ov);
    var sheet = ov.querySelector(".fsheet");
    var body = ov.querySelector(".fsh-body");
    body.appendChild(filters.cloneNode(true));
    function open() { ov.classList.add("on"); sheet.classList.add("on"); document.body.style.overflow = "hidden"; }
    function close() { ov.classList.remove("on"); sheet.classList.remove("on"); document.body.style.overflow = ""; }
    ov.addEventListener("click", function (e) { if (e.target === ov) close(); });
    ov.querySelector(".fsh-x").addEventListener("click", close);
    /* فاز ۲۳۰ — دکمهٔ اعمال فیلترها واقعاً فرم فیلتر شیت را submit می‌کند
       (listener سراسری submit فرم را می‌گیرد و ایجکس ریلود می‌کند)؛
       دکمهٔ submit داخلی فرم کلون‌شده در CSS مخفی می‌شود تا تکراری نباشد */
    ov.querySelector(".fsh-apply").addEventListener("click", function () {
      var form = body.querySelector(".products-filter-form");
      if (form) {
        form.dispatchEvent(new Event("submit", { bubbles: true, cancelable: true }));
      } else {
        close();
        vitrinToast("فیلترها اعمال شد", null);
      }
    });
    ov.querySelector(".fsh-clear").addEventListener("click", function () {
      body.querySelectorAll("input[type=checkbox]").forEach(function (c) { c.checked = false; });
    });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") close(); });

    /* فاز ۲۲۹ — دکمهٔ شناور فیلتر (پایین صفحه، سمت راست) به‌جای دکمهٔ
       داخل نوار مرتب‌سازی؛ فقط وقتی صفحه فیلتر دارد نمایش داده می‌شود
       و با کلیک، شیت فیلترها باز می‌شود. */
    var fab = document.createElement("button");
    fab.type = "button";
    fab.className = "m-filter-fab";
    fab.setAttribute("aria-label", "نمایش فیلترها");
    fab.innerHTML = ico("sliders", "ic20") + "<span>فیلتر</span>";
    fab.addEventListener("click", open);
    document.body.appendChild(fab);
  }

  /* =====================================================================
     TOAST — app-style confirmation above the tab bar
     ===================================================================== */
  var toastTimer = null;
  function vitrinToast(msg, action, type) {
    var host = document.querySelector(".vtoast");
    if (!host) {
      host = document.createElement("div");
      host.className = "vtoast";
      host.setAttribute("role", "status");
      document.body.appendChild(host);
    }
    /* فاز ۲۳۴ — نوع توست: error (قرمز) / warn (طلایی) / پیش‌فرض موفقیت (سبز)
       پیام خطا همچنین با role=alert برای صفحه‌خوان‌ها اعلام می‌شود */
    var vitErr = type === "error" || type === "warn";
    host.classList.toggle("vtoast-err", vitErr);
    host.classList.toggle("vtoast-warn", type === "warn");
    host.setAttribute("role", vitErr ? "alert" : "status");
    host.innerHTML = '<span class="vt-ic">' + ico(vitErr ? "alert" : "checkc", "ic18") + "</span><span>" + msg + "</span>" +
      (action ? '<a class="vt-act" href="' + action.href + '">' + action.label + ' ' + ico("chevl", "ic12") + '</a>' : "");
    requestAnimationFrame(function () { host.classList.add("on"); });
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { host.classList.remove("on"); }, 3400);
  }

  function bumpCartBadges() {
    document.querySelectorAll(".m-nav .m-fablink .cnt, .hcart .cnt").forEach(function (b) {
      var n = parseInt(b.textContent.replace(/[۰-۹]/g, function (d) { return FA.indexOf(d); }), 10) || 0;
      b.textContent = fa(n + 1);
    });
  }

  /* =====================================================================
     CART UX + CARD DECOR — .padd adds with a toast (mockup-2),
     cards get color dots + a «موجود» stock pill like the app
     ===================================================================== */
  function initCartUX() {
    document.querySelectorAll(".pcard .padd").forEach(function (btn) {
      if (btn.dataset.cartWired) return;
      btn.dataset.cartWired = "1";
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        var card = btn.closest(".pcard");
        if (card) {
          card.classList.add("added");
          var name = card.querySelector(".pname");
          var label = name ? name.textContent.trim() : "کالا";
          if (label.length > 30) label = label.slice(0, 30) + "…";
          vitrinToast(label + " به سبد خرید اضافه شد", { href: "cart.html", label: "مشاهده سبد" });
        }
        bumpCartBadges();
      });
    });
  }

  var DOT_PALETTE = ["#17141c", "#e62e4d", "#f2b420", "#d8d4e0", "#0e9f6e"];
  function decorateCards(scope) {
    (scope || document).querySelectorAll(".pcard").forEach(function (card) {
      if (card.querySelector(".colorrow.mini")) return;
      var rate = card.querySelector(".prate");
      if (!rate) return;
      var seed = Array.prototype.indexOf.call(card.parentNode.children, card);
      var n = 3 + (seed % 3); /* 3..5 dots, deterministic per slot */
      var row = document.createElement("span");
      row.className = "colorrow mini";
      row.innerHTML = DOT_PALETTE.slice(0, n).map(function (c) {
        return '<span class="c" style="background:' + c + '"></span>';
      }).join("");
      rate.insertAdjacentElement("beforebegin", row);
      if (!card.querySelector(".pstock") && !card.querySelector(".pinst")) {
        var s = document.createElement("span");
        s.className = "pstock";
        s.innerHTML = ico("check", "ic12") + "موجود";
        row.insertAdjacentElement("afterend", s);
      }
    });
  }

  /* =====================================================================
     SEARCH OVERLAY — opens from the store-wide search bar (desktop panel
     under the header, phone: full-screen bottom sheet).
     Contains: live input, recent searches (localStorage), popular
     searches, auto-playing banner slider.
     ===================================================================== */
  var SRCH_KEY = "vitSearchRecent";
  function srchGetRecent() {
    try { var v = JSON.parse(localStorage.getItem(SRCH_KEY) || "[]"); return Array.isArray(v) ? v : []; } catch (e) { return []; }
  }
  function srchSaveRecent(q) {
    q = String(q || "").trim();
    if (!q) return;
    var list = srchGetRecent().filter(function (x) { return x !== q; });
    list.unshift(q);
    if (list.length > 6) list.length = 6;
    try { localStorage.setItem(SRCH_KEY, JSON.stringify(list)); } catch (e) { /* noop */ }
  }

  function initSearchOverlay() {
    if (document.querySelector(".srch-ov")) return;
    var SLIDES = [
      { cls: "g-red", tag: "شگفت‌انگیز اوپا", title: "تا ۴۵٪ تخفیف گوشی‌های پرچمدار", sub: "آیفون ۱۸ پرو ماکس و گلکسی S اورجینال — فقط تا امشب", img: "themes/VitrinTheme/img/products/products-6b0b1870e63a1.jpg", cta: "خرید کنید" },
      { cls: "g-violet", tag: "هفته دیجیتال", title: "لپ‌تاپ و صوتی با قیمت باورنکردنی", sub: "ارسال فوری در تهران؛ اقساط بدون ضامن اوپا", img: "themes/VitrinTheme/img/products/products-6b04b15dcdb1d.jpg", cta: "مشاهده" },
      { cls: "g-gold", tag: "جدیدترین‌ها", title: "گوشی‌های میان‌رده پرفروش", sub: "گلکسی A07، ردمی A5 و بیشتر با ضمانت اصالت", img: "themes/VitrinTheme/img/products/products-6b0724a0b232f.jpg", cta: "دیدن" }
    ];

    var ov = document.createElement("div");
    ov.className = "srch-ov";
    ov.setAttribute("role", "dialog");
    ov.setAttribute("aria-modal", "true");
    ov.setAttribute("aria-label", "جستجو در اوپاشاپ");
    ov.innerHTML =
      '<div class="srch-panel">' +
        '<div class="srch-head">' +
          '<button type="button" class="srch-back" aria-label="بستن">' + ico("chevr", "ic18") + "</button>" +
          '<svg class="ic ic20 sub"><use href="#i-search"/></svg>' +
          '<input type="text" class="srch-inp" placeholder="جستجو در اوپاشاپ؛ مثلاً «گوشی سامسونگ»..." autocomplete="off">' +
          '<button type="button" class="srch-x" aria-label="بستن">' + ico("x", "ic18") + "</button>" +
        "</div>" +
        '<div class="srch-body">' +
          '<div class="srch-cols">' +
            '<section class="srch-sec">' +
              '<header><span class="sst">' + ico("history", "ic15") + " جستجوهای اخیر</span>" +
                '<button type="button" class="srch-clear" data-srch-clear>حذف همه</button></header>' +
              '<div class="srch-recent" data-srch-recent></div>' +
            "</section>" +
            '<section class="srch-sec" data-srch-popsec>' +
              '<header><span class="sst">' + ico("flame", "ic15") + " جستجوهای پرطرفدار</span></header>" +
              '<div class="srch-pop" data-srch-pop></div>' +
            "</section>" +
          "</div>" +
          '<section class="srch-sec">' +
            '<header><span class="sst">' + ico("sparkles", "ic15") + " پیشنهاد ویژه اوپا</span></header>" +
            '<div class="srch-banners"><div class="srch-track" data-srch-track>' + SLIDES.map(function (s, i) {
              return '<div class="sbn ' + s.cls + (i === 0 ? " on" : "") + '">' +
                '<div class="sbn-t"><span class="sbn-tag">' + s.tag + "</span><b>" + s.title + "</b><p>" + s.sub + "</p>" +
                '<span class="sbn-cta">' + s.cta + " " + ico("chevl", "ic12") + "</span></div>" +
                '<img src="' + s.img + '" alt="' + s.tag + '">' +
                "</div>";
            }).join("") + "</div>" +
            '<div class="srch-dots" data-srch-dots>' + SLIDES.map(function (_, i) {
              return '<button type="button" aria-label="اسلاید ' + fa(i + 1) + (i === 0 ? '" class="on' : "") + '"></button>';
            }).join("") + "</div>" +
          "</section>" +
        "</div>" +
      "</div>";
    document.body.appendChild(ov);

    var panel = ov.querySelector(".srch-panel");
    var inp = ov.querySelector(".srch-inp");
    var recentBox = ov.querySelector("[data-srch-recent]");
    var track = ov.querySelector("[data-srch-track]");
    var dots = ov.querySelectorAll("[data-srch-dots] button");
    var idx = 0, timer = null;

    function renderRecent() {
      var list = srchGetRecent();
      if (!list.length) {
        recentBox.innerHTML = '<div class="srch-empty">هنوز جستجویی ثبت نشده است</div>';
        ov.querySelector(".srch-clear").style.display = "none";
        return;
      }
      ov.querySelector(".srch-clear").style.display = "";
      recentBox.innerHTML = list.map(function (q) {
        return '<button type="button" class="srecent" data-q="' + esc(q) + '">' + ico("clock", "ic15") +
          "<span>" + esc(q) + '</span><span class="srx" data-rm="' + esc(q) + '" aria-label="حذف">' + ico("x", "ic13") + "</span></button>";
      }).join("");
    }

    /* فاز ۲۳۵ — جستجوهای پرطرفدار «فقط داینامیک» از endpoint suggest
       (جدول searches — پرجستجوترین عبارت‌های واقعی کاربران).
       مورد استاتیک حذف شد؛ اگر پاسخ خالی بود سکشن کلاً مخفی می‌شود. */
    var popSec = ov.querySelector("[data-srch-popsec]");
    var popBox = ov.querySelector("[data-srch-pop]");
    function renderPopular(list) {
      list = Array.isArray(list) ? list : [];
      if (!list.length) { popSec.style.display = "none"; popBox.innerHTML = ""; return; }
      popSec.style.display = "";
      popBox.innerHTML = list.slice(0, 8).map(function (t, i) {
        return '<button type="button" class="schip' + (i < 3 ? " hot" : "") + '" data-q="' + esc(t) + '">' +
          '<span class="rk">' + fa(i + 1) + "</span>" + esc(t) + (i < 3 ? ' <svg class="ic ic12 red"><use href="#i-flame"/></svg>' : "") + "</button>";
      }).join("");
    }
    function loadPopular() {
      if (!CFG || !CFG.suggest) { popSec.style.display = "none"; return; }
      popBox.innerHTML = '<div class="srch-empty">در حال دریافت جستجوهای پرطرفدار…</div>';
      fetch(CFG.suggest, { headers: { "Accept": "application/json" } })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (data) {
          renderPopular(data && data.popular);
        })
        .catch(function () { popSec.style.display = "none"; });
    }

    function go(i) {
      idx = (i + SLIDES.length) % SLIDES.length;
      track.style.transform = "translateX(calc(var(--sb,0) * 100%))";
      track.style.setProperty("--sb", idx);
      dots.forEach(function (d, k) { d.classList.toggle("on", k === idx); });
      track.querySelectorAll(".sbn").forEach(function (s, k) { s.classList.toggle("on", k === idx); });
    }
    function play() { stop(); timer = setInterval(function () { go(idx + 1); }, 4200); }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    dots.forEach(function (d, k) { d.addEventListener("click", function () { go(k); play(); }); });
    ov.querySelector(".srch-banners").addEventListener("mouseenter", stop);
    ov.querySelector(".srch-banners").addEventListener("mouseleave", play);

    function open() {
      renderRecent();
      hideResults();
      lastQ = "";
      if (CFG) { inp.value = ""; }
      ov.classList.add("on");
      document.documentElement.style.overflow = "hidden";
      setTimeout(function () { inp.focus(); }, 180);
      loadPopular();
      play();
    }
    function close() {
      ov.classList.remove("on");
      document.documentElement.style.removeProperty("overflow");
      stop();
    }

    /* VITRIN theme patch: real search via window.VITRIN_SEARCH = { url, suggest } */
    var CFG = window.VITRIN_SEARCH || null;
    var resultsSec = null, suggestTimer = null, lastQ = "";

    function ensureResults() {
      if (resultsSec || !CFG) return;
      resultsSec = document.createElement("section");
      resultsSec.className = "srch-sec";
      resultsSec.setAttribute("data-srch-results", "");
      resultsSec.style.display = "none";
      resultsSec.innerHTML =
        '<header><span class="sst">' + ico("search", "ic15") + " نتایج</span></header>" +
        '<div class="srch-pop" data-srch-resbody style="display:flex;flex-direction:column;gap:6px;align-items:stretch"></div>';
      var cols = ov.querySelector(".srch-cols");
      cols.parentNode.insertBefore(resultsSec, cols);
    }

    function esc(s) { return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    }); }

    function renderResults(data) {
      ensureResults();
      var body = resultsSec.querySelector("[data-srch-resbody]");
      var html = "";
      (data.products || []).forEach(function (p) {
        html += '<a class="schip" style="justify-content:flex-start" href="' + esc(p.url) + '">' +
          (p.image ? '<img src="' + esc(p.image) + '" alt="" style="width:34px;height:34px;object-fit:contain;border-radius:8px">' : "") +
          '<span style="flex:1;text-align:right">' + esc(p.title) + (p.context ? ' <i style="color:var(--sub);font-style:normal;font-size:11px">در ' + esc(p.context) + "</i>" : "") + "</span>" +
          ico("chevl", "ic13") + "</a>";
      });
      (data.categories || []).forEach(function (c) {
        html += '<a class="schip" style="justify-content:flex-start" href="' + esc(c.url) + '">' +
          '<svg class="ic ic14 red"><use href="#i-grid"/></svg>' + esc(c.title) + ico("chevl", "ic13") + "</a>";
      });
      (data.brands || []).forEach(function (b) {
        html += '<a class="schip" style="justify-content:flex-start" href="' + esc(b.url) + '">' +
          '<svg class="ic ic14 gold"><use href="#i-tag"/></svg>' + esc(b.title) + ico("chevl", "ic13") + "</a>";
      });
      if (data.all) {
        html += '<a class="schip" style="justify-content:center;font-weight:800" href="' + esc(data.all) + '">مشاهده همه نتایج ' + ico("chevl", "ic13") + "</a>";
      }
      if (!html) {
        html = '<div class="srch-empty">نتیجه‌ای یافت نشد</div>';
      }
      body.innerHTML = html;
      resultsSec.style.display = "";
      /* hide the placeholder columns while results are shown */
      var cols = ov.querySelector(".srch-cols");
      if (cols) cols.style.display = "none";
    }

    function hideResults() {
      if (resultsSec) resultsSec.style.display = "none";
      var cols = ov.querySelector(".srch-cols");
      if (cols) cols.style.display = "";
    }

    function runSuggest(q) {
      if (!CFG || !CFG.suggest) return;
      q = String(q || "").trim();
      if (q === lastQ) return;
      lastQ = q;
      if (suggestTimer) clearTimeout(suggestTimer);
      if (q.length < 2) { hideResults(); return; }
      suggestTimer = setTimeout(function () {
        fetch(CFG.suggest + "?q=" + encodeURIComponent(q), { headers: { "Accept": "application/json" } })
          .then(function (r) { return r.ok ? r.json() : null; })
          .then(function (data) { if (data) renderResults(data); })
          .catch(function () { /* noop */ });
      }, 280);
    }

    /* triggers: desktop header search + mobile app search pill */
    document.querySelectorAll(".hsearch .box, .m-search .box").forEach(function (box) {
      if (box.__srch) return;
      box.__srch = true;
      var inner = box.querySelector("input");
      if (inner && !CFG) { inner.setAttribute("readonly", "readonly"); inner.setAttribute("inputmode", "none"); }
      box.addEventListener("click", function (e) { e.preventDefault(); open(); });
    });

    ov.querySelector(".srch-x").addEventListener("click", close);
    ov.querySelector(".srch-back").addEventListener("click", close);
    ov.addEventListener("click", function (e) { if (e.target === ov) close(); });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && ov.classList.contains("on")) close();
    });

    /* input interactions */
    inp.addEventListener("keydown", function (e) {
      if (e.key === "Enter" && inp.value.trim()) {
        srchSaveRecent(inp.value);
        if (CFG && CFG.url) {
          window.location.href = CFG.url + "?q=" + encodeURIComponent(inp.value.trim());
          return;
        }
        renderRecent();
        vitrinToast("«" + inp.value.trim() + "» ذخیره شد — نتایج جستجو به‌زودی فعال می‌شود", null);
        close();
      }
    });
    if (CFG) {
      inp.addEventListener("input", function () { runSuggest(inp.value); });
      inp.addEventListener("focus", function () { if (inp.value.trim().length >= 2) runSuggest(inp.value); });
    }

    ov.addEventListener("click", function (e) {
      var rm = e.target.closest("[data-rm]");
      if (rm) {
        var rest = srchGetRecent().filter(function (x) { return x !== rm.getAttribute("data-rm"); });
        try { localStorage.setItem(SRCH_KEY, JSON.stringify(rest)); } catch (err) { /* noop */ }
        renderRecent();
        return;
      }
      var clearBtn = e.target.closest("[data-srch-clear]");
      if (clearBtn) {
        try { localStorage.removeItem(SRCH_KEY); } catch (err) { /* noop */ }
        renderRecent();
        return;
      }
      var q = e.target.closest("[data-q]");
      if (q) {
        inp.value = q.getAttribute("data-q");
        if (CFG && CFG.url) { srchSaveRecent(q.getAttribute("data-q")); window.location.href = CFG.url + "?q=" + encodeURIComponent(q.getAttribute("data-q")); return; }
        inp.focus();
      }
    });

    go(0);
  }


  /* ---------------- Recently-viewed products (W-22/W-42) ----------------
     در صفحهٔ محصول، شناسهٔ کالا در کوکی vit_recent_products ثبت می‌شود تا
     ویجت‌های «بازدیدهای اخیر» سمت سرور بتوانند همان کالاها را بخوانند. */
  function initRecentProducts() {
    var isProductPage = document.querySelector(".js-product[data-product-id], .pdetail[data-product-id]");
    if (!isProductPage) return;
    var pid = isProductPage.getAttribute("data-product-id")
      || (isProductPage.dataset && isProductPage.dataset.productId);
    if (!pid || parseInt(pid, 10) <= 0) return;
    var m = document.cookie.match(/(?:^|;\s*)vit_recent_products=([^;]*)/);
    var ids = [];
    try { ids = decodeURIComponent(m ? m[1] : "").split(",").filter(Boolean); } catch (e) { ids = []; }
    ids = ids.filter(function (x) { return parseInt(x, 10) !== parseInt(pid, 10); });
    ids.unshift(String(parseInt(pid, 10)));
    ids = ids.slice(0, 12);
    document.cookie = "vit_recent_products=" + encodeURIComponent(ids.join(","))
      + "; path=/; max-age=" + (60 * 60 * 24 * 14) + "; SameSite=Lax";
  }

  /* VITRIN theme patch: expose toast for server-side toasts */
  window.vitrinToast = vitrinToast;

  /* =====================================================================
     فاز ۲۳۵ — دستگیرهٔ re-init پنل مشتری برای SPA (بدون رفرش صفحه)
     profile-spa.js بعد از جایگزینی محتوای main[data-profile] این تابع را
     با root همان main صدا می‌زند تا همهٔ رفتارهای تم روی محتوای تازه
     دوباره بسته شوند. همهٔ توابع scopable هستند (بوقتی به header چیزی
     بسته نمی‌شود) و عناصر قدیمی هم حذف شده‌اند — پس اتصال دوباره امن است.
     ===================================================================== */
  window.vitrinPanelReinit = function (root) {
    var scope = root || document.querySelector("main[data-profile]") || document;
    faIconFallback();
    initCountdowns(scope);
    initTabs(scope);
    initAcc(scope);
    initGallery(scope);
    initQty(scope);
    initFavs(scope);
    initComments(scope);
    initForms(scope);
    initMoreLess(scope);
    initPolls(scope);
    initReviewModals(scope);
    initCounters(scope);
    initReveal(scope);
    initProfile(scope);
    decorateCards(scope);
    initProfileMenuScroll();
    initLucideIcons();
    try { if (window.Livewire && window.Livewire.start) window.Livewire.start(); } catch (e) { /* noop */ }
  };

  /* =====================================================================
     فاز ۲۳۰ — فال‌بک آیکون‌های پکیج‌ها (Font Awesome / Material → اسپرایت تم)
     پکیج‌های افزودنی در منوی پنل مشتری و صفحاتشان <span class="fas fa-…"> می‌گذارند؛
     اگر فونت Font Awesome روی صفحه لود نشده باشد، آیکون خالی می‌ماند.
     این تابع هر آیکون ناشناختهٔ خالی را با آیکون اسپرایت خودِ تم جایگزین می‌کند
     تا آیتم‌های منو/صفحات پکیج همیشه هم‌شکل بقیهٔ تم دیده شوند.
     ===================================================================== */
  var FA_ICON_MAP = {
    "fa-money-check-alt": "card", "fa-money-check": "card", "fa-credit-card": "card",
    "fa-money-bill": "banknote", "fa-money-bill-wave": "banknote", "fa-coins": "coins",
    "fa-user-check": "checkc", "fa-user-gear": "user", "fa-user-cog": "user",
    "fa-user": "user", "fa-users": "users", "fa-user-plus": "userplus",
    "fa-calendar-check": "calendar", "fa-calendar-alt": "calendar", "fa-calendar": "calendar",
    "fa-award": "award", "fa-medal": "medal", "fa-trophy": "crown", "fa-crown": "crown",
    "fa-share-nodes": "share", "fa-share-alt": "share", "fa-share": "share",
    "fa-gift": "gift", "fa-book-open": "book", "fa-book": "book",
    "fa-graduation-cap": "book", "fa-bell": "bell", "fa-heart": "heart",
    "fa-star": "star", "fa-shopping-cart": "cart", "fa-cart-shopping": "cart",
    "fa-basket-shopping": "basket", "fa-check": "check", "fa-check-circle": "checkc",
    "fa-phone": "phone", "fa-headset": "headset", "fa-envelope": "mail",
    "fa-truck": "truck", "fa-shield": "shield", "fa-shield-alt": "shield",
    "fa-wallet": "wallet", "fa-tag": "tag", "fa-tags": "tag",
    "fa-percent": "percent", "fa-percentage": "percent", "fa-flame": "flame",
    "fa-clock": "clock", "fa-clock-rotate-left": "history", "fa-history": "history",
    "fa-eye": "eye", "fa-download": "download", "fa-cloud-download": "download",
    "fa-search": "search", "fa-magnifying-glass": "search", "fa-plus": "plus",
    "fa-trash": "trash", "fa-trash-alt": "trash", "fa-list": "list",
    "fa-cog": "wrench", "fa-gear": "wrench", "fa-tools": "wrench", "fa-wrench": "wrench",
    "fa-external-link": "external", "fa-external-link-alt": "external",
    "fa-print": "printer", "fa-link": "link", "fa-info-circle": "info",
    "fa-circle-info": "info", "fa-question-circle": "help", "fa-circle-question": "help",
    "fa-map-marker-alt": "pin", "fa-location-dot": "pin", "fa-map-marker": "pin",
    "fa-store": "store", "fa-home": "home", "fa-house": "home",
    "fa-gem": "gem", "fa-bolt": "zap", "fa-fire": "flame",
    "fa-thumbtack": "pin", "fa-paperclip": "paperclip", "fa-ticket": "ticket",
    "fa-smile": "smile", "fa-lightbulb": "bulb", "fa-bullseye": "target",
    "fa-compass": "compass", "fa-mobile": "smartphone", "fa-mobile-alt": "smartphone",
    "fa-mobile-screen": "smartphone", "fa-globe": "globe", "fa-laptop": "laptop",
    "fa-chat": "chat", "fa-comment": "chat", "fa-comments": "chat",
    "fa-message": "message", "fa-paper-plane": "send", "fa-telegram": "send",
    "fa-instagram": "instagram", "fa-chart-line": "trend", "fa-arrow-up": "arrowup",
    "fa-arrow-left": "arrowl", "fa-arrow-right": "arrowr", "fa-rotate": "rotate",
    "fa-sync": "refresh", "fa-refresh": "refresh", "fa-stethoscope": "stethoscope",
    "fa-leaf": "leaf", "fa-sparkles": "sparkles", "fa-wand-magic-sparkles": "sparkles",
    "fa-box": "package", "fa-box-open": "package", "fa-cube": "package",
    "fa-layer-group": "layers", "fa-th": "grid", "fa-table": "grid",
    "fa-bars": "menu", "fa-xmark": "x", "fa-times": "x", "fa-close": "x",
    "fa-chevron-down": "chevd", "fa-chevron-left": "chevl", "fa-chevron-right": "chevr",
    "fa-angle-down": "chevd", "fa-angle-left": "chevl", "fa-angle-right": "chevr"
  };

  function faIconFallback() {
    /* فقط وقتی Font Awesome روی صفحه لود نشده باشد مداخله می‌کنیم */
    var faLoaded = false;
    try {
      faLoaded = Array.prototype.some.call(document.styleSheets, function (s) {
        return (s.href || "").indexOf("fontawesome") > -1 || (s.href || "").indexOf("font-awesome") > -1;
      });
    } catch (e) { /* CORS روی styleSheets بی‌اثر است */ }
    if (faLoaded) return;

    document.querySelectorAll(
      '.profile-menu-url > span, .profile-menu-url > i, .pf-main span[class*="fa-"], .pf-main i[class*="fa-"], .hnav i[class*="fa-"], .md-links i[class*="fa-"], .vit-sub i[class*="fa-"]'
    ).forEach(function (el) {
      var faCls = "";
      (el.className.match(/fa-[a-z0-9-]+/g) || []).forEach(function (c) {
        if (FA_ICON_MAP[c]) faCls = c;
      });
      /* اگر درون span چیزی هست (متن/فونت‌آیکون واقعی) دست نمی‌زنیم */
      if (!faCls || el.textContent.trim() !== "" || el.querySelector("svg")) return;
      el.classList.add("vit-fa-fallback");
      el.innerHTML = ico(FA_ICON_MAP[faCls], "ic16");
    });
  }


  /* =====================================================================
     فاز ۲۳۰ — نوار شناور تک‌محصول در موبایل (pdp-appbar)
     دکمهٔ برگشت: history.back + فال‌بک به صفحهٔ دسته/فهرست محصولات
     دکمهٔ اشتراک‌گذاری: Web Share API با فال‌بک کپی لینک
     ===================================================================== */
  function initPdpAppbar() {
    var bar = document.querySelector(".pdp-appbar");
    if (!bar) return;
    var back = bar.querySelector(".pdp-back");
    if (back) {
      back.addEventListener("click", function () {
        if (history.length > 1) {
          history.back();
        } else {
          /* فال‌بک: اولین لینک مسیر راهنما (دستهٔ محصول)؛ وگرنه خانه */
          var crumbLink = document.querySelector(".crumb a");
          window.location.href = crumbLink ? crumbLink.getAttribute("href") : "/";
        }
      });
    }
    var share = bar.querySelector(".pdp-share");
    if (share) {
      share.addEventListener("click", function () {
        var url = window.location.href;
        var title = bar.querySelector("b") ? bar.querySelector("b").textContent : document.title;
        if (navigator.share) {
          navigator.share({ title: title, url: url }).catch(function () {});
        } else if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(url).then(function () {
            vitrinToast("لینک محصول کپی شد", null);
          }).catch(function () {});
        }
      });
    }
  }

  /* =====================================================================
     فاز ۲۳۳ — اسکرول منوی پنل مشتری روی آیتم فعال
     «هر منویی که فعال شده، باید اسکرول بشه رو منو، حتی برای منوهایی که
     با پکیج اضافه شده» — آیتم‌های فعال با کلاس‌های .on / .active-profile /
     .active پیدا می‌شوند و کانتینر اسکرول‌شدنیِ پدرشان (یا خود صفحه در
     موبایلِ هاب) نرم به سمت آن آیتم اسکرول می‌شود.
     ===================================================================== */
  function initProfileMenuScroll() {
    var menus = document.querySelectorAll(".pf-menu");
    if (!menus.length) return;

    var smooth = "smooth";
    try {
      if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) smooth = "auto";
    } catch (e) { /* مرورگر قدیمی */ }

    function run() {
      menus.forEach(function (menu) {
        /* آیتم فعال: اولویت با کلاس‌های پکیج‌ها، سپس کلاس بومی تم */
        var active = menu.querySelector("a.active-profile, a.active, a.on");
        if (!active) return;

        /* اگر منو در این صفحه اصلاً نمایش داده نمی‌شود (display:none) دست نمی‌زنیم */
        if (!active.getClientRects().length) return;

        var rect = active.getBoundingClientRect();

        /* نزدیک‌ترین پدرِ اسکرول‌شدنی (مثل .pf-side با overflow) */
        var scroller = null;
        var el = active.parentElement;
        while (el && el !== document.body) {
          var st = window.getComputedStyle(el);
          if ((st.overflowY === "auto" || st.overflowY === "scroll") && el.scrollHeight > el.clientHeight + 2) {
            scroller = el;
            break;
          }
          el = el.parentElement;
        }

        if (scroller) {
          var sr = scroller.getBoundingClientRect();
          var target = scroller.scrollTop + (rect.top + rect.height / 2) - (sr.top + sr.height / 2);
          scroller.scrollTo({ top: Math.max(0, target), behavior: smooth });
        } else {
          /* صفحهٔ هاب موبایل: خود صفحه اسکرول می‌شود */
          var vh = window.innerHeight || document.documentElement.clientHeight;
          if (rect.top < 120 || rect.bottom > vh - 40) {
            window.scrollTo({
              top: Math.max(0, (window.scrollY || 0) + rect.top - vh / 2 + rect.height / 2),
              behavior: smooth
            });
          }
        }
      });
    }

    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", run);
    } else {
      run();
    }
    /* بعد از جا‌افتادن فونت‌ها و تصویرها اندازه‌ها عوض می‌شوند — دوباره نرم‌سازی می‌کنیم */
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(run);
    window.addEventListener("load", run);
    setTimeout(run, 350);
  }

  /* =====================================================================
     فاز ۲۳۳ — پشتیبانی Lucide: لود لِزی lucide.min.js خودمیزبانی
     آیکون‌های <i data-lucide="…"> (منوهای داینامیک هدر و آیکون‌های دلخواه
     مدیر) فقط وقتی فایل جاوااسکریپت دانلود می‌شود که صفحه واقعاً داشته باشد.
     window.vitrinLucideRefresh برای پکیج‌ها/ری‌رندرها در دسترس است.
     ===================================================================== */
  var vitLucideApplied = false;
  function vitLucideApply() {
    if (!window.lucide) return;
    if (!document.querySelector("i[data-lucide]")) return;
    try {
      window.lucide.createIcons();
      vitLucideApplied = true;
    } catch (e) { /* نسخهٔ قدیمی lucide */ }
  }
  function initLucideIcons() {
    if (!document.querySelector("i[data-lucide]")) return;

    if (window.lucide) { vitLucideApply(); return; }

    var src = (window.VITRIN_ICONS && window.VITRIN_ICONS.lucide) || "";
    if (!src) return;
    if (document.getElementById("vit-lucide-src")) return;

    var s = document.createElement("script");
    s.id = "vit-lucide-src";
    s.src = src;
    s.defer = true;
    s.onload = vitLucideApply;
    document.head.appendChild(s);

    /* رندرهای دیرتر (Livewire/پکیج‌ها) هم پوشش داده شوند */
    if (window.MutationObserver) {
      var pending = null;
      var mo = new MutationObserver(function () {
        if (pending) return;
        pending = setTimeout(function () {
          pending = null;
          vitLucideApply();
        }, 160);
      });
      try { mo.observe(document.body, { childList: true, subtree: true }); } catch (e) { /* ignore */ }
    }
  }
  window.vitrinLucideRefresh = vitLucideApply;

  /* ---------------- Boot ---------------- */
  /* فاز ۲۳۹ — boot فقط یک‌بار به‌ازای هر «بدنه» اجرا می‌شود:
     • لود کامل: چه theme.js خودش boot را روی DOMContentLoaded صدا بزند و چه
       vit-spa.js روی livewire:navigated (لود کامل هم این رخداد را می‌دهد)،
       اجرای دوم بی‌اثر است.
     • SPA: هر ناوبری بدنهٔ تازه می‌آورد ⇒ WeakSet خالی ⇒ boot از نو اجرا و
       همهٔ initها به DOM تازه بسته می‌شوند (window.vitrinReinit). */
  var bootedBodies = typeof WeakSet === "function" ? new WeakSet() : null;

  function boot() {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", boot);
      return;
    }
    if (bootedBodies) {
      if (bootedBodies.has(document.body)) return;
      bootedBodies.add(document.body);
    }
    injectSprite();
    faIconFallback();
    initTheme();
    initMegaMenu();
    linkifyCards();
    initRails();
    initHeroes();
    initCountdowns();
    initTabs();
    initAcc();
    initGallery();
    initQty();
    initFavs();
    initComments();
    initScrollFX();
    initCounters();
    initReveal();
    initForms();
    initMoreLess();
    initPolls();
    initReviewModals();
    initCheckout();
    initProfile();
    initMobileUI();
    initPdpAppbar();
    /* فاز ۲۲۹ — منوی کشویی موبایل + آکاردئون فیلترها (بعد از ساخت شیت موبایل،
       تا کلون شیت هم آکاردئون شود) */
    initMobileMenu();
    initFilterAccordions();
    initSearchOverlay();
    initCartUX();
    initRecentProducts();
    decorateCards();
    /* فاز ۲۳۳ — اسکرول منوی پنل روی آیتم فعال + آیکون‌های Lucide */
    initProfileMenuScroll();
    initLucideIcons();
  }
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }

  /* فاز ۲۳۹ — دستگیرهٔ re-init کل تم برای SPA (vit-spa.js بعد از هر ناوبری) */
  window.vitrinReinit = boot;
})();
