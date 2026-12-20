<?php

require_once __DIR__ . '/ThemeHelper.php';

use App\Services\ImageService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

if (! function_exists('getImageUrl')) {
    /**
     * Retrieve public URL for an image, with optional on-demand resizing,
     * smart cropping (fit), WebP conversion, and caching.
     *
     * @param string|null $path    Original image path or URL
     * @param int|null    $width   Optional width
     * @param int|null    $height  Optional height
     * @param array       $options Options: ['fit' => bool, 'format' => 'webp', 'quality' => 85, 'optimize' => bool]
     * @return string
     */
    function getImageUrl(?string $path, ?int $width = null, ?int $height = null, array $options = []): string
    {
        // 1. Empty fallback
        if (empty($path)) {
            return ImageService::getFallbackUrl();
        }

        // 2. Direct fast bypass check for remote URLs, videos (mp4, webm, mov, etc.), audios, SVGs, and documents
        if (ImageService::shouldBypass($path)) {
            return ImageService::getBypassUrl($path, $width, $height);
        }

        // 3. If dimensions or optimization requested, delegate to ImageService
        if ($width !== null || $height !== null || !empty($options['optimize'])) {
            if (!empty($options['fit']) && $width && $height) {
                return ImageService::fit($path, $width, $height, $options);
            }

            if (!empty($options['optimize']) && !$width && !$height) {
                return ImageService::optimize($path, $options);
            }

            if ($width !== null) {
                return ImageService::resize($path, $width, $height, $options);
            }
        }

        // 4. Auto-optimize local bitmaps to WebP with two-tier caching (unless explicitly raw)
        if (config('imagecache.auto_optimize', true) && empty($options['raw'])) {
            return ImageService::optimize($path, $options);
        }

        // 5. Default resolution (100% backward-compatible fallback)
        $normalized = ltrim($path, '/');

        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        if (str_starts_with($normalized, 'storage/')) {
            $sub = substr($normalized, 8);
            if (Storage::disk('public')->exists($sub) || file_exists(public_path($normalized))) {
                return asset($normalized);
            }
        }

        if (Storage::disk('public')->exists($normalized) || file_exists(public_path('storage/' . $normalized))) {
            return asset("storage/{$normalized}");
        }

        // Fallback
        return ImageService::getFallbackUrl();
    }
}

if (! function_exists('getMediaUrl')) {
    /**
     * Retrieve public URL for media files (videos, audios, documents, images).
     *
     * @param string|null $path Original media path or URL
     * @return string
     */
    function getMediaUrl(?string $path): string
    {
        return getImageUrl($path);
    }
}

if (! function_exists('getVideoUrl')) {
    /**
     * Retrieve public URL for video files.
     *
     * @param string|null $path Original video path or URL
     * @return string
     */
    function getVideoUrl(?string $path): string
    {
        return getImageUrl($path);
    }
}

if (! function_exists('truncateText')) {
    /**
     * Truncate text to a given length with optional ellipsis.
     *
     * Strips HTML tags and truncates at the last space to avoid cutting words.
     *
     * @param string $text   The text to truncate
     * @param int    $length Maximum length before truncation (default: 100)
     * @param string $suffix Suffix to append when truncated (default: "...")
     * @return string Truncated text
     */
    function truncateText(string $text, int $length = 100, string $suffix = '...'): string
    {
        $text = strip_tags($text);

        if (mb_strlen($text) <= $length) {
            return $text;
        }

        $truncated = mb_substr($text, 0, $length);

        $lastSpace = mb_strrpos($truncated, ' ');
        if ($lastSpace !== false) {
            $truncated = mb_substr($truncated, 0, $lastSpace);
        }

        return $truncated . $suffix;
    }
}

if (! function_exists('formatDate')) {
    /**
     * Format a given date/time into a human-readable string using Carbon.
     *
     * @param  string|\DateTimeInterface|null  $date   The date to format
     * @param  string                          $format Desired format (default: 'd M Y')
     * @return string Formatted date or empty string if invalid
     */
    function formatDate($date, string $format = 'd M Y'): string
    {
        if (empty($date)) {
            return '';
        }

        return Carbon::parse($date)->format($format);
    }
}

