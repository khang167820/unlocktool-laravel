<?php

namespace App\Http\Middleware;

use App\Services\SeoAnalyzerService;
use App\Support\CanonicalUrl;
use Closure;
use Illuminate\Http\Request;

class SeoRedirect
{
    /**
     * Handle incoming request — canonicalize /public/* SEO paths & check 301/302 redirects.
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethodSafe()) {
            $rawUri = (string) $request->getRequestUri();
            if (preg_match('#^/public(?:/index\.php)?(/.*)?$#i', $rawUri, $m)) {
                $rest = $m[1] ?? '/';
                $pathOnly = parse_url($rest, PHP_URL_PATH) ?: '/';
                $isInternalBypass = preg_match(
                    '#^/(?:admin|api|webhook|cron|cc-unlock2026|migrate-unlock2026|fix-active-rentals)(?:/|$)#i',
                    $pathOnly
                );

                if (! $isInternalBypass) {
                    $query = $request->getQueryString();
                    $target = CanonicalUrl::to($pathOnly === '' ? '/' : $pathOnly);
                    if ($query) {
                        $target .= '?' . $query;
                    }

                    return redirect()->to($target, 301);
                }
            }
        }

        $path = '/' . ltrim($request->path(), '/');

        $redirect = SeoAnalyzerService::processRedirect($path);

        if ($redirect) {
            $toUrl = $redirect['to_url'];

            // Make relative URLs absolute
            if (strpos($toUrl, 'http') !== 0) {
                $toUrl = CanonicalUrl::to($toUrl);
            }

            return redirect($toUrl, $redirect['status_code']);
        }

        return $next($request);
    }
}
