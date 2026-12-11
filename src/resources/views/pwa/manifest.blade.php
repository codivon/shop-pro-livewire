{
    "name": "{{ option('info_site_title', 'فروشگاه آنلاین') }}",
    "short_name": "{{ option('info_site_title', 'فروشگاه') }}",
    "description": "{{ option('info_short_description', 'فروشگاه آنلاین') }}",
    "start_url": "/",
    "scope": "/",
    "display": "standalone",
    "orientation": "portrait-primary",
    "background_color": "#ffffff",
    "theme_color": "{{ option('info_primary_color', '#6366f1') }}",
    "dir": "rtl",
    "lang": "fa-IR",
    "categories": ["shopping", "business"],
    "icons": [
        {
            "src": "{{ option('info_icon', theme_asset('img/logo.png')) }}",
            "sizes": "192x192",
            "type": "image/png",
            "purpose": "any maskable"
        },
        {
            "src": "{{ option('info_icon', theme_asset('img/logo.png')) }}",
            "sizes": "512x512",
            "type": "image/png",
            "purpose": "any maskable"
        }
    ],
    "shortcuts": [
        {
            "name": "جستجوی محصولات",
            "url": "/search",
            "icons": [{ "src": "{{ theme_asset('img/logo.png') }}", "sizes": "96x96" }]
        },
        {
            "name": "مجله",
            "url": "/blog",
            "icons": [{ "src": "{{ theme_asset('img/logo.png') }}", "sizes": "96x96" }]
        }
    ]
}
