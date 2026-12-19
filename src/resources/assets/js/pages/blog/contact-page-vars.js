/**
 * NexusTheme — متغیرهای سراعرخی صفحهٔ تماس با ما
 * مقادیر از <div id="contact-page-vars" data-*> خوانده می‌شود (بدون اسکریپت اینلاین).
 * پورت از الگوی VitrinTheme — فاز ۲۹۲: کلید نشان (neshanApiKey) و زوم (infoMapZoom).
 */
(function () {
    'use strict';

    var el = document.getElementById('contact-page-vars');
    if (!el) { return; }

    var dataset = el.dataset;

    window.info_map_type = dataset.mapType || 'google';
    window.info_latitude = dataset.latitude || '38.07709880960678';
    window.info_Longitude = dataset.longitude || '46.28582686185837';
    window.info_site_title = dataset.siteTitle || 'فروشگاه';
    window.mapIrApiKey = dataset.mapirKey || '';
    window.neshanApiKey = dataset.neshanKey || '';
    window.infoMapZoom = parseInt(dataset.zoom, 10);
    if (!(window.infoMapZoom > 0 && window.infoMapZoom <= 20)) { window.infoMapZoom = 16; }
})();
