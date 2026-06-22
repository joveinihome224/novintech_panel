<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Security;

/**
 * Class InputSanitizer
 *
 * Responsible for sanitizing and normalizing user-provided input
 * used in table operations such as search, filters, sorting,
 * pagination, and output rendering.
 *
 * Security protections include:
 * - XSS prevention
 * - Control character removal
 * - Input length limiting (DoS mitigation)
 * - SQL wildcard escaping for LIKE queries
 * - Safe normalization of numeric and boolean values
 *
 * This class is designed to ensure that all user input entering
 * the table builder pipeline is validated and sanitized consistently.
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\TableBuilder\Security
 */
class InputSanitizer
{
    /**
     * Maximum allowed length for search queries.
     *
     * @var int
     */
    protected int $maxSearchLength = 100;

    /**
     * Maximum allowed length for filter values.
     *
     * @var int
     */
    protected int $maxFilterValueLength = 255;

    /**
     * Allowed HTML tags when sanitizing output.
     *
     * If empty, all HTML will be escaped.
     *
     * Example:
     * '<b><strong><i>'
     *
     * @var string
     */
    protected string $allowedHtmlTags = '';

    /**
     * Set the maximum allowed search length.
     *
     * @param int $length
     * @return $this
     */
    public function setMaxSearchLength(int $length): self
    {
        $this->maxSearchLength = $length;
        return $this;
    }

    /**
     * Define which HTML tags are allowed in output.
     *
     * Example:
     * '<b><strong><i><a>'
     *
     * @param string $tags
     * @return $this
     */
    public function setAllowedHtmlTags(string $tags): self
    {
        $this->allowedHtmlTags = $tags;
        return $this;
    }

    /**
     * Sanitize a search query string.
     *
     * Operations performed:
     * - Trim whitespace
     * - Limit length
     * - Remove HTML tags
     * - Remove control characters
     *
     * @param string $search
     * @return string
     */
    public function sanitizeSearch(string $search): string
    {
        $search = trim($search);

        // Limit maximum search length
        $search = mb_substr($search, 0, $this->maxSearchLength);

        // Remove HTML tags
        $search = strip_tags($search);

        // Remove control characters
        $search = preg_replace('/[\x00-\x1F\x7F]/u', '', $search);

        return $search;
    }

    /**
     * Sanitize filter values used in query conditions.
     *
     * Supports scalar values and arrays (e.g., for "IN" queries).
     * Automatically normalizes:
     * - integers
     * - floats
     * - booleans
     *
     * Escapes wildcard characters when using LIKE queries.
     *
     * @param mixed $value
     * @param string $operator
     * @return mixed
     */
    public function sanitizeFilterValue(mixed $value, string $operator = '='): mixed
    {
        if ($value === null) {
            return null;
        }

        // Recursively sanitize array values
        if (is_array($value)) {
            return array_map(function ($item) use ($operator) {
                return $this->sanitizeFilterValue($item, $operator);
            }, $value);
        }

        $stringValue = (string) $value;

        // Limit input length
        $stringValue = mb_substr($stringValue, 0, $this->maxFilterValueLength);

        // Remove HTML tags
        $stringValue = strip_tags($stringValue);

        // Escape SQL wildcard characters for LIKE queries
        if (strtolower($operator) === 'like') {
            $stringValue = addcslashes($stringValue, '%_');
        }

        // Normalize integers
        if (is_numeric($stringValue) && !str_contains($stringValue, '.')) {
            return (int) $stringValue;
        }

        // Normalize floats
        if (is_numeric($stringValue) && str_contains($stringValue, '.')) {
            return (float) $stringValue;
        }

        // Normalize boolean values
        if ($stringValue === 'true' || $stringValue === 'false') {
            return filter_var($stringValue, FILTER_VALIDATE_BOOLEAN);
        }

        return $stringValue;
    }

    /**
     * Sanitize sorting direction.
     *
     * Only "asc" and "desc" are allowed.
     * Defaults to "asc" if an invalid value is provided.
     *
     * @param string $direction
     * @return string
     */
    public function sanitizeDirection(string $direction): string
    {
        $direction = strtolower(trim($direction));

        return in_array($direction, ['asc', 'desc'])
            ? $direction
            : 'asc';
    }

    /**
     * Sanitize the per-page pagination value.
     *
     * Ensures the value is within an allowed set
     * and does not exceed the maximum allowed limit.
     *
     * @param int $perPage
     * @param int $maxPerPage
     * @return int
     */
    public function sanitizePerPage(int $perPage, int $maxPerPage = 100): int
    {
        $allowed = [15, 25, 50, 100];

        if (in_array($perPage, $allowed) && $perPage <= $maxPerPage) {
            return $perPage;
        }

        return 15;
    }

    /**
     * Sanitize pagination page number.
     *
     * Ensures the page number is always >= 1.
     *
     * @param int $page
     * @return int
     */
    public function sanitizePage(int $page): int
    {
        return max(1, $page);
    }

    /**
     * Sanitize output values before rendering in UI.
     *
     * If allowed HTML tags are configured, only those tags
     * will be preserved. Otherwise, the output will be escaped.
     *
     * @param mixed $value
     * @return string
     */
    public function sanitizeOutput(mixed $value): string
    {
        if ($value === null) {
            return '-';
        }

        $stringValue = (string) $value;

        if ($this->allowedHtmlTags) {
            return strip_tags($stringValue, $this->allowedHtmlTags);
        }

        return e($stringValue);
    }
}
