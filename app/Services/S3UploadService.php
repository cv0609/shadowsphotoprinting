<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class S3UploadService
{
    /**
     * Upload an UploadedFile directly to the configured AWS S3 bucket using
     * the same AWS4-HMAC-SHA256 POST policy used by /shop.
     */
    public static function uploadUploadedFile(UploadedFile $file, string $subFolder = ''): string
    {
        $accessKey = (string) env('S3_ACCESS_KEY', '');
        $secretKey = (string) env('S3_SECRET_KEY', '');
        $bucket = (string) env('S3_BUCKET', '');
        $region = (string) env('S3_REGION', '');

        if ($accessKey === '' || $secretKey === '' || $bucket === '' || $region === '') {
            throw new \RuntimeException('AWS S3 credentials are not configured in .env.');
        }

        $rawName = $file->getClientOriginalName() ?: 'image.jpg';
        $ext = pathinfo($rawName, PATHINFO_EXTENSION) ?: ($file->guessExtension() ?: 'jpg');
        $base = pathinfo($rawName, PATHINFO_FILENAME) ?: 'image';
        $base = substr(preg_replace('/[^A-Za-z0-9_-]/', '_', $base), 0, 60);
        $ext = preg_replace('/[^A-Za-z0-9]/', '', $ext);
        $origName = $base . '.' . $ext;
        $timePrefix = date('Y-m-d-H-i-s') . '-' . substr((string) microtime(true), -4);
        $folder = 'shadowsphotoprinting/raw/' . strtolower(date('F')) . '-' . date('d-Y-Y-m-d-H-i-s');
        if ($subFolder !== '') {
            $folder .= '/' . trim($subFolder, '/');
        }
        $key = $folder . '/' . $timePrefix . '-' . $origName;
        $contentType = $file->getMimeType() ?: 'application/octet-stream';

        $shortDate = gmdate('Ymd');
        $isoDate = gmdate("Ymd\THis\Z");
        $expiration = gmdate('Y-m-d\TG:i:s\Z', strtotime('+1 hour'));
        $credential = $accessKey . '/' . $shortDate . '/' . $region . '/s3/aws4_request';

        $policyJson = json_encode([
            'expiration' => $expiration,
            'conditions' => [
                ['acl' => 'private'],
                ['bucket' => $bucket],
                ['starts-with', '$key', ''],
                ['starts-with', '$name', ''],
                ['starts-with', '$Content-Type', ''],
                ['content-length-range', '1', 5000000000],
                ['x-amz-credential' => $credential],
                ['x-amz-algorithm' => 'AWS4-HMAC-SHA256'],
                ['X-Amz-Date' => $isoDate],
            ],
        ]);

        $policyBase64 = base64_encode($policyJson);
        $kDate = hash_hmac('sha256', $shortDate, 'AWS4' . $secretKey, true);
        $kRegion = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $policyBase64, $kSigning);

        $endpoint = 'https://' . $bucket . '.s3.' . $region . '.amazonaws.com/';
        $realPath = $file->getRealPath();

        $postFields = [
            'key' => $key,
            'name' => $origName,
            'acl' => 'private',
            'Content-Type' => $contentType,
            'X-Amz-Credential' => $credential,
            'X-Amz-Algorithm' => 'AWS4-HMAC-SHA256',
            'X-Amz-Date' => $isoDate,
            'policy' => $policyBase64,
            'X-Amz-Signature' => $signature,
            'file' => new \CURLFile($realPath, $contentType, $origName),
        ];

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 90);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr !== '' || $httpCode < 200 || $httpCode >= 300) {
            throw new \RuntimeException('S3 upload failed (HTTP ' . $httpCode . '): ' . ($curlErr ?: (string) $response));
        }

        return $endpoint . $key;
    }
}
