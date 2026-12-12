<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            return;
        }

        $request = request();

        // Parse RFC 7239 Forwarded header if present (use first entry)
        $forwardedParts = [];
        if ($forwardedHeader = $request->header('Forwarded')) {
            $segments = explode(';', explode(',', $forwardedHeader)[0]);
            foreach ($segments as $segment) {
                [$key, $value] = array_pad(explode('=', trim($segment), 2), 2, null);
                if ($key && $value) {
                    $forwardedParts[strtolower($key)] = trim($value, '"');
                }
            }
        }

        // Prefer forwarded values when behind a proxy/tunnel
        $scheme = $request->header('X-Forwarded-Proto', $forwardedParts['proto'] ?? $request->getScheme());
        $forwardedHost = $request->header('X-Forwarded-Host', $forwardedParts['host'] ?? null);
        $host = $forwardedHost ? trim(explode(',', $forwardedHost)[0]) : $request->getHost();

        // Prefer explicit forwarded port, otherwise derive from host or request
        $port = $request->header('X-Forwarded-Port', $forwardedParts['port'] ?? $request->getPort());
        if (! $port && Str::contains($host, ':')) {
            $port = parse_url('scheme://' . $host, PHP_URL_PORT);
        }

        if ($host) {
            // If forwarded host already includes a port, respect it
            $hostHasPort = Str::contains($host, ':');
            $needsPort = $port && ! in_array((int) $port, [80, 443], true) && ! $hostHasPort;
            $hostWithPort = $needsPort ? $host . ':' . $port : $host;
            $root = $scheme . '://' . $hostWithPort;

            URL::forceRootUrl($root);
            config(['app.url' => $root]);

            if ($scheme === 'https' || $request->isSecure()) {
                URL::forceScheme('https');
            }
        }
    }
}
