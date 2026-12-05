<?php
declare(strict_types=1);

function supabase_storage_credentials(): array
{
    require __DIR__ . '/../supabase_connect.php';

    if (
        !isset($supabaseUrl, $supabaseSecretKey)
        || !is_string($supabaseUrl)
        || !is_string($supabaseSecretKey)
        || trim($supabaseUrl) === ''
        || trim($supabaseSecretKey) === ''
    ) {
        throw new RuntimeException('Supabase Storage credentials are not configured.');
    }

    $url = rtrim(trim($supabaseUrl), '/');
    $urlParts = parse_url($url);
    if (
        filter_var($url, FILTER_VALIDATE_URL) === false
        || !is_array($urlParts)
        || strtolower((string) ($urlParts['scheme'] ?? '')) !== 'https'
        || empty($urlParts['host'])
    ) {
        throw new RuntimeException('The configured Supabase project URL is invalid.');
    }

    return ['url' => $url, 'secretKey' => $supabaseSecretKey];
}

function supabase_storage_validate_product_image(array $file): array
{
    foreach (['error', 'tmp_name'] as $requiredKey) {
        if (!array_key_exists($requiredKey, $file)) {
            throw new InvalidArgumentException('A valid product image upload is required.');
        }
    }

    $uploadError = filter_var($file['error'], FILTER_VALIDATE_INT);
    if ($uploadError !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('The product image upload did not complete successfully.');
    }

    $temporaryPath = $file['tmp_name'];
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
        throw new InvalidArgumentException('The product image must be uploaded through the website.');
    }

    $contents = file_get_contents($temporaryPath);
    if ($contents === false || $contents === '') {
        throw new InvalidArgumentException('The uploaded product image is empty or unreadable.');
    }
    if (strlen($contents) > 1024 * 1024) {
        throw new InvalidArgumentException('Each product image must be 1 MB or smaller.');
    }

    if (!class_exists('finfo') || !function_exists('getimagesizefromstring')) {
        throw new RuntimeException('Server image validation support is unavailable.');
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $detectedMime = $fileInfo->buffer($contents);
    $imageInfo = @getimagesizefromstring($contents);
    $allowedTypes = [
        'image/jpeg' => ['extension' => 'jpg', 'imageType' => IMAGETYPE_JPEG],
        'image/png' => ['extension' => 'png', 'imageType' => IMAGETYPE_PNG],
        'image/webp' => ['extension' => 'webp', 'imageType' => IMAGETYPE_WEBP],
    ];

    if (
        !is_string($detectedMime)
        || !isset($allowedTypes[$detectedMime])
        || !is_array($imageInfo)
        || ($imageInfo['mime'] ?? null) !== $detectedMime
        || ($imageInfo[2] ?? null) !== $allowedTypes[$detectedMime]['imageType']
    ) {
        throw new InvalidArgumentException('Product images must contain valid JPEG, PNG, or WEBP image data.');
    }

    return [
        'contents' => $contents,
        'mime' => $detectedMime,
        'extension' => $allowedTypes[$detectedMime]['extension'],
    ];
}

function supabase_storage_request_status(
    string $endpoint,
    string $contents,
    string $mime,
    string $secretKey
): int {
    if (function_exists('curl_init')) {
        $curl = curl_init($endpoint);
        if ($curl === false) {
            throw new RuntimeException('Could not initialize the Supabase Storage request.');
        }

        try {
            $optionsSet = curl_setopt_array($curl, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $contents,
                CURLOPT_HTTPHEADER => [
                    'apikey: ' . $secretKey,
                    'Content-Type: ' . $mime,
                    'x-upsert: false',
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ]);
            if (!$optionsSet) {
                throw new RuntimeException('Could not configure the Supabase Storage request.');
            }

            $response = curl_exec($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
            if ($response === false) {
                throw new RuntimeException('The Supabase Storage request could not be completed.');
            }
            return $status;
        } finally {
            curl_close($curl);
        }
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", [
                'apikey: ' . $secretKey,
                'Content-Type: ' . $mime,
                'Content-Length: ' . strlen($contents),
                'x-upsert: false',
            ]),
            'content' => $contents,
            'timeout' => 30,
            'ignore_errors' => true,
            'follow_location' => 0,
            'max_redirects' => 0,
            'protocol_version' => 1.1,
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $streamWarning = null;
    set_error_handler(
        static function (int $severity, string $message) use (&$streamWarning): bool {
            $streamWarning = $message;
            return true;
        },
        E_WARNING
    );
    try {
        $response = file_get_contents($endpoint, false, $context);
    } finally {
        restore_error_handler();
    }
    if ($response === false) {
        throw new RuntimeException(
            'The Supabase Storage request could not be completed.'
            . ($streamWarning === null ? '' : ' ' . $streamWarning)
        );
    }

    $status = 0;
    foreach ($http_response_header ?? [] as $header) {
        if (preg_match('/^HTTP\/\S+\s+([0-9]{3})\b/i', $header, $matches)) {
            $status = (int) $matches[1];
        }
    }
    if ($status === 0) {
        throw new RuntimeException('Supabase Storage returned an invalid response.');
    }

    return $status;
}

function supabase_storage_upload_product_image(array $file, int $sellerId, int $productId): string
{
    if ($sellerId < 1 || $productId < 1) {
        throw new InvalidArgumentException('A valid seller and product are required for image storage.');
    }

    $image = supabase_storage_validate_product_image($file);
    $credentials = supabase_storage_credentials();
    $objectPath = 'sellers/' . $sellerId . '/products/' . $productId . '/'
        . bin2hex(random_bytes(16)) . '.' . $image['extension'];
    $encodedObjectPath = implode('/', array_map('rawurlencode', explode('/', $objectPath)));
    $endpoint = $credentials['url'] . '/storage/v1/object/product-images/' . $encodedObjectPath;

    $status = supabase_storage_request_status(
        $endpoint,
        $image['contents'],
        $image['mime'],
        $credentials['secretKey']
    );
    if ($status < 200 || $status >= 300) {
        throw new RuntimeException('Supabase Storage rejected the product image (HTTP ' . $status . ').');
    }

    return $credentials['url'] . '/storage/v1/object/public/product-images/' . $encodedObjectPath;
}
