<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Columns;

/**
 * Class ImageColumn
 *
 * Displays an image thumbnail inside a table cell.
 *
 * This column supports:
 * - Custom image sizes
 * - Disk-based or absolute URLs
 * - Default fallback image
 * - Rounded or circular images
 * - Optional link wrapping
 * - Lazy loading
 *
 * Example:
 *
 * ImageColumn::make('avatar')
 *     ->size(60)
 *     ->rounded()
 *     ->default('/images/default-avatar.png');
 *
 * ImageColumn::make('thumbnail')
 *     ->size(80, 60)
 *     ->link(fn ($row) => route('posts.show', $row->id), true);
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Columns
 */
class ImageColumn extends Column
{
    /**
     * Image width in pixels.
     *
     * @var int
     */
    protected int $width = 50;

    /**
     * Image height in pixels.
     *
     * @var int
     */
    protected int $height = 50;

    /**
     * Storage disk name.
     *
     * Used to resolve storage paths.
     *
     * @var string
     */
    protected string $disk = 'public';

    /**
     * Default image URL used when the value is empty.
     *
     * @var string|null
     */
    protected ?string $defaultImage = null;

    /**
     * CSS classes applied to the <img> element.
     *
     * @var string
     */
    protected string $imageClass = 'rounded-md';

    /**
     * Alternative text for accessibility.
     *
     * @var string|null
     */
    protected ?string $alt = null;

    /**
     * Optional link URL or callback wrapping the image.
     *
     * Can be a string URL or Closure($row).
     *
     * @var mixed
     */
    protected $link = null;

    /**
     * Whether the link should open in a new tab.
     *
     * @var bool
     */
    protected bool $linkTargetBlank = false;

    /**
     * Set the image size.
     *
     * @param int $width
     * @param int|null $height
     */
    public function size(int $width, ?int $height = null): self
    {
        $this->width = $width;
        $this->height = $height ?? $width;

        return $this;
    }

    /** Set storage disk */
    public function disk(string $disk): self
    {
        $this->disk = $disk;

        return $this;
    }

    /** Set default fallback image */
    public function default(string $url): self
    {
        $this->defaultImage = $url;

        return $this;
    }

    /** Display the image as a circular avatar */
    public function rounded(): self
    {
        $this->imageClass = 'rounded-full';

        return $this;
    }

    /** Set alternative text */
    public function alt(string $alt): self
    {
        $this->alt = $alt;

        return $this;
    }

    /**
     * Wrap the image with a link.
     *
     * @param string|\Closure $url
     * @param bool $targetBlank
     */
    public function link($url, bool $targetBlank = false): self
    {
        $this->link = $url;
        $this->linkTargetBlank = $targetBlank;

        return $this;
    }

    /**
     * Resolve the final image URL.
     *
     * Handles:
     * - Absolute URLs
     * - Storage disk paths
     *
     * @param string $path
     */
    protected function getImageUrl(string $path): string
    {
        // If already a full URL
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        // Resolve public disk path
        if ($this->disk === 'public') {
            return asset('storage/' . ltrim($path, '/'));
        }

        return $path;
    }

    /**
     * Render the image column.
     *
     * @param mixed $row
     * @return string
     */
    public function render($row): string
    {
        $value = $this->getValue($row);

        // Use default image if value is empty
        if (!$value && $this->defaultImage) {
            $value = $this->defaultImage;
        }

        if (!$value) {
            return '-';
        }

        $url = $this->getImageUrl($value);

        $alt = $this->alt ?? 'Image';

        $style = "width: {$this->width}px; height: {$this->height}px; object-fit: cover;";

        $imgHtml = "<img src=\"{$url}\" alt=\"{$alt}\" class=\"{$this->imageClass}\" style=\"{$style}\" loading=\"lazy\">";

        // Wrap image with link if configured
        if ($this->link) {
            $linkUrl = $this->link instanceof \Closure
                ? call_user_func($this->link, $row)
                : $this->link;

            $target = $this->linkTargetBlank ? 'target="_blank"' : '';

            return "<a href=\"{$linkUrl}\" {$target}>{$imgHtml}</a>";
        }

        return $imgHtml;
    }
}
