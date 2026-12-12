<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class ForceHostScheme
{
    public function handle(Request $request, Closure $next)
    {
        // Skip console-only contexts (migrations, queues, etc.)
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return $next($request);
        }

        // Parse Forwarded header (RFC 7239) to respect original proto/host/port from proxies
        $forwarded = $request->header('Forwarded');
        $proto = $request->header('X-Forwarded-Proto') ?: $request->server('HTTP_X_FORWARDED_PROTO');
        $hostHeader = $request->header('X-Forwarded-Host') ?: $request->server('HTTP_X_FORWARDED_HOST');
        $portHeader = $request->header('X-Forwarded-Port') ?: $request->server('HTTP_X_FORWARDED_PORT');

        if ($forwarded) {
            foreach (explode(',', $forwarded) as $part) {
                [$name, $value] = array_map('trim', explode('=', $part, 2) + [null, null]);
                $value = $value ? trim($value, '"') : null;

                if ($name === 'proto' && $value) {
                    $proto = $value;
                }

                if ($name === 'host' && $value) {
                    $hostHeader = $value;
                }
            }
        }

        $scheme = $proto ?: ($request->isSecure() ? 'https' : $request->getScheme());
        $hostWithPort = $hostHeader ?: $request->getHttpHost();
        $port = $portHeader ?: $request->header('X-Forwarded-Port');

        // Normalize host: strip port if duplicated and add forwarded port when missing
        if ($port && ! str_contains($hostWithPort, ':')) {
            $hostWithPort = sprintf('%s:%s', $hostWithPort, $port);
        }

        $root = sprintf('%s://%s', $scheme, $hostWithPort);

        URL::forceRootUrl($root);
        config([
            'app.url' => $root,
            'app.asset_url' => $root,
        ]);

        if ($scheme === 'https') {
            URL::forceScheme('https');
        }

        return $next($request);
    }
}
