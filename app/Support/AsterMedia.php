<?php

namespace App\Support;

use Aws\S3\S3Client;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

final class AsterMedia
{
    public static function client(): S3Client
    {
        $disk = config('filesystems.disks.s3');
        if (!config('filesystems.aster_cloud') ||
            !preg_match('~^https://[a-z0-9.-]+\.storageapi\.dev/?$~iD', (string) $disk['endpoint']) ||
            !preg_match('/^asterxx-media-[a-z0-9-]+$/D', (string) $disk['bucket']) ||
            !$disk['key'] || !$disk['secret'] || !$disk['region']) {
            throw new \RuntimeException('Konfigurasi bucket AsterXX belum lengkap.');
        }

        return new S3Client([
            'version' => 'latest',
            'region' => $disk['region'],
            'endpoint' => $disk['endpoint'],
            'use_path_style_endpoint' => $disk['use_path_style_endpoint'],
            'credentials' => ['key' => $disk['key'], 'secret' => $disk['secret']],
            'request_checksum_calculation' => 'when_required',
            'response_checksum_validation' => 'when_required',
            'http' => ['connect_timeout' => 8, 'timeout' => 45, 'verify' => true],
            'retries' => 2,
        ]);
    }

    public static function object(string $path): array
    {
        if (!preg_match('~^[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*/[a-zA-Z0-9_-][a-zA-Z0-9_.-]*$~D', $path)) {
            abort(404);
        }
        return ['Bucket' => config('filesystems.disks.s3.bucket'), 'Key' => 'public/'.$path];
    }

    public static function save(UploadedFile $file, string $dir, string $name): string
    {
        if (!config('filesystems.aster_cloud')) {
            $stored = $file->storeAs($dir, $name, 'public');
            if ($stored === false) {
                throw new \RuntimeException('Penyimpanan file lokal gagal.');
            }
            return $stored;
        }

        $path = $dir.'/'.$name;
        $private = in_array($dir, ['documents/projects', 'expenses'], true);
        if (!$private && !self::image($path)) {
            throw ValidationException::withMessages(['file' => 'Format atau folder gambar tidak didukung.']);
        }
        self::client()->putObject(self::object($path) + [
            'SourceFile' => $file->getRealPath(),
            'ContentType' => $private ? 'application/octet-stream' : ($file->getMimeType() ?: 'application/octet-stream'),
            'IfNoneMatch' => '*',
        ]);
        return $path;
    }

    public static function image(string $path): bool
    {
        return preg_match('~^(?:branding|posts|testimonials|portfolios(?:/gallery)?|services|uploads)/[A-Za-z0-9_-][A-Za-z0-9_.-]*\.(?:png|jpe?g|webp|gif|ico|avif|svg)$~iD', $path) === 1;
    }
}
