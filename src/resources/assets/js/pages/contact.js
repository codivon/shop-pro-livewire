/* فاز ۱۹۶ — صفحهٔ تماس با ما حالا SPA است:
   بعد از هر ناوبری نرم، navigate لایووایر اسکریپت‌های پوش‌شدهٔ صفحه (این فایل
   و contact-page-vars.js و کتابخانهٔ نقشه) را دوباره اجرا می‌کند؛ $(document).ready
   وقتی سند از قبل آماده باشد بلافاصله اجرا می‌شود، پس مقداردهی نقشه/فرم در
   ناوبری SPA هم رخ می‌دهد. فقط مسیر google (اسکریپت defer) ممکن است هنگام
   اجرای این فایل هنوز نیامده باشد — با polling کوتاه تا ۱۰ ثانیه صبر می‌شود.

   فاز ۲۹۲ — دو اصلاح مهم:
   ۱) نقشهٔ نشان (info_map_type='neshan' — نوع فعال در تنظیمات این سایت) پشتیبانی
      شد: Web SDK نشان بر پایهٔ Leaflet است و با کلید «کلید API وب نقشه نشان»
      پنل رندر می‌شود؛ اگر کلید وب ثبت نشده باشد، فالبک iframe بدون‌کلید
      OpenStreetMap با همان مختصات تنظیمات نمایش داده می‌شود تا نقشه هیچ‌وقت
      «خالی» نماند.
   ۲) فرم تماس کار نمی‌کرد: هندلر submit توابع block/unblock را از scripts.js
      صدا می‌زد در حالی که آن فایل روی صفحهٔ تماس لود نمی‌شود → ReferenceError
      پیش از $.ajax ⇒ فرم اصلاً سابمیت نمی‌شد. اکنون همهٔ وابستگی‌های جانبی
      (block/unblock/Swal) با wrapperهای امن جایگزین شده‌اند؛ موفقیت هم علاوه
      بر Swal با جعبهٔ سبز درون‌فرمی نشان داده می‌شود. */
