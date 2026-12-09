<?php

namespace App\Services;

use App\Models\Setting;

class UnitDisplayService
{
    /**
     * Return all configured unit categories with active selected display unit.
     */
    public function getStandards(): array
    {
        $categories = config('units.categories', []);
        $saved = $this->getSavedUnits();

        $result = [];
        foreach ($categories as $key => $meta) {
            $selected = $saved[$key] ?? $meta['default_display'];
            if (!in_array($selected, $meta['options'], true)) {
                $selected = $meta['default_display'];
            }

            $entry = [
                'key'             => $key,
                'label'           => $meta['label'],
                'attributes'      => $meta['attributes'],
                'default_display' => $meta['default_display'],
                'selected'        => $selected,
                'options'         => $meta['options'],
                'alternatives'    => $meta['alternatives'],
                'notes'           => $meta['notes'],
            ];

            if ($key === 'currency') {
                $entry['symbols'] = config('units.currency_symbols', []);
            }

            $result[] = $entry;
        }

        return $result;
    }

    /**
     * Return key => selected unit map.
     */
    public function getSavedUnits(): array
    {
        $raw = Setting::get('display_units');
        if (is_array($raw)) {
            return $raw;
        }
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return [];
    }

    /**
     * Get the active display unit for a category key (e.g. 'airflow' -> 'CFM').
     */
    public function getDisplayUnit(string $category): string
    {
        $meta = config("units.categories.{$category}");
        if (!$meta) {
            return '';
        }

        $saved = $this->getSavedUnits();
        $selected = $saved[$category] ?? $meta['default_display'];

        return in_array($selected, $meta['options'], true) ? $selected : $meta['default_display'];
    }

    /**
     * Get active currency code ('BDT' or 'USD').
     */
    public function getCurrencyCode(): string
    {
        return $this->getDisplayUnit('currency') ?: 'BDT';
    }

    /**
     * Get active currency symbol ('৳' or '$').
     */
    public function getCurrencySymbol(): string
    {
        $code = $this->getCurrencyCode();
        return config("units.currency_symbols.{$code}", '৳');
    }

    /**
     * Format a numeric price directly in the configured currency symbol (no FX conversion).
     */
    public function formatPrice(float|int|string|null $amount, int $decimals = 2): string
    {
        $numeric = (float) ($amount ?? 0);
        return $this->getCurrencySymbol() . number_format($numeric, $decimals);
    }

    /**
     * Convert and format a scalar or range value (e.g. '260 m³/h', '20–50 m²')
     * into the currently configured Default Display unit for the given category.
     */
    public function formatUnit(string $category, mixed $value, ?string $sourceUnit = null): string
    {
        $raw = trim((string) ($value ?? ''));
        if ($raw === '') {
            return '';
        }

        $targetUnit = $this->getDisplayUnit($category);
        if ($targetUnit === '') {
            return $raw;
        }

        $detectedUnit = $this->detectUnit($category, $raw) ?? $sourceUnit;
        if (!$detectedUnit) {
            return $raw;
        }

        $normSource = $this->normalizeUnit($detectedUnit);
        $normTarget = $this->normalizeUnit($targetUnit);

        if ($normSource === $normTarget) {
            return $raw;
        }

        // Extract single number or range (e.g. "20–50", "1,450", "21.5")
        if (!preg_match('/^\s*([+-]?\d[\d,]*(?:\.\d+)?)(?:\s*[–\-]\s*([+-]?\d[\d,]*(?:\.\d+)?))?/u', $raw, $m)) {
            return $raw;
        }

        $v1 = (float) str_replace(',', '', $m[1]);
        $hasRange = isset($m[2]) && $m[2] !== '';
        $v2 = $hasRange ? (float) str_replace(',', '', $m[2]) : null;

        $c1 = $this->convertScalar($category, $v1, $normSource, $normTarget);
        if ($c1 === null) {
            return $raw;
        }

        $formatted1 = $this->formatConvertedNumber($c1, $targetUnit);
        if ($hasRange && $v2 !== null) {
            $c2 = $this->convertScalar($category, $v2, $normSource, $normTarget);
            $formatted2 = $this->formatConvertedNumber($c2 ?? $v2, $targetUnit);
            return "{$formatted1}–{$formatted2} {$targetUnit}";
        }

        return "{$formatted1} {$targetUnit}";
    }

