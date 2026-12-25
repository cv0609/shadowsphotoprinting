<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Centralized Print Dimension Calculation & Image Quality Detection Engine.
 * Mirrors public/assets/design-your-prints/js/print-engine.js formulas 1:1.
 */
class PrintQualityService
{
    private array $config;

    public function __construct(?array $config = null)
    {
        $this->config = $config ?? config('print_quality');
    }

    /**
     * Normalize pixel dimensions using EXIF orientation (1-8).
     * Orientations 5, 6, 7, 8 represent 90°/270° rotations and swap width/height.
     */
    public function normalizeDimensionsForExif(int $widthPx, int $heightPx, int $exifOrientation = 1): array
    {
        $swapsAxes = in_array($exifOrientation, [5, 6, 7, 8], true);

        return [
            'width_px' => $swapsAxes ? $heightPx : $widthPx,
            'height_px' => $swapsAxes ? $widthPx : $heightPx,
            'exif_orientation' => $exifOrientation,
            'was_rotated' => $swapsAxes,
        ];
    }

    /**
     * Detect image orientation from normalized pixel dimensions.
     */
    public function detectOrientation(int $widthPx, int $heightPx): string
    {
        if ($heightPx > $widthPx) {
            return 'portrait';
        }
        if ($widthPx > $heightPx) {
            return 'landscape';
        }
        return 'square';
    }

