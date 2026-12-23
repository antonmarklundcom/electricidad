<?php
declare(strict_types=1);

/** A configured CRM alone does not establish who may receive a visitor's data. */
function contact_ready(): bool
{
    return cfg('LEADS_ENABLED', '0') === '1'
        && cfg('OPERATOR_NAME') !== null
        && cfg('VENDERCRM_URL') !== null
        && cfg('VENDERCRM_API_KEY') !== null
        && function_exists('curl_init');
}

function publication_ready(): bool
{
    // Committed decision in content/site.php; config.php may override it ('0' hides
    // the site again). Hostinger re-clones the web root on every deploy, so a
    // switch that lived only in config.php would be lost with the next merge.
    return cfg('PUBLICATION_READY', site('published') === true ? '1' : '0') === '1';
}
