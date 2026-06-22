<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Columns;

use Carbon\Carbon;

/**
 * Class DateColumn
 *
 * Displays a formatted date/time value in a table column.
 *
 * This column automatically parses the value using Carbon and
 * allows formatting, timezone conversion, and human-readable
 * date differences.
 *
 * Features:
 * - Custom date format
 * - Timezone conversion
 * - "Diff for humans" support (e.g. "2 hours ago")
 * - Custom placeholder for empty values
 *
 * Example:
 *
 * DateColumn::make('created_at')
 *     ->label('Created')
 *     ->format('Y-m-d')
 *     ->timezone('UTC');
 *
 * DateColumn::make('updated_at')
 *     ->diffForHumans();
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Columns
 */
class DateColumn extends Column
{
    /**
     * Date format used when rendering the value.
     *
     * @var string
     */
    protected string $format = 'Y-m-d H:i';

    /**
     * Placeholder text when the value is empty or invalid.
     *
     * @var string
     */
    protected string $emptyText = '-';

    /**
     * Optional timezone applied before formatting.
     *
     * @var string|null
     */
    protected ?string $timezone = null;

    /**
     * Whether the date should be rendered using
     * Carbon's diffForHumans() method.
     *
     * @var bool
     */
    protected bool $diffForHumans = false;

    /** Set the date output format */
    public function format(string $format): self
    {
        $this->format = $format;
        return $this;
    }

    /** Set placeholder text for empty values */
    public function emptyText(string $text): self
    {
        $this->emptyText = $text;
        return $this;
    }

    /** Apply a timezone before rendering */
    public function timezone(string $timezone): self
    {
        $this->timezone = $timezone;
        return $this;
    }

    /** Display only the date (Y-m-d) */
    public function showDate(): self
    {
        $this->format = 'Y-m-d';
        return $this;
    }

    /** Display only the time (H:i) */
    public function showTime(): self
    {
        $this->format = 'H:i';
        return $this;
    }

    /** Enable or disable human-readable date differences */
    public function diffForHumans(bool $enabled = true): self
    {
        $this->diffForHumans = $enabled;
        return $this;
    }

    /**
     * Render the formatted date value.
     *
     * @param mixed $row
     * @return string
     */
    public function render($row): string
    {
        $value = $this->getValue($row);

        // Return placeholder if value is empty
        if (!$value) {
            return $this->emptyText;
        }

        try {
            // Ensure value is a Carbon instance
            $date = $value instanceof Carbon
                ? $value
                : Carbon::parse($value);

            // Apply timezone if configured
            if ($this->timezone) {
                $date = $date->timezone($this->timezone);
            }

            // Show human readable difference if enabled
            if ($this->diffForHumans) {
                return $date->diffForHumans();
            }

            return $date->format($this->format);

        } catch (\Exception $e) {
            // Fallback if parsing fails
            return $this->emptyText;
        }
    }
}
