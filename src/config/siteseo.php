<?php

return [
    /*
     * URL path prefix for the SiteSeo admin CRUD routes.
     * e.g. 'siteseo' -> /siteseo, /siteseo/create, /siteseo/{tag}/edit
     */
    'path' => env('SITESEO_PATH', 'siteseo'),

    /*
     * Only authenticated users whose email is in this list may access the SiteSeo admin UI.
     * Comma-separated in .env, e.g. SITESEO_ADMIN_EMAILS=alice@example.com,bob@example.com
     */
    'admin_emails' => array_filter(array_map('trim', explode(',', env('SITESEO_ADMIN_EMAILS', '')))),
];
