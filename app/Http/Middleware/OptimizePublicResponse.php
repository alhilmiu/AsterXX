<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OptimizePublicResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        if ($response instanceof BinaryFileResponse || $response instanceof StreamedResponse) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        $isCompressible = str_contains($contentType, 'text/html')
            || str_contains($contentType, 'application/xml')
            || str_contains($contentType, 'text/plain');

        if (!$isCompressible) {
            return $response;
        }

        $response->headers->set('Vary', 'Accept-Encoding');

        $acceptEncoding = (string) $request->header('Accept-Encoding', '');
        if (
            function_exists('gzencode')
            && str_contains($acceptEncoding, 'gzip')
            && !$response->headers->has('Content-Encoding')
        ) {
            $content = $response->getContent();
            if ($content !== false && strlen($content) > 1024) {
                $compressed = gzencode($content, 6);
                if ($compressed !== false) {
                    $response->setContent($compressed);
                    $response->headers->set('Content-Encoding', 'gzip');
                    $response->headers->set('Content-Length', (string) strlen($compressed));
                }
            }
        }

        return $response;
    }
}
