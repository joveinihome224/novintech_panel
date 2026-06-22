<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Class TableException
 *
 * Custom exception used by the PanelBuilder table service.
 *
 * This exception provides:
 * - A developer message (the main exception message)
 * - A user-friendly message that can safely be shown in UI
 * - Configurable log level
 * - Additional context data for logs
 * - Optional recovery suggestions
 * - Retry hints for transient failures
 *
 * Typical usage:
 *
 * throw TableException::make('Database timeout')
 *     ->withUserMessage('Unable to load table data right now.')
 *     ->withSuggestion('Please refresh the page and try again.')
 *     ->withRetry(true);
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Exceptions
 */
class TableException extends Exception
{
    /**
     * Message that can safely be displayed to the end user.
     *
     * @var string
     */
    protected string $userMessage;

    /**
     * Laravel log level used when logging the exception.
     *
     * Example values: error, warning, critical, info
     *
     * @var string
     */
    protected string $logLevel = 'error';

    /**
     * Additional contextual information to include in logs.
     *
     * @var array<string, mixed>
     */
    protected array $context = [];

    /**
     * Optional suggestion for resolving the issue.
     *
     * Can be shown to developers or users depending on UI design.
     *
     * @var string|null
     */
    protected ?string $suggestion = null;

    /**
     * Indicates whether retrying the operation might succeed.
     *
     * Useful for transient failures such as network/database timeouts.
     *
     * @var bool
     */
    protected bool $shouldRetry = false;

    /**
     * Create a new TableException instance.
     *
     * @param string $message Developer-facing message.
     * @param string|null $userMessage Optional user-friendly message.
     * @return static
     */
    public static function make(string $message, ?string $userMessage = null): self
    {
        $instance = new static($message);

        $instance->userMessage = $userMessage
            ?? 'An error occurred in the system. Please try again.';

        return $instance;
    }

    /**
     * Set the message intended for end users.
     *
     * @param string $message
     * @return $this
     */
    public function withUserMessage(string $message): self
    {
        $this->userMessage = $message;
        return $this;
    }

    /**
     * Set the Laravel log level for this exception.
     *
     * @param string $level
     * @return $this
     */
    public function withLogLevel(string $level): self
    {
        $this->logLevel = $level;
        return $this;
    }

    /**
     * Attach contextual data to the exception log.
     *
     * @param array<string, mixed> $context
     * @return $this
     */
    public function withContext(array $context): self
    {
        $this->context = $context;
        return $this;
    }

    /**
     * Provide a suggestion that may help resolve the issue.
     *
     * @param string $suggestion
     * @return $this
     */
    public function withSuggestion(string $suggestion): self
    {
        $this->suggestion = $suggestion;
        return $this;
    }

    /**
     * Mark whether retrying the operation is recommended.
     *
     * @param bool $shouldRetry
     * @return $this
     */
    public function withRetry(bool $shouldRetry = true): self
    {
        $this->shouldRetry = $shouldRetry;
        return $this;
    }

    /**
     * Get the user-facing message.
     *
     * @return string
     */
    public function getUserMessage(): string
    {
        return $this->userMessage;
    }

    /**
     * Get the configured log level.
     *
     * @return string
     */
    public function getLogLevel(): string
    {
        return $this->logLevel;
    }

    /**
     * Get additional logging context.
     *
     * @return array<string, mixed>
     */
    public function getContext(): array
    {
        return $this->context;
    }

    /**
     * Get the optional resolution suggestion.
     *
     * @return string|null
     */
    public function getSuggestion(): ?string
    {
        return $this->suggestion;
    }

    /**
     * Determine whether retrying the operation is recommended.
     *
     * @return bool
     */
    public function shouldRetry(): bool
    {
        return $this->shouldRetry;
    }

    /**
     * Log the exception using the configured log level.
     *
     * This method automatically includes useful debugging information
     * such as file, line number, exception class, and context data.
     *
     * @return void
     */
    public function log(): void
    {
        Log::{$this->logLevel}(
            $this->getMessage(),
            array_merge([
                'exception' => get_class($this),
                'file' => $this->getFile(),
                'line' => $this->getLine(),
                'user_message' => $this->userMessage,
            ], $this->context)
        );
    }
}