$(document).ready(function() {
    "use strict";

    /* ---------- نقشه ---------- */
    var $mapEl = $('#map');

    if (typeof info_map_type === 'undefined') { return; }

    if (info_map_type === 'neshan') {
        /* نقشهٔ نشان — Leaflet-based؛ polling کوتاه تا رسیدن اسکریپت defer */
        var neshanAttempts = 0;

        var initNeshanContactMap = function () {
            if ($mapEl.length === 0) { return; }

            if (typeof window.L === 'undefined') {
                if (neshanAttempts++ < 40) { window.setTimeout(initNeshanContactMap, 250); }
                else { vitContactFallbackMap(); }
                return;
            }

            try {
                var lat = parseFloat(info_latitude);
                var lng = parseFloat(info_Longitude);
                var zoom = (typeof infoMapZoom === 'number' && infoMapZoom > 0) ? infoMapZoom : 16;

                var vitMap = new L.Map($mapEl[0], {
                    key: (typeof neshanApiKey !== 'undefined' && neshanApiKey) ? neshanApiKey : '',
                    maptype: 'neshan',
                    poi: true,
                    traffic: false,
                    center: [lat, lng],
                    zoom: zoom
                });

                L.marker([lat, lng]).addTo(vitMap);

                /* اگر کلید وب نشان ثبت نشده باشد، کاشی‌ها لود نمی‌شوند؛ پس از
                   ۶ ثانیه نقشهٔ خالی را با فالبک OSM جایگزین می‌کنیم. */
                window.setTimeout(function () {
                    var tiles = $mapEl[0].querySelectorAll('.leaflet-tile-loaded').length;
                    if (tiles === 0) { vitContactFallbackMap(); }
                }, 6000);
            } catch (e) {
                vitContactFallbackMap();
            }
        };

        /* فالبک بدون‌کلید: iframe embed اوپن‌استریت‌مپ با مارکر روی مختصات پنل */
        var vitContactFallbackMap = function () {
            if ($mapEl.data('vit-fallback')) { return; }
            $mapEl.data('vit-fallback', true);

            var lat = parseFloat(info_latitude);
            var lng = parseFloat(info_Longitude);
            var dLat = 0.008, dLng = 0.012;
            var bbox = (lng - dLng).toFixed(5) + '%2C' + (lat - dLat).toFixed(5) + '%2C' + (lng + dLng).toFixed(5) + '%2C' + (lat + dLat).toFixed(5);
            var marker = lat.toFixed(5) + '%2C' + lng.toFixed(5);

            $mapEl.html(
                '<iframe style="width:100%;height:100%;min-height:230px;border:0;border-radius:inherit;display:block" ' +
                'loading="lazy" aria-label="نقشهٔ موقعیت فروشگاه" ' +
                'src="https://www.openstreetmap.org/export/embed.html?bbox=' + bbox + '&layer=mapnik&marker=' + marker + '"></iframe>'
            );
        };

        if (typeof neshanApiKey !== 'undefined' && neshanApiKey) {
            initNeshanContactMap();
        } else {
            /* بدون کلید وب نشان، SDK کار می‌کند ولی کاشی‌ها 401 می‌دهند؛
               مستقیم فالبک OSM — نقشهٔ تنظیمات همیشه دیده می‌شود */
            vitContactFallbackMap();
        }
    } else if (info_map_type === 'google') {
        var contactGoogleAttempts = 0;

        var initGoogleContactMap = function () {
            if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
                /* بعد از ناوبری SPA اسکریپت گوگل‌مپ (defer) ممکن است هنوز نرسیده باشد */
                if (contactGoogleAttempts++ < 40) {
                    window.setTimeout(initGoogleContactMap, 250);
                }
                return;
            }

            if ($('#map').length === 0) { return; }

            var text = info_site_title;
            var myLatlng = new google.maps.LatLng(info_latitude, info_Longitude);

            var map = new google.maps.Map(document.getElementById("map"), {
                center: myLatlng,
                zoom: (typeof infoMapZoom === 'number' && infoMapZoom > 0) ? infoMapZoom : 16,
                scrollwheel: false,
                mapTypeId: google.maps.MapTypeId.ROADMAP,
            });

            var marker = new google.maps.Marker({
                position: myLatlng,
            });

            var infowindow = new google.maps.InfoWindow({
                content: text,
            });

            infowindow.open(map, marker);
            marker.setMap(map);
        };

        initGoogleContactMap();
    } else if (typeof Mapp !== 'undefined' && $('#map').length > 0) {
        var app = new Mapp({
            element: '#map',
            presets: {
                latlng: {
                    lat: info_latitude,
                    lng: info_Longitude,
                },
                zoom: (typeof infoMapZoom === 'number' && infoMapZoom > 0) ? infoMapZoom : 16
            },
            apiKey: mapIrApiKey
        });
        app.addLayers();

        var marker = app.addMarker({
            name: 'marker',
            latlng: {
                lat: info_latitude,
                lng: info_Longitude,
            },
            icon: app.icons.red,
            popup: false,
            pan: true,
        });

        var popup = app.generatePopupHtml({
            title: {
                i18n: info_site_title,
            },
            class: 'custom-css-class',
        });

        marker.bindPopup(popup);
    }
});