if (! function_exists('getImagePath')) {
    /**
     * Get the relative or absolute path for an image.
     *
     * Used primarily for generating cache/resized image URLs.
     *
     * @param string|null $path The stored path or external URL
     * @return string Relative path prefixed with /storage or full URL
     */
    function getImagePath(?string $path): string
    {
        if (empty($path)) {
            return '/themes/default/assets/img/airpro_mask_fb2.png';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        if (
            str_starts_with($normalized, 'themes/') ||
            str_starts_with($normalized, 'assets/') ||
            str_starts_with($normalized, 'images/') ||
            str_starts_with($normalized, 'packages/') ||
            str_starts_with($normalized, 'build/') ||
            str_starts_with($normalized, 'storage/')
        ) {
            return '/' . $normalized;
        }

        return '/storage/' . $normalized;
    }
}

if (! function_exists('getImageCacheUrl')) {
    /**
     * Generate a dynamic image resize/cache URL.
     *
     * Uses a custom route (e.g., /image/{width}/{height}/{format}/{path})
     * to serve resized/cached versions of images.
     *
     * @param string|null $filePath Original image path from database
     * @param int         $width    Desired width in pixels (default: 200)
     * @param int         $height   Desired height in pixels (default: 200)
     * @param string      $format   Output format (default: 'webp')
     * @return string Full URL to the resized image
     */
    function getImageCacheUrl(?string $filePath, int $width = 200, int $height = 200, string $format = 'webp'): string
    {
        if (empty($filePath)) {
            return ImageService::getFallbackUrl();
        }

        if (str_contains($filePath, 'images.unsplash.com')) {
            if (str_contains($filePath, 'w=')) {
                return preg_replace('/w=\d+/', 'w=' . $width, $filePath);
            }
            return $filePath . (str_contains($filePath, '?') ? '&' : '?') . 'w=' . $width;
        }

        // Generate and return direct static cached file URL with zero PHP routing overhead
        return ImageService::fit($filePath, $width, $height, ['format' => $format]);
    }
}

if (! function_exists('getImageSrcset')) {
    /**
     * Generate a responsive srcset attribute string for an image.
     *
     * Produces high-performance WebP images at each target width with zero PHP routing overhead.
     *
     * @param string|null    $filePath Image path or URL
     * @param array          $widths   Target widths in pixels (default: [400, 700, 1000])
     * @param float|int|null $ratio    Height-to-width ratio (default: 1.0 for square crop; or custom float like 0.5625 for 16:9)
     * @param string         $format   Output format ('webp' by default)
     * @return string Space-separated srcset candidate string
     */
    function getImageSrcset(?string $filePath, array $widths = [400, 700, 1000], $ratio = 1.0, string $format = 'webp'): string
    {
        if (empty($filePath)) {
            return '';
        }

        // External URLs or vector SVGs do not need multiple pixel density candidates
        if (str_starts_with($filePath, 'http://') || str_starts_with($filePath, 'https://') || str_ends_with(strtolower($filePath), '.svg')) {
            return '';
        }

        $sources = [];
        foreach ($widths as $w) {
            $w = (int) $w;
            if ($w <= 0) continue;
            $h = $ratio !== null && $ratio > 0 ? (int) round($w * $ratio) : $w;
            $url = getImageCacheUrl($filePath, $w, $h, $format);
            $sources[] = "{$url} {$w}w";
        }

        return implode(', ', $sources);
    }
}

function getLimitedText(?string $text, $char = 100): string
{
    $text = strip_tags($text);

    if (mb_strlen($text) <= $char) {
        return $text;
    }

    $truncated = mb_substr($text, 0, $char);

    $lastSpace = mb_strrpos($truncated, ' ');
    if ($lastSpace !== false) {
        $truncated = mb_substr($truncated, 0, $lastSpace);
    }

    return $truncated . '...';
}


if (! function_exists('isModuleEnabled')) {
    /**
     * Check if a system module is enabled by its key.
     *
     * @param string $moduleKey
     * @return bool
     */
    function isModuleEnabled(string $moduleKey): bool
    {
        static $enabledModules = null;
        if ($enabledModules === null) {
            try {
                $enabledModules = \Illuminate\Support\Facades\Cache::remember('system_enabled_modules', 60, function () {
                    return \App\Models\Module::where('status', 1)->pluck('module_key')->toArray();
                });
            } catch (\Throwable $e) {
                return false;
            }
        }
        return in_array($moduleKey, $enabledModules, true);
    }
}

if (! function_exists('is_module_enabled')) {
    function is_module_enabled(string $moduleKey): bool
    {
        return isModuleEnabled($moduleKey);
    }
}


if (! function_exists('getSection')) {
    /**
     * Retrieve a dynamic CMS section from database by name with caching.
     *
     * @param string $name
     * @param array|null $default
     * @return array|null
     */
    function getSection(string $name, ?array $default = null): ?array
    {
        try {
            return \Illuminate\Support\Facades\Cache::remember("section_{$name}", 86400, function () use ($name, $default) {
                $section = \App\Models\Section::where('name', $name)->first();
                if (!$section) {
                    return $default;
                }
                return is_array($section->data) ? $section->data : json_decode($section->data, true);
            }) ?? $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

if (! function_exists('get_section')) {
    function get_section(string $name, ?array $default = null): ?array
    {
        return getSection($name, $default);
    }
}

if (! function_exists('render_section')) {
    /**
     * Render a dynamic Gutenberg-style visual builder section by name in storefront.
     *
     * @param string $name
     * @return string
     */
    function render_section(string $name): string
    {
        try {
            $section = \Illuminate\Support\Facades\Cache::remember("section_builder_obj_{$name}", 86400, function () use ($name) {
                return \App\Models\Section::where('name', $name)->first();
            });

            if (!$section) {
                return '';
            }

            $theme = function_exists('active_theme') ? active_theme() : 'default';
            $viewName = "themes.{$theme}.sections.builder";
            if (!view()->exists($viewName)) {
                $viewName = 'themes.default.sections.builder';
            }

            return view($viewName, ['section' => $section])->render();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Failed to render section {$name}: " . $e->getMessage());
            return '';
        }
    }
}

if (! function_exists('render_page_slot')) {
    /**
     * Universal page slot renderer for visual block section injection.
     * Renders all active builder sections assigned to a specific page boundary slot.
     * Also renders product-specific block sections when a Product context is supplied.
     *
     * @param string $pageKey ('home', 'about', 'product', 'resources')
     * @param string $slotKey ('after:story', 'after:overview', etc.)
     * @param mixed $context Optional context (e.g. Product model for product-specific sections)
     * @return string
     */
    function render_page_slot(string $pageKey, string $slotKey, mixed $context = null): string
    {
        try {
            $productHtml = '';

            // 1. If context is a Product, render product-specific block sections for this slot
            if ($context instanceof \App\Models\Product) {
                $productSections = \Illuminate\Support\Facades\Cache::remember("product_sections_{$context->id}", 86400, function () use ($context) {
                    return $context->blockSections()->where('is_enabled', 1)->orderBy('sort_order', 'asc')->get();
                });

                $matchingSections = $productSections->where('slot_key', $slotKey);
                foreach ($matchingSections as $pSec) {
                    if (!empty($pSec->section_name)) {
                        $productHtml .= render_section($pSec->section_name);
                    }
                }
            }

            // 2. Render global page layout pipeline slot items
            $slots = \Illuminate\Support\Facades\Cache::remember("page_layout_{$pageKey}_v1", 86400, function () use ($pageKey) {
                $layout = \App\Models\Section::where('name', "{$pageKey}_layout")->first();
                return $layout?->data['slots'] ?? [];
            });

            $items = $slots[$slotKey] ?? [];
            $globalHtml = '';
            if (!empty($items)) {
                foreach ($items as $item) {
                    if (is_array($item)) {
                        if (isset($item['enabled']) && !$item['enabled']) {
                            continue;
                        }
                        $secName = $item['key'] ?? ($item['name'] ?? '');
                    } else {
                        $secName = (string) $item;
                    }

                    if (!empty($secName)) {
                        $globalHtml .= render_section($secName);
                    }
                }
            }

            return $productHtml . $globalHtml;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Failed to render page slot [{$pageKey}][{$slotKey}]: " . $e->getMessage());
            return '';
        }
    }
}

if (! function_exists('section_container_class')) {
    /**
     * Resolve the container class for a home section.
     * Full-width sections avoid Bootstrap container gutters and section borders.
     */
    function section_container_class(?array $sectionData, string $default = 'container main-container'): string
    {
        $type = $sectionData['container_type'] ?? '';
        if ($type === 'container-fluid') {
            return 'w-100 px-0 border-0';
        }
        if ($type === 'container') {
            return 'container main-container';
        }
        return $default;
    }
}

if (! function_exists('display_unit')) {
    /**
     * Get the configured Default Display unit for a given unit category.
     */
    function display_unit(string $category): string
    {
        return app(\App\Services\UnitDisplayService::class)->getDisplayUnit($category);
    }
}

if (! function_exists('currency_code')) {
    /**
     * Get the active storefront currency code (e.g. 'BDT' or 'USD').
     */
    function currency_code(): string
    {
        return app(\App\Services\UnitDisplayService::class)->getCurrencyCode();
    }
}

if (! function_exists('currency_symbol')) {
    /**
     * Get the active storefront currency symbol (e.g. '৳' or '$').
     */
    function currency_symbol(): string
    {
        return app(\App\Services\UnitDisplayService::class)->getCurrencySymbol();
    }
}

if (! function_exists('format_price')) {
    /**
     * Format a price amount using the configured currency symbol (no FX conversion).
     */
    function format_price(float|int|string|null $amount, int $decimals = 2): string
    {
        return app(\App\Services\UnitDisplayService::class)->formatPrice($amount, $decimals);
    }
}

if (! function_exists('format_unit')) {
    /**
     * Convert and format a measurement value/range into the configured Default Display unit.
     */
    function format_unit(string $category, mixed $value, ?string $sourceUnit = null): string
    {
        return app(\App\Services\UnitDisplayService::class)->formatUnit($category, $value, $sourceUnit);
    }
}
