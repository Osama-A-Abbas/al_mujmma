<?php

namespace App\Services;


use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class RateLimiterService 
{
    /**
     * The maximum number of attempts allowed.
     *
     * @var int
     */
    protected $maxAttempts;

    /**
     * The time window (in minutes) for the rate limit.
     *
     * @var int
     */
    protected $decayMinutes;

    /**
     * Constructor to initialize rate limiter parameters.
     *
     * @param int $maxAttempts
     * @param int $decayMinutes
     */
    public function __construct(int $maxAttempts = 2, int $decayMinutes = 1)
    {
        $this->maxAttempts = $maxAttempts;
        $this->decayMinutes = $decayMinutes;
    }

    /**
     * Check if the user has exceeded the rate limit.
     *
     * @param string $key
     * @return bool
     */
    public function tooManyAttempts(string $key): bool
    {
        $cacheKey = $this->getCacheKey($key);
        $attempts = Cache::get($cacheKey, 0);

        return $attempts >= $this->maxAttempts;
    }

    /**
     * Increment the number of attempts for the user.
     *
     * @param string $key
     * @return void
     */
    public function incrementAttempts(string $key): void
    {
        $cacheKey = $this->getCacheKey($key);
        $cacheTime = Carbon::now()->addMinutes($this->decayMinutes);

        Cache::put($cacheKey, Cache::get($cacheKey, 0) + 1, $cacheTime);
    }

    /**
     * Get the time until the rate limit resets.
     *
     * @param string $key
     * @return string
     */
    public function retryAfter(string $key): string
    {
        $cacheKey = $this->getCacheKey($key);
        $attempts = Cache::get($cacheKey, 0);

        if ($attempts >= $this->maxAttempts) {
            $resetTime = Cache::get($cacheKey.'_expires_at');
            return $resetTime ? $resetTime->diffForHumans() : 'N/A';
        }

        return 'N/A';
    }

    /**
     * Get the cache key for the given user.
     *
     * @param string $key
     * @return string
     */
    protected function getCacheKey(string $key): string
    {
        return 'rate_limited:' . md5($key);
    }
}
