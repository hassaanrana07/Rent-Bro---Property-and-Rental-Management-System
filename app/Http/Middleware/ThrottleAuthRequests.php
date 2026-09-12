<?php

namespace App\Http\Middleware;

use App\Services\AuthRateLimiter;
use Closure;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Symfony\Component\HttpFoundation\Response;

class ThrottleAuthRequests
{
    public function __construct(
        protected AuthRateLimiter $limiter
    ) {}

    /**
     * Handle an incoming authentication request.
     *
     * @param  Closure(Request): (Response)  $next
     *
     * @throws ThrottleRequestsException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = (string) $request->ip();
        $account = $this->limiter->resolveAccount($request);

        // 1. Immediate Pre-check: Is this client or target account currently in an active cooldown?
        if ($this->limiter->isBlocked($ip, $account)) {
            $retryAfter = $this->limiter->getRemainingBackoff($ip, $account);

            return $this->buildThrottledResponse($request, $retryAfter);
        }

        $wasAuthenticated = Auth::guard('web')->check() || Auth::guard('admin')->check();

        // 2. Execute downstream authentication handler
        $response = $next($request);

        $isAuthenticatedNow = Auth::guard('web')->check() || Auth::guard('admin')->check();

        // 3. Post-execution evaluation
        $isFailed = $this->isFailedAttempt($request, $response, $wasAuthenticated, $isAuthenticatedNow);

        if ($isFailed) {
            $result = $this->limiter->recordFailure($ip, $account);

            // Add standard rate limit headers to the response
            $response->headers->set('X-RateLimit-Strikes-IP', (string) $result['ip_strikes']);
            if ($account !== null) {
                $response->headers->set('X-RateLimit-Strikes-Account', (string) $result['account_strikes']);
            }
        } else {
            // Successful authentication, registration, or password reset clears strike counters
            $this->limiter->clear($ip, $account);
        }

        return $response;
    }

    /**
     * Determine whether the authentication attempt failed.
     */
    protected function isFailedAttempt(Request $request, Response $response, bool $wasAuthenticated, bool $isAuthenticatedNow): bool
    {
        // If the route was a login route and the user did not authenticate
        if (str_contains($request->path(), 'login')) {
            return ! $isAuthenticatedNow;
        }

        // If HTTP status indicates an error (4xx, 5xx)
        if ($response->getStatusCode() >= 400) {
            return true;
        }

        // If redirected back with session errors (e.g. invalid PIN or failed validation)
        if ($request->hasSession() && $request->session()->has('errors')) {
            return true;
        }

        return false;
    }

    /**
     * Build the HTTP 429 response for throttled clients.
     *
     * @throws ThrottleRequestsException
     */
    protected function buildThrottledResponse(Request $request, int $retryAfter): Response
    {
        $message = "Too many authentication attempts. Please try again in {$retryAfter} seconds.";
        $headers = [
            'Retry-After' => (string) $retryAfter,
            'X-RateLimit-Reset' => (string) (time() + $retryAfter),
        ];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => $message,
                'retry_after' => $retryAfter,
            ], 429, $headers);
        }

        if ($request->hasSession()) {
            $field = $request->has('email') ? 'email' : 'login';
            $errorBag = new ViewErrorBag;
            $errorBag->put('default', new MessageBag([$field => $message]));
            $request->session()->flash('errors', $errorBag);
        }

        throw new ThrottleRequestsException($message, null, $headers);
    }
}
