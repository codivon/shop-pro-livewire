/* ============================================================================
 * NexusTheme — صفحهٔ تماس با ما (فاز ۲۲)
 * پورت از js/pages/contact.js الگوی VitrinTheme با دو تفاوت:
 *   ۱) بخش نقشه عیناً پورت شده (نشان/گوگل/مپ‌ایر + فالبک iframe اوپن‌استریت‌مپ)
 *      تا نقشهٔ تنظیمات همیشه رندر شود — قبلاً هیچ JS نقشه‌ای در تم نبود و
 *      #map خالی/فرو ریخته می‌ماند.
 *   ۲) بخش فرم از صفر و بدون وابستگی (jQuery.validate/blockUI/Swal روی تم
 *      لود نمی‌شوند): ارسال AJAX با fetch + جعبهٔ پیام nxm-alert داخل فرم +
 *      تازه‌سازی کپچا (spCaptchaRefreshAll) + توست nxToast. اگر fetch شکست
 *      بخورد، فرم به ارسال معمولی (reload) برمی‌گردد تا ثبت هرگز نشکند.
 * ==========================================================================*/
(function () {
    'use strict';

    /* ---------- نقشه ---------- */
    var mapEl = document.getElementById('map');

    function zoomVal() {
        return (typeof infoMapZoom === 'number' && infoMapZoom > 0) ? infoMapZoom : 16;
    }

    function osmFallback() {
        if (!mapEl || mapEl.dataset.nxFallback) { return; }
        mapEl.dataset.nxFallback = '1';

        var lat = parseFloat(info_latitude);
        var lng = parseFloat(info_Longitude);
        var dLat = 0.008, dLng = 0.012;
        var bbox = (lng - dLng).toFixed(5) + '%2C' + (lat - dLat).toFixed(5) + '%2C' + (lng + dLng).toFixed(5) + '%2C' + (lat + dLat).toFixed(5);
        var marker = lat.toFixed(5) + '%2C' + lng.toFixed(5);

        mapEl.innerHTML =
            '<iframe style="width:100%;height:100%;min-height:230px;border:0;border-radius:inherit;display:block" ' +
            'loading="lazy" aria-label="نقشهٔ موقعیت فروشگاه" ' +
            'src="https://www.openstreetmap.org/export/embed.html?bbox=' + bbox + '&layer=mapnik&marker=' + marker + '"></iframe>';
    }

    function initNeshanMap(attempts) {
        if (!mapEl) { return; }
        attempts = attempts || 0;

        if (typeof window.L === 'undefined') {
            if (attempts < 24) { window.setTimeout(function () { initNeshanMap(attempts + 1); }, 250); }
            else { osmFallback(); }
            return;
        }

        try {
            var lat = parseFloat(info_latitude);
            var lng = parseFloat(info_Longitude);

            var nxMap = new L.Map(mapEl, {
                key: (typeof neshanApiKey === 'string' && neshanApiKey) ? neshanApiKey : '',
                maptype: 'neshan',
                poi: true,
                traffic: false,
                center: [lat, lng],
                zoom: zoomVal()
            });

            L.marker([lat, lng]).addTo(nxMap);

            /* بدون کلید وب نشان کاشی‌ها لود نمی‌شوند؛ بعد از ۶ ثانیه فالبک OSM */
            window.setTimeout(function () {
                if (mapEl.querySelectorAll('.leaflet-tile-loaded').length === 0) { osmFallback(); }
            }, 6000);
        } catch (e) {
            osmFallback();
        }
    }

    function initGoogleMap(attempts) {
        if (!mapEl) { return; }
        attempts = attempts || 0;

        if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
            if (attempts < 24) {
                window.setTimeout(function () { initGoogleMap(attempts + 1); }, 250);
            } else {
                /* فاز ۲۲ — بدون کلید/شبکهٔ بسته، گوگل‌مپ هرگز نمی‌آید؛
                   به‌جای نقشهٔ خالی، فالبک اوپن‌استریت‌مپ رندر می‌شود */
                osmFallback();
            }
            return;
        }

        var myLatlng = new google.maps.LatLng(info_latitude, info_Longitude);
        var gmap = new google.maps.Map(mapEl, {
            center: myLatlng,
            zoom: zoomVal(),
            scrollwheel: false,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        });

        var marker = new google.maps.Marker({ position: myLatlng });
        var infowindow = new google.maps.InfoWindow({ content: info_site_title });
        infowindow.open(gmap, marker);
        marker.setMap(gmap);
    }

    function initMap() {
        if (!mapEl || typeof info_map_type === 'undefined') { return; }

        if (info_map_type === 'neshan') {
            if (typeof neshanApiKey === 'string' && neshanApiKey) { initNeshanMap(); }
            else { osmFallback(); }
        } else if (info_map_type === 'google') {
            initGoogleMap();
        } else if (typeof Mapp !== 'undefined' && typeof mapIrApiKey === 'string' && mapIrApiKey) {
            try {
                var app = new Mapp({
                    element: '#map',
                    presets: { latlng: { lat: info_latitude, lng: info_Longitude }, zoom: zoomVal() },
                    apiKey: mapIrApiKey
                });
                app.addLayers();
                var mk = app.addMarker({
                    name: 'marker',
                    latlng: { lat: info_latitude, lng: info_Longitude },
                    icon: app.icons.red,
                    popup: false,
                    pan: true
                });
                mk.bindPopup(app.generatePopupHtml({ title: { i18n: info_site_title }, class: 'custom-css-class' }));
            } catch (e) { osmFallback(); }
        } else if (info_map_type === 'mapir') {
            osmFallback();
        }
    }

    initMap();

    /* ---------- فرم تماس — AJAX بدون وابستگی ---------- */
    var form = document.getElementById('contact-form');
    if (!form) { return; }

    function nxAlertBox(kind, lines) {
        form.querySelectorAll('.nxm-alert[data-nx-dyn]').forEach(function (n) { n.remove(); });
        var box = document.createElement('div');
        box.className = 'nxm-alert nxm-alert--' + kind;
        box.setAttribute('data-nx-dyn', '1');
        box.setAttribute('role', kind === 'success' ? 'status' : 'alert');
        box.style.marginTop = '14px';
        (lines || []).forEach(function (t) {
            var line = document.createElement('span');
            line.className = 'nxm-alert-line';
            line.innerHTML = '<svg width="12" height="12" aria-hidden="true"><use href="#i-' + (kind === 'success' ? 'check' : 'help') + '"/></svg>';
            line.appendChild(document.createTextNode(t));
            box.appendChild(line);
        });
        var btn = form.querySelector('button[type=submit]');
        if (btn && btn.parentNode) { btn.parentNode.insertBefore(box, btn); }
        else { form.appendChild(box); }
        return box;
    }

    function refreshCaptcha() {
        try {
            if (typeof window.spCaptchaRefreshAll === 'function') { window.spCaptchaRefreshAll(); }
            else if (typeof window.spCaptchaReset === 'function') { window.spCaptchaReset(); }
        } catch (e) { /* noop */ }
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var btn = form.querySelector('button[type=submit]');
        if (btn) { btn.disabled = true; }

        var done = function () { if (btn) { btn.disabled = false; } };

        fetch(form.getAttribute('action'), {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: new FormData(form)
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (j) { return { status: r.status, json: j }; });
        }).then(function (res) {
            if (res.status >= 200 && res.status < 300) {
                nxAlertBox('success', ['پیام شما با موفقیت ارسال شد؛ همکاران ما به‌زودی پاسخ می‌دهند.']);
                if (window.nxToast) { window.nxToast('پیام شما ارسال شد', 'ok'); }
                form.reset();
                refreshCaptcha();
                done();
            } else {
                var msgs = [];
                if (res.json && res.json.errors) {
                    Object.keys(res.json.errors).forEach(function (k) {
                        (res.json.errors[k] || []).forEach(function (m) {
                            if (msgs.indexOf(m) === -1) { msgs.push(m); }
                        });
                    });
                }
                if (!msgs.length && res.json && res.json.message) { msgs.push(String(res.json.message)); }
                if (!msgs.length) { msgs.push('ارسال پیام ناموفق بود؛ لطفاً دوباره تلاش کنید.'); }
                nxAlertBox('error', msgs);
                if (window.nxToast) { window.nxToast(msgs[0], 'error'); }
                refreshCaptcha();
                done();
            }
        }).catch(function () {
            /* شبکه/سرور پاسخ JSON نداد — برگشت به ارسال معمولی تا ثبت نشکند
               (form.submit() رویداد submit را fire نمی‌کند — حلقه نمی‌زند) */
            done();
            form.submit();
        });
    });
})();