    private function detectUnit(string $category, string $raw): ?string
    {
        $patterns = [
            'area'          => ['sq ft', 'sqft', 'sft', 'm²', 'm2'],
            'airflow'       => ['m³/h', 'm3/h', 'cfm', 'l/s'],
            'length'        => ['inch', 'in', 'mm', 'cm'],
            'weight'        => ['kg', 'lb', 'lbs'],
            'power'         => ['kw', 'w'],
            'temperature'   => ['°c', '°f'],
            'air_velocity'  => ['fpm', 'm/s'],
            'pressure'      => ['in.w.g.', 'kpa', 'bar', 'pa'],
            'particle_size' => ['µm', 'um', 'nm'],
            'energy'        => ['kwh', 'wh'],
        ];

        $lower = mb_strtolower($raw, 'UTF-8');
        foreach ($patterns[$category] ?? [] as $token) {
            if (str_contains($lower, $token)) {
                return $token;
            }
        }

        return null;
    }

    private function normalizeUnit(string $unit): string
    {
        $u = mb_strtolower(trim($unit), 'UTF-8');
        return match ($u) {
            'sqft', 'sft', 'sq ft' => 'sq ft',
            'm2', 'm²'             => 'm²',
            'm3/h', 'm³/h'         => 'm³/h',
            'lbs', 'lb'            => 'lb',
            'in', 'inch'           => 'inch',
            'um', 'µm'             => 'µm',
            default                => $u,
        };
    }

    private function convertScalar(string $category, float $val, string $from, string $to): ?float
    {
        if ($from === $to) {
            return $val;
        }

        if ($category === 'temperature') {
            if ($from === '°c' && $to === '°f') {
                return ($val * 9 / 5) + 32;
            }
            if ($from === '°f' && $to === '°c') {
                return ($val - 32) * 5 / 9;
            }
            return null;
        }

        // Factor to base SI unit per category
        $factors = [
            'area'          => ['m²' => 1.0, 'sq ft' => 0.09290304],
            'length'        => ['mm' => 0.001, 'cm' => 0.01, 'inch' => 0.0254],
            'weight'        => ['kg' => 1.0, 'lb' => 0.45359237],
            'airflow'       => ['m³/h' => 1.0, 'cfm' => 1.6990108, 'l/s' => 3.6],
            'power'         => ['w' => 1.0, 'kw' => 1000.0],
            'pressure'      => ['pa' => 1.0, 'kpa' => 1000.0, 'bar' => 100000.0, 'in.w.g.' => 249.0889],
            'air_velocity'  => ['m/s' => 1.0, 'fpm' => 0.00508],
            'particle_size' => ['nm' => 1.0, 'µm' => 1000.0],
            'energy'        => ['wh' => 1.0, 'kwh' => 1000.0],
        ];

        $catFactors = $factors[$category] ?? null;
        if (!$catFactors || !isset($catFactors[$from], $catFactors[$to])) {
            return null;
        }

        return ($val * $catFactors[$from]) / $catFactors[$to];
    }

    private function formatConvertedNumber(float $val, string $targetUnit): string
    {
        $wholeUnits = ['CFM', 'sq ft', 'FPM', 'W', 'Pa', 'm³/h'];
        if (in_array($targetUnit, $wholeUnits, true) && abs($val) >= 10) {
            return number_format(round($val), 0);
        }

        $rounded = round($val, 2);
        return rtrim(rtrim(number_format($rounded, 2, '.', ','), '0'), '.');
    }
}