    /**
     * Calculate all print dimensions, effective horizontal/vertical PPI,
     * aspect ratio compatibility, fit-within-print-area margins, and quality status.
     */
    public function calculate(
        int $sourceWidthPx,
        int $sourceHeightPx,
        float $printWidthIn,
        float $printHeightIn,
        float $borderMm = 0.0,
        ?int $targetPpi = null,
        ?string $printOrientation = null,
        bool $isCanvas = false
    ): array {
        if ($sourceWidthPx <= 0 || $sourceHeightPx <= 0) {
            throw new InvalidArgumentException('Source image dimensions must be positive integers.');
        }
        if ($printWidthIn <= 0 || $printHeightIn <= 0) {
            throw new InvalidArgumentException('Print dimensions must be positive numbers.');
        }

        $mmPerInch = (float) ($this->config['mm_per_inch'] ?? 25.4);
        $targetPpi = $targetPpi ?? (int) ($this->config['target_ppi'] ?? 300);

        // Apply explicit print orientation swap if requested ('portrait' or 'landscape')
        $finishedWidthIn = $printWidthIn;
        $finishedHeightIn = $printHeightIn;
        if ($printOrientation === 'portrait' && $finishedWidthIn > $finishedHeightIn) {
            [$finishedWidthIn, $finishedHeightIn] = [$finishedHeightIn, $finishedWidthIn];
        } elseif ($printOrientation === 'landscape' && $finishedHeightIn > $finishedWidthIn) {
            [$finishedWidthIn, $finishedHeightIn] = [$finishedHeightIn, $finishedWidthIn];
        }

        // Subtract 2 * borderMm (left+right, top+bottom) from printable image area
        $borderTotalMm = max(0.0, $borderMm) * 2.0;
        $borderTotalIn = $borderTotalMm / $mmPerInch;

        $printableWidthIn = $finishedWidthIn - $borderTotalIn;
        $printableHeightIn = $finishedHeightIn - $borderTotalIn;

        if ($printableWidthIn <= 0 || $printableHeightIn <= 0) {
            throw new InvalidArgumentException('Border exceeds physical print dimensions.');
        }

        $requiredWidthPx = (int) round($printableWidthIn * $targetPpi);
        $requiredHeightPx = (int) round($printableHeightIn * $targetPpi);

        // Aspect ratio & fit-within-print-area calculation (no silent crop, no stretch)
        $imageRatio = $sourceWidthPx / $sourceHeightPx;
        $printRatio = $printableWidthIn / $printableHeightIn;
        $tolerance = (float) ($this->config['aspect_ratio_tolerance'] ?? 0.02);
        $ratioDiffFraction = abs($imageRatio - $printRatio) / $printRatio;
        $aspectCompatible = $ratioDiffFraction <= $tolerance;

        $imageOrientation = $this->detectOrientation($sourceWidthPx, $sourceHeightPx);
        $targetOrientation = $this->detectOrientation(
            (int) round($printableWidthIn * 1000),
            (int) round($printableHeightIn * 1000)
        );
        $orientationMismatch = (
            ($imageOrientation === 'portrait' && $targetOrientation === 'landscape') ||
            ($imageOrientation === 'landscape' && $targetOrientation === 'portrait')
        );

        if ($imageRatio >= $printRatio) {
            // Image is wider than (or equal to) print area: fits full width, leaves top/bottom margin if any
            $fittedWidthIn = $printableWidthIn;
            $fittedHeightIn = $printableWidthIn / $imageRatio;
            $marginHorizontalIn = 0.0;
            $marginVerticalIn = max(0.0, $printableHeightIn - $fittedHeightIn);
        } else {
            // Image is taller than print area: fits full height, leaves left/right margin if any
            $fittedHeightIn = $printableHeightIn;
            $fittedWidthIn = $printableHeightIn * $imageRatio;
            $marginHorizontalIn = max(0.0, $printableWidthIn - $fittedWidthIn);
            $marginVerticalIn = 0.0;
        }

        // Effective PPI for proportional fit-within printing = Source Pixels / Actual Fitted Print Inches
        $horizontalPpi = round($sourceWidthPx / $fittedWidthIn, 2);
        $verticalPpi = round($sourceHeightPx / $fittedHeightIn, 2);
        $effectivePpi = round(min($horizontalPpi, $verticalPpi), 2);

        $fitRequiredWidthPx = (int) round($fittedWidthIn * $targetPpi);
        $fitRequiredHeightPx = (int) round($fittedHeightIn * $targetPpi);

        $quality = $this->classifyQuality($effectivePpi, $isCanvas);

        $marginXMm = round($marginHorizontalIn * $mmPerInch, 2);
        $marginYMm = round($marginVerticalIn * $mmPerInch, 2);

        return [
            'source_width_px' => $sourceWidthPx,
            'source_height_px' => $sourceHeightPx,
            'image_orientation' => $imageOrientation,
            'print_orientation' => $targetOrientation,
            'finished_width_in' => round($finishedWidthIn, 4),
            'finished_height_in' => round($finishedHeightIn, 4),
            'finished_width_mm' => round($finishedWidthIn * $mmPerInch, 2),
            'finished_height_mm' => round($finishedHeightIn * $mmPerInch, 2),
            'border_mm' => round($borderMm, 2),
            'printable_width_in' => round($printableWidthIn, 4),
            'printable_height_in' => round($printableHeightIn, 4),
            'printable_width_mm' => round($printableWidthIn * $mmPerInch, 2),
            'printable_height_mm' => round($printableHeightIn * $mmPerInch, 2),
            'target_ppi' => $targetPpi,
            'required_width_px' => $requiredWidthPx,
            'required_height_px' => $requiredHeightPx,
            'fit_required_width_px' => $fitRequiredWidthPx,
            'fit_required_height_px' => $fitRequiredHeightPx,
            'horizontal_ppi' => $horizontalPpi,
            'vertical_ppi' => $verticalPpi,
            'effective_ppi' => $effectivePpi,
            'image_aspect_ratio' => round($imageRatio, 4),
            'print_aspect_ratio' => round($printRatio, 4),
            'aspect_compatible' => $aspectCompatible,
            'orientation_mismatch' => $orientationMismatch,
            'fills_complete_area' => $aspectCompatible,
            'fitted_width_in' => round($fittedWidthIn, 4),
            'fitted_height_in' => round($fittedHeightIn, 4),
            'unprinted_margin_x_in' => round($marginHorizontalIn, 4),
            'unprinted_margin_y_in' => round($marginVerticalIn, 4),
            'unprinted_margin_x_mm' => $marginXMm,
            'unprinted_margin_y_mm' => $marginYMm,
            'top_margin_in' => round($marginVerticalIn / 2, 4),
            'bottom_margin_in' => round($marginVerticalIn / 2, 4),
            'left_margin_in' => round($marginHorizontalIn / 2, 4),
            'right_margin_in' => round($marginHorizontalIn / 2, 4),
            'top_margin_mm' => round($marginYMm / 2, 2),
            'bottom_margin_mm' => round($marginYMm / 2, 2),
            'left_margin_mm' => round($marginXMm / 2, 2),
            'right_margin_mm' => round($marginXMm / 2, 2),
            'aspect_message' => $this->buildAspectMessage(
                $aspectCompatible,
                $orientationMismatch,
                $imageRatio,
                $printRatio,
                $marginHorizontalIn * $mmPerInch,
                $marginVerticalIn * $mmPerInch
            ),
            'quality_status' => $quality['status'],
            'quality_label' => $quality['label'],
            'quality_color' => $quality['color'],
            'quality_message' => $quality['message'],
        ];
    }

