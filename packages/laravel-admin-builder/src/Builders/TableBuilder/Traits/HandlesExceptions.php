<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Traits;

use NovinTech\AdminBuilder\Builders\TableBuilder\Exceptions\TableException;
use Illuminate\Support\Facades\Log;

/**
 * Trait HandlesExceptions
 *
 * Provides helper methods for safely executing table operations with
 * standardized exception handling, logging, and user feedback.
 *
 * Features:
 * - Automatic logging of exceptions
 * - User-friendly session flash messages for UI feedback
 * - Retry mechanism for transient errors
 * - Optional fallback/default values
 *
 * These helpers simplify error handling across the table builder service
 * and ensure consistent behavior in both API and web responses.
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\TableBuilder\Traits
 */
trait HandlesExceptions
{
    /**
     * Execute a callback and gracefully handle exceptions.
     *
     * If a TableException occurs:
     * - The exception is logged with context.
     * - A user-friendly message is flashed to the session.
     * - JSON requests rethrow the exception.
     *
     * If a generic exception occurs:
     * - It is logged as an error.
     * - A generic error message is shown to the user.
     *
     * @param callable $callback Operation to execute.
     * @param array<string, mixed> $context Additional context for logging.
     *
     * @return mixed|null Returns callback result or null on failure.
     *
     * @throws \Exception Re-thrown for JSON/API requests.
     */
    protected function tryOrFail(callable $callback, array $context = []): mixed
    {
        try {
            return $callback();
        } catch (TableException $e) {

            // Attach runtime context and log the exception
            $e->withContext($context)->log();

            // For API requests, propagate the exception
            if (request()->wantsJson()) {
                throw $e;
            }

            // Flash user-friendly error messages for UI
            session()->flash('table_error', $e->getUserMessage());

            if ($e->getSuggestion()) {
                session()->flash('table_suggestion', $e->getSuggestion());
            }

            return null;

        } catch (\Exception $e) {

            // Log unexpected exceptions
            Log::error($e->getMessage(), array_merge($context, [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]));

            // API requests should receive the original exception
            if (request()->wantsJson()) {
                throw $e;
            }

            // Flash generic error message for UI
            session()->flash('table_error', 'An unexpected error occurred.');

            return null;
        }
    }

    /**
     * Execute a callback with retry support.
     *
     * Useful for transient failures such as:
     * - Temporary database issues
     * - Network interruptions
     * - Lock contention
     *
     * Retries are skipped if a TableException explicitly indicates
     * that the operation should not be retried.
     *
     * @param callable $callback Operation to execute.
     * @param int $maxRetries Maximum number of retry attempts.
     * @param int $delay Delay between retries in milliseconds.
     *
     * @return mixed
     *
     * @throws \Exception If all retry attempts fail.
     */
    protected function tryWithRetry(callable $callback, int $maxRetries = 3, int $delay = 100): mixed
    {
        $attempts = 0;
        $lastException = null;

        while ($attempts < $maxRetries) {
            try {
                return $callback();
            } catch (\Exception $e) {

                $lastException = $e;
                $attempts++;

                // If retry is not allowed, immediately rethrow
                if ($e instanceof TableException && !$e->shouldRetry()) {
                    throw $e;
                }

                // Stop retrying if max attempts reached
                if ($attempts >= $maxRetries) {
                    throw $e;
                }

                // Exponential-like backoff delay
                usleep($delay * 1000 * $attempts);
            }
        }

        throw $lastException ?? new \Exception('Maximum retry attempts reached');
    }

    /**
     * Execute a callback and return a default value on failure.
     *
     * Useful for non-critical operations where failure should not
     * interrupt the main workflow.
     *
     * Example:
     * - Optional metadata loading
     * - Non-essential UI calculations
     *
     * @param callable $callback Operation to execute.
     * @param mixed $default Default value returned on failure.
     * @param array<string, mixed> $context Additional logging context.
     *
     * @return mixed
     */
    protected function tryOrDefault(callable $callback, mixed $default = null, array $context = []): mixed
    {
        try {
            return $callback();
        } catch (\Exception $e) {

            // Log the issue as a warning since it is non-critical
            Log::warning($e->getMessage(), $context);

            return $default;
        }
    }
}
