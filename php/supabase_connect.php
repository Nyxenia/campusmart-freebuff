<?php

/**
 * Loads Supabase credentials from a private file that never enters the repository.
 *
 * Resolution order:
 *   1. CAMPUSMART_SUPABASE_CONFIG environment variable (absolute path).
 *      If it is set but unreadable, the request fails instead of silently
 *      falling back to a different config.
 *   2. The existing private location outside the web root.
 *   3. php/supabase_config.local.php beside this file (gitignored).
 */
$supabaseConfigCandidates = [];

$supabaseConfiguredFile = getenv('CAMPUSMART_SUPABASE_CONFIG');
if (is_string($supabaseConfiguredFile) && trim($supabaseConfiguredFile) !== '') {
    $supabaseConfiguredFile = trim($supabaseConfiguredFile);
    if (!is_file($supabaseConfiguredFile)) {
        throw new RuntimeException('The Supabase configuration file from CAMPUSMART_SUPABASE_CONFIG was not found.');
    }
    $supabaseConfigCandidates[] = $supabaseConfiguredFile;
}

$supabaseConfigCandidates[] = 'D:/xampp/CampusMart_Private/supabase_config.php';
$supabaseConfigCandidates[] = __DIR__ . '/supabase_config.local.php';

$supabaseConfigFile = null;
foreach ($supabaseConfigCandidates as $supabaseCandidate) {
    if (is_file($supabaseCandidate)) {
        $supabaseConfigFile = $supabaseCandidate;
        break;
    }
}

if ($supabaseConfigFile === null) {
    throw new RuntimeException(
        'Supabase configuration file not found. Set the CAMPUSMART_SUPABASE_CONFIG environment variable or create php/supabase_config.local.php.'
    );
}

$supabaseConfig = require $supabaseConfigFile;

if (!is_array($supabaseConfig)) {
    throw new RuntimeException('Invalid Supabase configuration.');
}

$supabaseUrl = $supabaseConfig['supabase_url'];
$supabasePublishableKey = $supabaseConfig['supabase_publishable_key'];
$supabaseSecretKey = $supabaseConfig['supabase_secret_key'];
