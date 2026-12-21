<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Expense;
use App\Models\Project;
use App\Support\AsterMedia;
use Aws\S3\Exception\S3Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class AsterMediaController extends Controller
{
    public function __invoke(Request $request, string $path): Response
    {
        abort_unless(config('filesystems.aster_cloud'), 404);
        $private = true;
        if (str_starts_with($path, 'documents/projects/')) {
            abort_unless($request->user()?->is_active && $request->user()->can('view projects'), 403);
            $doc = Document::where('attachable_type', 'project')->where('path', $path)->firstOrFail();
            abort_unless($doc->path === $path && Project::whereKey($doc->attachable_id)->exists(), 404);
        } elseif (str_starts_with($path, 'expenses/')) {
            abort_unless($request->user()?->is_active && $request->user()->can('view expenses'), 403);
            $expense = Expense::whereHas('proofMedia', fn ($q) => $q->where('path', $path))->firstOrFail();
            abort_unless($expense->proofMedia?->path === $path, 404);
        } else {
            abort_unless(AsterMedia::image($path), 404);
            $private = false;
        }

        $params = AsterMedia::object($path);
        $client = AsterMedia::client();
        if ($private) {
            // Direct download keeps files up to the application's 10 MB limit out of the HTTP response body.
            $cmd = $client->getCommand('GetObject', $params + [
                'ResponseContentDisposition' => 'attachment; filename="'.basename($path).'"',
                'ResponseContentType' => 'application/octet-stream',
                'ResponseCacheControl' => 'private, no-store',
            ]);
            $link = $client->createPresignedRequest($cmd, '+60 seconds');
            return redirect()->away((string) $link->getUri(), 302, [
                'Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer',
            ]);
        }
        try {
            $obj = $client->getObject($params);
        } catch (S3Exception $e) {
            if ($e->getStatusCode() === 404) {
                abort(404);
            }
            abort(502, 'Media tidak tersedia.');
        }
        $type = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg', 'ico' => 'image/x-icon', 'svg' => 'image/svg+xml',
            'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp', 'avif' => 'image/avif',
            default => abort(404)
        };
        return response()->stream(static function () use ($obj) {
            $body = $obj['Body'];
            while (!$body->eof()) {
                echo $body->read(65536);
            }
        }, 200, [
            'Content-Type' => $type, 'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
            'Cache-Control' => 'private, max-age=300',
        ]);
    }
}