/* ---------- اعتبارسنجی و ارسال فرم (بعد از ناوبری SPA هم دوباره بایند می‌شود) ---------- */
(function () {
    /* فاز ۲۹۲ — wrapperهای امن به‌جای توابع scripts.js (که روی این صفحه لود نمی‌شوند):
       block/unblock از پلاگین blockUI که در push همین صفحه هست استفاده می‌کنند؛
       اگر آن هم نبود، بی‌صدا از رد می‌شوند — ارسال فرم هرگز نباید بشکند. */
    var vitBlock = function (sel) {
        try {
            if (jQuery.fn.block) { jQuery(sel).block({ message: null, overlayCSS: { opacity: 0.35, backgroundColor: '#000' } }); }
        } catch (e) { /* noop */ }
    };
    var vitUnblock = function (sel) {
        try {
            if (jQuery.fn.unblock) { jQuery(sel).unblock(); }
        } catch (e) { /* noop */ }
    };
    var vitSwal = function (opts) {
        try { if (window.Swal) { window.Swal.fire(opts); } } catch (e) { /* noop */ }
    };

    var bindContactForm = function () {
        var $form = jQuery('#contact-form');
        if ($form.length === 0 || typeof jQuery.fn.validate !== 'function') { return; }

        if (jQuery.data($form[0], 'validator')) { return; } /* دوبار مقداردهی نشود */

        $form.validate({
            rules: {
                'name':    { required: true },
                'email':   { required: true },
                'subject': { required: true },
                'message': { required: true },
            },
        });

        $form.off('submit.vitrinContact').on('submit.vitrinContact', function (e) {
            e.preventDefault();
            if (!$(this).valid()) { return; }

            vitBlock('#contact-form');

            var formData = new FormData(this);

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                success: function () {
                    vitSwal({
                        text: 'پیام شما با موفقیت ارسال شد. با تشکر',
                        type: 'success',
                        showCancelButton: false,
                        confirmButtonText: 'باشه',
                    });

                    /* فاز ۲۹۲ — جعبهٔ موفقیت درون‌فرمی: چون Swal روی صفحهٔ تماس
                       لود نمی‌شود، پیام سبز همیشه مستقیم داخل فرم هم دیده شود */
                    $('#contact-form .vit-form-errors').remove();
                    var $ok = $('<div class="vit-form-errors vit-form-success" role="status" style="background:var(--green-soft,#e6f7f1);border:1.5px solid rgba(14,159,110,.35);border-radius:14px;padding:12px 16px;margin-bottom:12px;color:var(--green,#0e9f6e)"></div>');
                    $ok.append('<div class="vit-form-err" style="color:inherit"><svg class="ic ic12"><use href="#i-checkc"/></svg> پیام شما با موفقیت ارسال شد؛ همکاران ما به‌زودی پاسخ می‌دهند.</div>');
                    $('#contact-form button[type="submit"]').before($ok);
                    window.setTimeout(function () { $ok.fadeOut(function () { $ok.remove(); }); }, 8000);

                    if (typeof reloadCaptcha === 'function') { reloadCaptcha(); }

                    $('#contact-form').trigger('reset');
                    $('#contact-form').find('.vit-form-errors').not($ok).remove();
                    vitUnblock('#contact-form');
                    vitUnblock('.form-ui');
                },

                /* فاز ۲۳۷ — نمایش خطاهای اعتبارسنجی (۴۲۲) شامل کد ربات گیر:
                   قبلاً هندلر error وجود نداشت و خطاها کاملاً بی‌صدا حذف می‌شدند */
                error: function (xhr) {
                    var msgs = [];

                    if (xhr && xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            Object.keys(xhr.responseJSON.errors).forEach(function (k) {
                                (xhr.responseJSON.errors[k] || []).forEach(function (m) {
                                    if (msgs.indexOf(m) === -1) { msgs.push(m); }
                                });
                            });
                        } else if (xhr.responseJSON.message) {
                            msgs.push(String(xhr.responseJSON.message));
                        }
                    }
                    if (!msgs.length) {
                        msgs.push('ارسال پیام ناموفق بود؛ لطفاً دوباره تلاش کنید.');
                    }

                    /* جعبهٔ خطای درون‌فرمی (بالا دکمهٔ ثبت) */
                    var $form = $('#contact-form');
                    $form.find('.vit-form-errors').remove();
                    var $box = $('<div class="vit-form-errors" role="alert"></div>');
                    msgs.forEach(function (m) {
                        $box.append('<div class="vit-form-err"><svg class="ic ic12"><use href="#i-alert"/></svg> ' + $('<i>').text(m).html() + '</div>');
                    });
                    $form.find('button[type="submit"]').before($box);

                    /* پیام شناور هم نمایش داده شود */
                    vitSwal({
                        text: msgs[0],
                        type: 'error',
                        showCancelButton: false,
                        confirmButtonText: 'باشه',
                    });

                    /* کد ربات گیر احتمالاً مصرف شده — تازه شود */
                    if (typeof reloadCaptcha === 'function') { reloadCaptcha(); }

                    vitUnblock('#contact-form');
                    vitUnblock('.form-ui');
                },

                beforeSend: function (xhr) {
                    vitBlock('.form-ui');
                    xhr.setRequestHeader("X-CSRF-TOKEN", $('meta[name="csrf-token"]').attr('content'));
                },
                complete: function () {
                    vitUnblock('.form-ui');
                    vitUnblock('#contact-form');
                },

                cache: false,
                contentType: false,
                processData: false
            });
        });
    };

    /* اجرای اولیه + بعد از هر ناوبری SPA (فرم تازه صفحهٔ جدید بایند می‌شود) */
    jQuery(document).ready(bindContactForm);
    (window.vitrinReinit = window.vitrinReinit || []).push(bindContactForm);
})();
