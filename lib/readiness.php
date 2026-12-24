<?php
declare(strict_types=1);

/**
 * The form is open: switched on, a named operator, a working Responde setup and
 * somewhere to keep the local lead log that survives a deploy.
 */
function contact_ready(): bool
{
    return cfg('LEADS_ENABLED', '0') === '1'
        && cfg('OPERATOR_NAME') !== null
        && responde_configured()
        && private_dir() !== null
        && is_writable(private_dir());
}

/**
 * The form is the only contact path: our phone and WhatsApp number are hidden
 * everywhere. Depends on contact_ready(), so if the form ever closes the numbers
 * come back instead of leaving the site without any way to reach us.
 */
function form_only(): bool
{
    return cfg('HIDE_PHONE', '0') === '1' && contact_ready();
}

/** Where "contact us" points: the form itself once it can send. */
function contact_path(): string
{
    return contact_ready() ? '/contacto/#formulario' : '/contacto/';
}

function publication_ready(): bool
{
    // Committed decision in content/site.php; config.php may override it ('0' hides
    // the site again). Hostinger re-clones the web root on every deploy, so a
    // switch that lived only in config.php would be lost with the next merge.
    return cfg('PUBLICATION_READY', site('published') === true ? '1' : '0') === '1';
}