    /**
     * Classify effective PPI into quality status using admin config thresholds.
     */
    public function classifyQuality(float $effectivePpi, bool $isCanvas = false): array
    {
        $thresholds = $isCanvas
            ? ($this->config['canvas_thresholds'] ?? ['excellent' => 200, 'very_good' => 160, 'good' => 120, 'low_quality' => 90])
            : ($this->config['thresholds'] ?? []);
        $statuses = $this->config['statuses'] ?? [];

        if ($effectivePpi >= ($thresholds['excellent'] ?? 300)) {
            $key = 'excellent';
        } elseif ($effectivePpi >= ($thresholds['very_good'] ?? 250)) {
            $key = 'very_good';
        } elseif ($effectivePpi >= ($thresholds['good'] ?? 200)) {
            $key = 'good';
        } elseif ($effectivePpi >= ($thresholds['low_quality'] ?? 150)) {
            $key = 'low_quality';
        } else {
            $key = 'poor_quality';
        }

        $meta = $statuses[$key] ?? ['label' => $key, 'color' => 'red', 'message' => ''];

        return [
            'status' => $key,
            'label' => $meta['label'],
            'color' => $meta['color'],
            'message' => $meta['message'],
        ];
    }

    /**
     * Recommend a smaller size ONLY if calculation confirms it strictly improves effective PPI.
     */
    public function recommendBetterSize(
        int $sourceWidthPx,
        int $sourceHeightPx,
        array $availableSizes,
        string $currentSizeId,
        float $currentEffectivePpi,
        float $borderMm = 0.0,
        ?string $printOrientation = null,
        bool $isCanvas = false
    ): ?array {
        $bestGood = null;
        $bestGoodArea = -1.0;
        $bestHigherPpi = null;
        $bestHigherPpiVal = $currentEffectivePpi;

        $thresholds = $isCanvas
            ? ($this->config['canvas_thresholds'] ?? ['good' => 120])
            : ($this->config['thresholds'] ?? []);
        $goodMin = (float) ($thresholds['good'] ?? 200);

        foreach ($availableSizes as $size) {
            if (($size['id'] ?? null) === $currentSizeId) {
                continue;
            }
            $calc = $this->calculate(
                $sourceWidthPx,
                $sourceHeightPx,
                (float) $size['widthIn'],
                (float) $size['heightIn'],
                $borderMm,
                null,
                $printOrientation,
                $isCanvas
            );

            // Never recommend a size unless it actually improves effective resolution
            if ($calc['effective_ppi'] <= $currentEffectivePpi) {
                continue;
            }

            $area = (float) $size['widthIn'] * (float) $size['heightIn'];
            if ($calc['effective_ppi'] >= $goodMin && $area > $bestGoodArea) {
                $bestGood = $size;
                $bestGoodArea = $area;
            } elseif ($calc['effective_ppi'] > $bestHigherPpiVal) {
                $bestHigherPpi = $size;
                $bestHigherPpiVal = $calc['effective_ppi'];
            }
        }

        return $bestGood ?? $bestHigherPpi;
    }

    private function buildAspectMessage(
        bool $aspectCompatible,
        bool $orientationMismatch,
        float $imageRatio,
        float $printRatio,
        float $marginXMm,
        float $marginYMm
    ): string {
        if ($aspectCompatible) {
            return 'Exact fit – Image aspect ratio matches the print area.';
        }

        $imgR = number_format($imageRatio, 2);
        $prtR = number_format($printRatio, 2);

        if ($orientationMismatch) {
            return "Orientation & aspect ratio mismatch ({$imgR}:1 image vs {$prtR}:1 print). Full image is preserved; unprinted areas remain white margins (~"
                . round(max($marginXMm, $marginYMm), 1) . ' mm total).';
        }

        if ($marginYMm > 0.1) {
            return "Aspect ratio difference ({$imgR}:1 vs {$prtR}:1). Full image fits width with ~"
                . round($marginYMm, 1) . ' mm unprinted white top/bottom margin.';
        }

        return "Aspect ratio difference ({$imgR}:1 vs {$prtR}:1). Full image fits height with ~"
            . round($marginXMm, 1) . ' mm unprinted white left/right margin.';
    }
}
