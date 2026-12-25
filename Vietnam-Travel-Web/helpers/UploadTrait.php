<?php

trait UploadTrait
{

    protected function handleUpload($file, $subFolder = '')
    {
        if (
            empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
            || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])
            || ($file['size'] ?? 0) > 10 * 1024 * 1024
        ) {
            return null;
        }

        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extensionsByMime = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];
        if (!isset($extensionsByMime[$mimeType])) {
            return null;
        }

        $folder = trim(preg_replace('#[^A-Za-z0-9/_-]#', '', $subFolder), '/');
        $cloudName = $_ENV['CLOUDINARY_CLOUD_NAME'] ?? '';
        $apiKey = $_ENV['CLOUDINARY_API_KEY'] ?? '';
        $apiSecret = $_ENV['CLOUDINARY_API_SECRET'] ?? '';

        if ($cloudName !== '' && $apiKey !== '' && $apiSecret !== '' && function_exists('curl_init')) {
            $timestamp = time();
            $signatureParams = ['timestamp' => $timestamp];
            if ($folder !== '') {
                $signatureParams['folder'] = $folder;
            }
            ksort($signatureParams);
            $signatureText = implode('&', array_map(
                static fn($key, $value) => $key . '=' . $value,
                array_keys($signatureParams),
                array_values($signatureParams)
            )) . $apiSecret;

            $postFields = $signatureParams + [
                'api_key' => $apiKey,
                'signature' => sha1($signatureText),
                'file' => new CURLFile($file['tmp_name'], $mimeType, basename($file['name']))
            ];
            $ch = curl_init('https://api.cloudinary.com/v1_1/' . rawurlencode($cloudName) . '/image/upload');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($ch, CURLOPT_TIMEOUT, 45);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $result = $response !== false ? json_decode($response, true) : null;
            if ($httpCode >= 200 && $httpCode < 300 && !empty($result['secure_url'])) {
                return $result['secure_url'];
            }
        }

        $subFolder = $folder !== '' ? $folder . '/' : '';
        $uploadDir = __DIR__ . '/../public/uploads/' . $subFolder;
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            return null;
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensionsByMime[$mimeType];
        $uploadPath = $uploadDir . $filename;
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return '/uploads/' . $subFolder . $filename;
        }

        return null;
    }

    protected function handleMultipleUpload($files, $subFolder = 'gallery')
    {
        $uploadedPaths = [];
        if (!isset($files['name']) || !is_array($files['name'])) {
            return $uploadedPaths;
        }

        foreach ($files['name'] as $key => $name) {
            $file = [
                'name'     => $files['name'][$key],
                'type'     => $files['type'][$key],
                'tmp_name' => $files['tmp_name'][$key],
                'error'    => $files['error'][$key],
                'size'     => $files['size'][$key]
            ];

            $path = $this->handleUpload($file, $subFolder);
            if ($path) {
                $uploadedPaths[] = $path;
            }
        }
        return $uploadedPaths;
    }
}
