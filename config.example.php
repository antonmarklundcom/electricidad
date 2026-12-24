<?php
/**
 * Default configuration. Copy to config.php on the server and fill in.
 *
 *   cp config.example.php config.php
 *
 * config.php is gitignored and never committed. Every value here is optional:
 * the site renders while intake remains closed when required values are empty.
 */

declare(strict_types=1);

return [
    // Absolute origin, no trailing slash. Used for canonical URLs, OG tags and
    // the sitemap. Falls back to the request host when empty.
    'SITE_URL' => '',

    // Indexing. Empty follows 'published' in content/site.php; '0' hides the site
    // (noindex, robots Disallow, empty sitemap) and '1' opens it.
    'PUBLICATION_READY' => '',

    // Contact form. It opens only when all of this is set AND the private folder
    // exists (see private_dir() in lib/bootstrap.php). On the server these values
    // belong in private/config.php next to the web root, never in the web root.
    'LEADS_ENABLED' => '0',
    'OPERATOR_NAME' => '',                        // who receives the enquiries, shown to visitors

    // '1' hides our phone and WhatsApp number everywhere. Set it only after a lead
    // sent through the live form has arrived in Responde. No effect while the form is closed.
    'HIDE_PHONE' => '0',

    // Responde (responde.com.py): this site's own business and a key with only
    // the contacts:write scope.
    'RESPONDE_URL'         => 'https://responde.com.py/api/public/v1',
    'RESPONDE_BUSINESS_ID' => '',
    'RESPONDE_API_KEY'     => '',

    // Lead notification email through Resend (https://resend.com). Optional and
    // independent of Responde: when both values are set, every accepted lead is
    // also emailed to LEAD_NOTIFY_TO. LEAD_FROM must be an address on a domain
    // verified in the Resend dashboard (SPF + DKIM records in Hostinger DNS).
    'RESEND_API_KEY' => '',
    'LEAD_NOTIFY_TO' => '',                       // e.g. 'contacto@example.com'
    'LEAD_FROM'      => '',                       // e.g. 'Example S.A. <no-reply@example.com>'

    // Analytics. assets/js/analytics.js is a no-op until GA4_ID is set.
    'GA4_ID' => '',
    'ADS_ID' => '',
];
