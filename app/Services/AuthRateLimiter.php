<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AuthRateLimiter
{
    /**
     * Cache key prefixes for strike counters and backoff cooldown locks.
     */
    protected const PREFIX_IP_STRIKES = 'auth_rl:strikes:ip:';

    protected const PREFIX_IP_LOCK = 'auth_rl:lock:ip:';

    protected const PREFIX_ACCOUNT_STRIKES = 'auth_rl:strikes:acc:';

    protected const PREFIX_ACCOUNT_LOCK = 'auth_rl:lock:acc:';

    /**
     * Resolve the target account identifier from an incoming request.
     */
    public function resolveAccount(Request $request): ?string
    {
        $identifier = $request->input('email')
            ?? $request->input('login')
            ?? $request->input('phone');

        if (! is_string($identifier) || trim($identifier) === '') {
            return null;
        }

        return Str::lower(trim($identifier));
    }

    /**
     * Determine if either the IP or the account is currently in an active cooldown window.
     */
    public function isBlocked(string $ip, ?string $account = null): bool
    {
        return $this->getRemainingBackoff($ip, $account) > 0;
    }

    /**
     * Get the remaining cooldown backoff delay in seconds for the IP and account.
     */
    public function getRemainingBackoff(string $ip, ?string $account = null): int
    {
        $now = time();
        $ipLockUntil = (int) Cache::get($this->ipLockKey($ip), 0);
        $accountLockUntil = $account ? (int) Cache::get($this->accountLockKey($account), 0) : 0;

        $ipDelay = max(0, $ipLockUntil - $now);
        $accountDelay = max(0, $accountLockUntil - $now);

        return max($ipDelay, $accountDelay);
    }

    /**
     * Record a failed authentication strike and compute exponential backoff if threshold is reached.
     *
     * @return array{ip_strikes: int, account_strikes: int, backoff_seconds: int}
     */
    public function recordFailure(string $ip, ?string $account = null): array
    {
        $decaySeconds = (int) config('rate_limiting.auth.decay_minutes', 30) * 60;
        $ipThreshold = (int) config('rate_limiting.auth.ip_max_attempts', 10);
        $accountThreshold = (int) config('rate_limiting.auth.account_max_attempts', 5);
        $baseDelay = (int) config('rate_limiting.auth.base_delay_seconds', 15);
        $maxDelay = (int) config('rate_limiting.auth.max_delay_seconds', 900);
        $factor = (float) config('rate_limiting.auth.exponential_factor', 2.0);

        // 1. Increment and persist IP strike counter
        $ipStrikes = $this->incrementCounter($this->ipStrikesKey($ip), $decaySeconds);

        // 2. Increment and persist Account strike counter (if provided)
        $accountStrikes = 0;
        if ($account !== null && $account !== '') {
            $accountStrikes = $this->incrementCounter($this->accountStrikesKey($account), $decaySeconds);
        }

        $now = time();

        // 3. Evaluate IP exponential backoff
        if ($ipStrikes >= $ipThreshold) {
            $exponent = $ipStrikes - $ipThreshold;
            $delay = (int) min($maxDelay, round($baseDelay * pow($factor, $exponent)));
            Cache::put($this->ipLockKey($ip), $now + $delay, $delay);
        }

        // 4. Evaluate Account exponential backoff
        if ($account !== null && $accountStrikes >= $accountThreshold) {
            $exponent = $accountStrikes - $accountThreshold;
            $delay = (int) min($maxDelay, round($baseDelay * pow($factor, $exponent)));
            Cache::put($this->accountLockKey($account), $now + $delay, $delay);
        }

        return [
            'ip_strikes' => $ipStrikes,
            'account_strikes' => $accountStrikes,
            'backoff_seconds' => $this->getRemainingBackoff($ip, $account),
        ];
    }

    /**
     * Clear all strikes and cooldown locks for the given IP and account upon successful authentication.
     */
    public function clear(string $ip, ?string $account = null): void
    {
        Cache::forget($this->ipStrikesKey($ip));
        Cache::forget($this->ipLockKey($ip));

        if ($account !== null && $account !== '') {
            Cache::forget($this->accountStrikesKey($account));
            Cache::forget($this->accountLockKey($account));
        }
    }

    /**
     * Clear strikes and cooldown locks directly from an incoming HTTP Request.
     */
    public function clearRequest(Request $request): void
    {
        $this->clear($request->ip(), $this->resolveAccount($request));
    }

    /**
     * Retrieve the current strike counters for debugging and reporting.
     *
     * @return array{ip: int, account: int}
     */
    public function getStrikes(string $ip, ?string $account = null): array
    {
        return [
            'ip' => (int) Cache::get($this->ipStrikesKey($ip), 0),
            'account' => $account ? (int) Cache::get($this->accountStrikesKey($account), 0) : 0,
        ];
    }

    /**
     * Safely increment a cache counter while guaranteeing a decay TTL.
     */
    protected function incrementCounter(string $key, int $ttl): int
    {
        if (! Cache::has($key)) {
            Cache::put($key, 1, $ttl);

            return 1;
        }

        $val = Cache::increment($key);

        return (int) $val;
    }

    protected function ipStrikesKey(string $ip): string
    {
        return self::PREFIX_IP_STRIKES.md5($ip);
    }

    protected function ipLockKey(string $ip): string
    {
        return self::PREFIX_IP_LOCK.md5($ip);
    }

    protected function accountStrikesKey(string $account): string
    {
        return self::PREFIX_ACCOUNT_STRIKES.md5(Str::lower(trim($account)));
    }

    protected function accountLockKey(string $account): string
    {
        return self::PREFIX_ACCOUNT_LOCK.md5(Str::lower(trim($account)));
    }
}
