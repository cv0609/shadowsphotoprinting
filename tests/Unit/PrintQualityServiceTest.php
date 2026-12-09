<?php

namespace Tests\Unit;

use App\Services\PrintQualityService;
use Tests\TestCase;

class PrintQualityServiceTest extends TestCase
{
    private PrintQualityService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PrintQualityService(config('print_quality'));
    }

    /** Test 1: 3000x2000 px fitted proportionally inside 7x5 in => 428.57 H and V PPI */
    public function test_1_high_res_3000x2000_on_7x5_inches(): void
    {
        $res = $this->service->calculate(3000, 2000, 7.0, 5.0);

        $this->assertEqualsWithDelta(428.57, $res['horizontal_ppi'], 0.01);
        $this->assertEqualsWithDelta(428.57, $res['vertical_ppi'], 0.01);
        $this->assertEqualsWithDelta(7.0, $res['fitted_width_in'], 0.01);
        $this->assertEqualsWithDelta(4.67, $res['fitted_height_in'], 0.01);
        $this->assertSame('excellent', $res['quality_status']);
        $this->assertSame('green', $res['quality_color']);
        $this->assertSame(2100, $res['required_width_px']);
        $this->assertSame(1500, $res['required_height_px']);
    }

    /** Test 2: 768x524 px fitted proportionally inside 7x5 in => 109.71 H and V PPI */
    public function test_2_low_res_768x524_on_7x5_inches(): void
    {
        $res = $this->service->calculate(768, 524, 7.0, 5.0);

        $this->assertEqualsWithDelta(109.71, $res['horizontal_ppi'], 0.01);
        $this->assertEqualsWithDelta(109.71, $res['vertical_ppi'], 0.01);
        $this->assertSame('poor_quality', $res['quality_status']);
        $this->assertSame('red', $res['quality_color']);
    }

    /** Test 3: 6000x4000 px on 12x8 in => 500 PPI H and V + exact aspect match */
    public function test_3_6000x4000_on_12x8_inches(): void
    {
        $res = $this->service->calculate(6000, 4000, 12.0, 8.0);

        $this->assertEqualsWithDelta(500.00, $res['horizontal_ppi'], 0.01);
        $this->assertEqualsWithDelta(500.00, $res['vertical_ppi'], 0.01);
        $this->assertTrue($res['aspect_compatible']);
        $this->assertTrue($res['fills_complete_area']);
        $this->assertSame('excellent', $res['quality_status']);
    }

    /** Test 4: Portrait image on Landscape size => detect mismatch without stretching/cropping */
    public function test_4_portrait_image_on_landscape_print_detects_mismatch(): void
    {
        $res = $this->service->calculate(2000, 3000, 7.0, 5.0);

        $this->assertSame('portrait', $res['image_orientation']);
        $this->assertSame('landscape', $res['print_orientation']);
        $this->assertTrue($res['orientation_mismatch']);
        $this->assertFalse($res['aspect_compatible']);
        $this->assertFalse($res['fills_complete_area']);
        $this->assertGreaterThan(0.0, $res['unprinted_margin_x_mm']);
    }

    /** Test 5: Enable 4 mm border => printable width/height reduced by 8 mm, PPI recalculated */
    public function test_5_four_mm_white_border_reduces_printable_area_and_increases_ppi(): void
    {
        $noBorder = $this->service->calculate(3000, 2000, 7.0, 5.0, 0.0);
        $withBorder = $this->service->calculate(3000, 2000, 7.0, 5.0, 4.0);

        $this->assertEqualsWithDelta(7.0, $withBorder['finished_width_in'], 0.001);
        $this->assertEqualsWithDelta(5.0, $withBorder['finished_height_in'], 0.001);
        $this->assertEqualsWithDelta(177.8 - 8.0, $withBorder['printable_width_mm'], 0.05);
        $this->assertEqualsWithDelta(127.0 - 8.0, $withBorder['printable_height_mm'], 0.05);
        $this->assertGreaterThan($noBorder['horizontal_ppi'], $withBorder['horizontal_ppi']);
        $this->assertGreaterThan($noBorder['vertical_ppi'], $withBorder['vertical_ppi']);
    }

    /** Test 6: Changing print size repeatedly gives instant, stateless recalculations */
    public function test_6_repeated_size_changes_recalculate_accurately(): void
    {
        $small = $this->service->calculate(1800, 1200, 6.0, 4.0);
        $medium = $this->service->calculate(1800, 1200, 12.0, 8.0);
        $backToSmall = $this->service->calculate(1800, 1200, 6.0, 4.0);

        $this->assertEqualsWithDelta(300.0, $small['effective_ppi'], 0.01);
        $this->assertSame('excellent', $small['quality_status']);

        $this->assertEqualsWithDelta(150.0, $medium['effective_ppi'], 0.01);
        $this->assertSame('low_quality', $medium['quality_status']);

        $this->assertSame($small, $backToSmall);
    }

    /** Test 7: Multiple images with different dimensions receive independent assessments */
    public function test_7_multiple_images_receive_independent_assessments(): void
    {
        $imgA = $this->service->calculate(3600, 2400, 12.0, 8.0); // 300 PPI
        $imgB = $this->service->calculate(2400, 1600, 12.0, 8.0); // 200 PPI
        $imgC = $this->service->calculate(1200, 800, 12.0, 8.0);  // 100 PPI

        $this->assertSame('excellent', $imgA['quality_status']);
        $this->assertSame('good', $imgB['quality_status']);
        $this->assertSame('poor_quality', $imgC['quality_status']);
    }

    /** Test 8: Mobile photo with EXIF orientation 6 (90° CW) normalizes width/height */
    public function test_8_exif_orientation_normalizes_dimensions(): void
    {
        $norm = $this->service->normalizeDimensionsForExif(4000, 3000, 6);

        $this->assertSame(3000, $norm['width_px']);
        $this->assertSame(4000, $norm['height_px']);
        $this->assertTrue($norm['was_rotated']);
        $this->assertSame('portrait', $this->service->detectOrientation($norm['width_px'], $norm['height_px']));
    }

    /** Test 9: Actual pixel dimensions govern calculation regardless of missing/misleading DPI metadata */
    public function test_9_calculation_uses_actual_pixels_only(): void
    {
        // Even if a file claims 72 DPI or 999 DPI in metadata, 2100x1500 at 7x5 in is always 300 PPI
        $res = $this->service->calculate(2100, 1500, 7.0, 5.0);
        $this->assertEqualsWithDelta(300.0, $res['effective_ppi'], 0.01);
        $this->assertSame('excellent', $res['quality_status']);
    }

    /** Test 10: Order validation endpoint preserves size, border, quantity, image ref, and calculation */
    public function test_10_validate_order_endpoint_preserves_item_and_calculation(): void
    {
        $payload = [
            'items' => [
                [
                    'originalFilename' => 'family-photo.jpg',
                    'category' => 'photo_prints',
                    'size' => '7x5',
                    'sizeLabel' => '7×5" (13×18 cm)',
                    'quantity' => 3,
                    'borderMm' => 4,
                    'sourceWidthPx' => 3000,
                    'sourceHeightPx' => 2000,
                    'finishedWidthIn' => 7,
                    'finishedHeightIn' => 5,
                ],
            ],
        ];

        $response = $this->postJson('http://localhost/design-your-prints/validate-order', $payload);
        $response->assertOk()
            ->assertJsonPath('error', false)
            ->assertJsonPath('validated_items.0.originalFilename', 'family-photo.jpg')
            ->assertJsonPath('validated_items.0.quantity', 3)
            ->assertJsonPath('validated_items.0.borderMm', 4)
            ->assertJsonPath('validated_items.0.server_verified', true)
            ->assertJsonPath('validated_items.0.server_metrics.quality_status', 'excellent');
    }

    /** Guard: Recommendation only suggests a smaller size if effective PPI strictly improves */
    public function test_recommendation_only_suggests_strictly_higher_ppi(): void
    {
        $sizes = [
            ['id' => '6x4', 'label' => '6×4"', 'widthIn' => 6, 'heightIn' => 4],
            ['id' => '8x12', 'label' => '8×12"', 'widthIn' => 12, 'heightIn' => 8],
        ];

        $rec = $this->service->recommendBetterSize(1500, 1000, $sizes, '8x12', 125.0);
        $this->assertNotNull($rec);
        $this->assertSame('6x4', $rec['id']);

        // Already at smallest size => must return null (never suggest larger/lower-PPI size)
        $noRec = $this->service->recommendBetterSize(1500, 1000, $sizes, '6x4', 250.0);
        $this->assertNull($noRec);
    }

    /** Test 11: 1259x702 px on 6x4 in => 209.83 H and V PPI, 6 x 3.35 in fitted, ~16.6 mm margin */
    public function test_11_proportional_fit_1259x702_on_6x4_inches(): void
    {
        $res = $this->service->calculate(1259, 702, 6.0, 4.0);

        $this->assertEqualsWithDelta(209.83, $res['horizontal_ppi'], 0.01);
        $this->assertEqualsWithDelta(209.83, $res['vertical_ppi'], 0.01);
        $this->assertEqualsWithDelta(209.83, $res['effective_ppi'], 0.01);
        $this->assertEqualsWithDelta(6.0, $res['fitted_width_in'], 0.01);
        $this->assertEqualsWithDelta(3.35, $res['fitted_height_in'], 0.01);
        $this->assertEqualsWithDelta(16.6, $res['unprinted_margin_y_mm'], 0.1);
        $this->assertSame('good', $res['quality_status']);
        $this->assertSame('blue', $res['quality_color']);

        // 7x5 in check: distinguish full-bleed (2100x1500) vs fit-within (2100x1171)
        $res7x5 = $this->service->calculate(1259, 702, 7.0, 5.0);
        $this->assertSame(2100, $res7x5['required_width_px']);
        $this->assertSame(1500, $res7x5['required_height_px']);
        $this->assertSame(2100, $res7x5['fit_required_width_px']);
        $this->assertSame(1171, $res7x5['fit_required_height_px']);

        // 3600x4800 on 16x48 => 225 PPI, 16x21.33 in fitted, 26.67 in total vertical margin (13.33 top + 13.33 bottom)
        $res16x48 = $this->service->calculate(3600, 4800, 16.0, 48.0);
        $this->assertEqualsWithDelta(225.0, $res16x48['effective_ppi'], 0.01);
        $this->assertEqualsWithDelta(21.33, $res16x48['fitted_height_in'], 0.01);
        $this->assertEqualsWithDelta(26.67, $res16x48['unprinted_margin_y_in'], 0.01);
        $this->assertEqualsWithDelta(13.33, $res16x48['top_margin_in'], 0.01);
        $this->assertEqualsWithDelta(13.33, $res16x48['bottom_margin_in'], 0.01);
        $this->assertSame(0.0, $res16x48['left_margin_in']);
        $this->assertSame(0.0, $res16x48['right_margin_in']);
    }

    /** Test 12: Verify all catalog categories/sizes in both orientations preserve aspect ratio */
    public function test_12_all_catalog_sizes_preserve_aspect_ratio_in_both_orientations(): void
    {
        $catalogPath = base_path('public/assets/design-your-prints/config/print-catalog.json');
        $catalog = json_decode(file_get_contents($catalogPath), true);
        $this->assertIsArray($catalog['categories']);

        $srcW = 3000;
        $srcH = 2000;
        $expectedRatio = $srcW / $srcH;

        foreach ($catalog['categories'] as $category) {
            foreach ($category['sizes'] as $size) {
                foreach (['landscape', 'portrait'] as $orientation) {
                    $borderMm = !empty($category['supportsBorder']) ? 4.0 : 0.0;
                    $res = $this->service->calculate(
                        $srcW,
                        $srcH,
                        (float) $size['widthIn'],
                        (float) $size['heightIn'],
                        $borderMm,
                        null,
                        $orientation
                    );

                    // Fitted image must preserve original 1.5:1 aspect ratio without stretching
                    $fittedRatio = $res['fitted_width_in'] / $res['fitted_height_in'];
                    $this->assertEqualsWithDelta($expectedRatio, $fittedRatio, 0.01);
                    $this->assertGreaterThan(0.0, $res['effective_ppi']);
                    $this->assertGreaterThanOrEqual(0.0, $res['unprinted_margin_x_mm']);
                    $this->assertGreaterThanOrEqual(0.0, $res['unprinted_margin_y_mm']);
                }
            }
        }
    }
}
