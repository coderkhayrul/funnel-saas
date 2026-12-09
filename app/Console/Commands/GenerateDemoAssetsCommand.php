<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateDemoAssetsCommand extends Command
{
    protected $signature = 'cms:generate-demo-assets';

    protected $description = 'Generate high-resolution local PNG demo images for the central site and 15 funnel templates';

    public function handle(): int
    {
        if (! extension_loaded('gd')) {
            $this->error('PHP GD extension is required to generate demo PNG images.');

            return self::FAILURE;
        }

        $dir = public_path('images/demo');
        File::ensureDirectoryExists($dir);

        $font = $this->findFont();

        $this->generateHeroMockup($dir . DIRECTORY_SEPARATOR . 'hero-dashboard-mockup.png', $font);
        $this->generateAppIcon($dir . DIRECTORY_SEPARATOR . 'icon-192.png', 192, $font);
        $this->generateAppIcon($dir . DIRECTORY_SEPARATOR . 'icon-512.png', 512, $font);

        $this->generateAvatar($dir . DIRECTORY_SEPARATOR . 'avatar-1.png', [79, 70, 229], [14, 165, 233], 'RI', $font);
        $this->generateAvatar($dir . DIRECTORY_SEPARATOR . 'avatar-2.png', [16, 185, 129], [20, 184, 166], 'NJ', $font);
        $this->generateAvatar($dir . DIRECTORY_SEPARATOR . 'avatar-3.png', [245, 158, 11], [239, 68, 68], 'TM', $font);

        $products = [
            'tpl-panjabi.png' => ['type' => 'panjabi', 'c1' => [107, 15, 26], 'c2' => [30, 10, 18], 'accent' => [212, 175, 55], 'label' => 'ROYAL PANJABI', 'sub' => 'Eid Embroidery Edition'],
            'tpl-book.png' => ['type' => 'book', 'c1' => [30, 58, 138], 'c2' => [15, 23, 42], 'accent' => [250, 204, 21], 'label' => 'SMART KIDS BOOK', 'sub' => 'Interactive Audio Learning'],
            'tpl-speaker.png' => ['type' => 'speaker', 'c1' => [15, 23, 42], 'c2' => [2, 6, 23], 'accent' => [56, 189, 248], 'label' => 'PRO BASS SPEAKER', 'sub' => 'IPX6 Waterproof 24H'],
            'tpl-attar.png' => ['type' => 'attar', 'c1' => [18, 18, 22], 'c2' => [45, 32, 12], 'accent' => [234, 179, 8], 'label' => 'ROYAL OUD ATTAR', 'sub' => 'Champagne Crystal Edition'],
            'tpl-food-cover.png' => ['type' => 'cover', 'c1' => [6, 95, 70], 'c2' => [4, 47, 46], 'accent' => [52, 211, 153], 'label' => '5-LAYER FOOD COVER', 'sub' => 'Hygiene & Thermal Lock'],
            'tpl-dish-rack.png' => ['type' => 'rack', 'c1' => [51, 65, 85], 'c2' => [15, 23, 42], 'accent' => [249, 115, 22], 'label' => '3-TIER DISH RACK', 'sub' => 'Anti-Rust Carbon Steel'],
            'tpl-belt.png' => ['type' => 'belt', 'c1' => [67, 20, 7], 'c2' => [28, 15, 8], 'accent' => [217, 119, 6], 'label' => 'LUXURY LEATHER BELT', 'sub' => 'Auto-Lock Alloy Buckle'],
            'tpl-digital.png' => ['type' => 'digital', 'c1' => [79, 70, 229], 'c2' => [49, 46, 129], 'accent' => [168, 85, 247], 'label' => 'DIGITAL MEGA BUNDLE', 'sub' => 'Instant Cloud Delivery'],
            'tpl-sugar-tea.png' => ['type' => 'herbal', 'c1' => [20, 83, 45], 'c2' => [5, 46, 22], 'accent' => [132, 204, 22], 'label' => 'HERBAL INFUSION TEA', 'sub' => '100% Organic Botanical'],
            'tpl-scalp-massager.png' => ['type' => 'massager', 'c1' => [13, 148, 136], 'c2' => [17, 94, 89], 'accent' => [103, 232, 249], 'label' => 'SMART SCALP MASSAGER', 'sub' => '4-Head 3D Shiatsu'],
            'tpl-stress-oil.png' => ['type' => 'oil', 'c1' => [88, 28, 135], 'c2' => [46, 16, 101], 'accent' => [192, 132, 252], 'label' => 'STRESS RELIEF OIL', 'sub' => 'Lavender & Peppermint'],
            'tpl-honey.png' => ['type' => 'honey', 'c1' => [146, 64, 14], 'c2' => [69, 26, 3], 'accent' => [251, 191, 36], 'label' => 'SUNDARBAN HONEY COMBO', 'sub' => 'Raw Honey & Black Seed'],
            'tpl-posture.png' => ['type' => 'posture', 'c1' => [3, 105, 161], 'c2' => [12, 74, 110], 'accent' => [56, 189, 248], 'label' => 'ORTHOPEDIC POSTURE BELT', 'sub' => 'Spine & Shoulder Support'],
            'tpl-solar-light.png' => ['type' => 'solar', 'c1' => [17, 24, 39], 'c2' => [3, 7, 18], 'accent' => [250, 204, 21], 'label' => 'SOLAR MOTION LIGHT', 'sub' => '120 LED IP65 Waterproof'],
            'tpl-hair-serum.png' => ['type' => 'serum', 'c1' => [22, 101, 52], 'c2' => [6, 78, 59], 'accent' => [245, 158, 11], 'label' => 'ANTI-HAIRFALL SERUM', 'sub' => 'Bhringraj & Rosemary Oil'],
        ];

        foreach ($products as $filename => $spec) {
            $this->generateProductCard($dir . DIRECTORY_SEPARATOR . $filename, $spec, $font);
        }

        $this->info('Generated 19 local PNG demo assets inside public/images/demo/');

        return self::SUCCESS;
    }

    protected function findFont(): ?string
    {
        $candidates = [
            'C:\\Windows\\Fonts\\segoeuib.ttf',
            'C:\\Windows\\Fonts\\arialbd.ttf',
            'C:\\Windows\\Fonts\\arial.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    protected function generateHeroMockup(string $path, ?string $font): void
    {
        $w = 960;
        $h = 680;
        $img = imagecreatetruecolor($w, $h);
        imageantialias($img, true);

        $this->fillGradient($img, $w, $h, [15, 23, 42], [49, 46, 129]);

        // Ambient glow circles
        $glow1 = imagecolorallocatealpha($img, 79, 70, 229, 95);
        $glow2 = imagecolorallocatealpha($img, 16, 185, 129, 100);
        imagefilledellipse($img, 180, 120, 420, 420, $glow1);
        imagefilledellipse($img, 820, 560, 460, 460, $glow2);

        $white = imagecolorallocate($img, 255, 255, 255);
        $surface = imagecolorallocate($img, 248, 250, 252);
        $slate = imagecolorallocate($img, 100, 116, 139);
        $dark = imagecolorallocate($img, 15, 23, 42);
        $indigo = imagecolorallocate($img, 79, 70, 229);
        $emerald = imagecolorallocate($img, 16, 185, 129);
        $amber = imagecolorallocate($img, 245, 158, 11);
        $border = imagecolorallocate($img, 226, 232, 240);

        // Main dashboard window card
        imagefilledrectangle($img, 50, 56, 700, 610, $white);
        imagerectangle($img, 50, 56, 700, 610, $border);

        // Top window bar
        imagefilledrectangle($img, 50, 56, 700, 116, $dark);
        imagefilledellipse($img, 82, 86, 14, 14, imagecolorallocate($img, 239, 68, 68));
        imagefilledellipse($img, 106, 86, 14, 14, $amber);
        imagefilledellipse($img, 130, 86, 14, 14, $emerald);
        $this->drawText($img, $font, 14, 162, 92, $white, 'MERCHANT ANALYTICS & LIVE FUNNEL PANEL');

        // 3 KPI cards
        $kpis = [
            ['x' => 76, 'title' => 'TODAY ORDERS', 'val' => '142', 'color' => $indigo],
            ['x' => 272, 'title' => 'NET PROFIT', 'val' => 'BDT 38,450', 'color' => $emerald],
            ['x' => 468, 'title' => 'CONVERSION', 'val' => '9.4% ROAS', 'color' => $amber],
        ];
        foreach ($kpis as $kpi) {
            imagefilledrectangle($img, $kpi['x'], 140, $kpi['x'] + 180, 244, $surface);
            imagerectangle($img, $kpi['x'], 140, $kpi['x'] + 180, 244, $border);
            imagefilledrectangle($img, $kpi['x'], 140, $kpi['x'] + 180, 146, $kpi['color']);
            $this->drawText($img, $font, 10, $kpi['x'] + 14, 174, $slate, $kpi['title']);
            $this->drawText($img, $font, 16, $kpi['x'] + 14, 214, $dark, $kpi['val']);
        }

        // Chart Panel
        imagefilledrectangle($img, 76, 268, 670, 578, $surface);
        imagerectangle($img, 76, 268, 670, 578, $border);
        $this->drawText($img, $font, 12, 98, 304, $dark, 'DAILY ORDERS & COURIER SYNC (STEADFAST / PATHAO)');

        $bars = [120, 165, 140, 210, 190, 235, 250, 225, 265];
        $bx = 108;
        foreach ($bars as $idx => $bh) {
            $barColor = ($idx % 3 === 0) ? $emerald : $indigo;
            imagefilledrectangle($img, $bx, 540 - $bh, $bx + 40, 540, $barColor);
            $bx += 58;
        }

        // Overlapping Mobile Storefront Phone Frame on the right
        imagefilledrectangle($img, 636, 98, 910, 626, $dark);
        imagefilledrectangle($img, 650, 114, 896, 610, $white);
        // Notch
        imagefilledrectangle($img, 738, 114, 808, 130, $dark);

        // Mobile Storefront Header
        imagefilledrectangle($img, 650, 136, 896, 286, $indigo);
        $this->drawText($img, $font, 10, 670, 170, $amber, '1-STEP COD STOREFRONT');
        $this->drawText($img, $font, 16, 670, 206, $white, 'Royal Panjabi');
        $this->drawText($img, $font, 13, 670, 236, $white, 'BDT 1,490  |  Free Delivery');
        imagefilledrectangle($img, 670, 250, 810, 276, $emerald);
        $this->drawText($img, $font, 10, 684, 268, $white, '98% Courier Verified');

        // Mobile Checkout Form Preview
        $this->drawText($img, $font, 11, 670, 322, $dark, 'Express Order Form');
        imagefilledrectangle($img, 670, 340, 876, 378, $surface);
        imagerectangle($img, 670, 340, 876, 378, $border);
        $this->drawText($img, $font, 10, 682, 364, $slate, 'Customer Name');

        imagefilledrectangle($img, 670, 392, 876, 430, $surface);
        imagerectangle($img, 670, 392, 876, 430, $border);
        $this->drawText($img, $font, 10, 682, 416, $slate, '017XXXXXXXX (Auto Lead)');

        imagefilledrectangle($img, 670, 444, 876, 488, $surface);
        imagerectangle($img, 670, 444, 876, 488, $border);
        $this->drawText($img, $font, 10, 682, 470, $slate, 'Delivery Address (COD)');

        // Submit Button
        imagefilledrectangle($img, 670, 510, 876, 560, $emerald);
        $this->drawText($img, $font, 12, 704, 540, $white, 'CONFIRM ORDER NOW');

        imagepng($img, $path, 6);
        imagedestroy($img);
    }

    /**
     * @param  array{0: int, 1: int, 2: int}  $c1
     * @param  array{0: int, 1: int, 2: int}  $c2
     */
    protected function generateAvatar(string $path, array $c1, array $c2, string $initials, ?string $font): void
    {
        $size = 240;
        $img = imagecreatetruecolor($size, $size);
        imageantialias($img, true);

        $this->fillGradient($img, $size, $size, $c1, $c2);

        $white = imagecolorallocate($img, 255, 255, 255);
        $soft = imagecolorallocatealpha($img, 255, 255, 255, 90);
        imagefilledellipse($img, 120, 120, 200, 200, $soft);
        // Silhouette head & shoulders
        imagefilledellipse($img, 120, 90, 74, 74, $white);
        imagefilledarc($img, 120, 215, 160, 130, 180, 360, $white, IMG_ARC_PIE);

        $badge = imagecolorallocate($img, $c2[0], $c2[1], $c2[2]);
        imagefilledellipse($img, 182, 182, 56, 56, $badge);
        $this->drawText($img, $font, 14, 170, 188, $white, $initials);

        imagepng($img, $path, 6);
        imagedestroy($img);
    }

    protected function generateAppIcon(string $path, int $size, ?string $font): void
    {
        $img = imagecreatetruecolor($size, $size);
        imageantialias($img, true);
        $this->fillGradient($img, $size, $size, [79, 70, 229], [14, 165, 233]);

        $white = imagecolorallocate($img, 255, 255, 255);
        $accent = imagecolorallocate($img, 250, 204, 21);

        // Stylized lightning / funnel mark
        $cx = (int) ($size / 2);
        $cy = (int) ($size / 2);
        $r = (int) ($size * 0.34);

        imagefilledpolygon($img, [
            $cx + (int) ($r * 0.1), $cy - $r,
            $cx - (int) ($r * 0.55), $cy + (int) ($r * 0.08),
            $cx - (int) ($r * 0.05), $cy + (int) ($r * 0.08),
            $cx - (int) ($r * 0.18), $cy + $r,
            $cx + (int) ($r * 0.55), $cy - (int) ($r * 0.08),
            $cx + (int) ($r * 0.05), $cy - (int) ($r * 0.08),
        ], $accent);

        if ($size >= 256) {
            $this->drawText($img, $font, 26, (int) ($size * 0.16), (int) ($size * 0.88), $white, 'FUNNELSAAS');
        }

        imagepng($img, $path, 6);
        imagedestroy($img);
    }

    /**
     * @param  array<string, mixed>  $spec
     */
    protected function generateProductCard(string $path, array $spec, ?string $font): void
    {
        $w = 720;
        $h = 540;
        $img = imagecreatetruecolor($w, $h);
        imageantialias($img, true);

        $this->fillGradient($img, $w, $h, $spec['c1'], $spec['c2']);

        $accent = imagecolorallocate($img, $spec['accent'][0], $spec['accent'][1], $spec['accent'][2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        $muted = imagecolorallocate($img, 226, 232, 240);
        $darkGlass = imagecolorallocatealpha($img, 15, 23, 42, 48);
        $softGlow = imagecolorallocatealpha($img, $spec['accent'][0], $spec['accent'][1], $spec['accent'][2], 96);

        // Background halo & decorative rings
        imagefilledellipse($img, 360, 230, 330, 330, $softGlow);
        imageellipse($img, 360, 230, 380, 380, imagecolorallocatealpha($img, 255, 255, 255, 105));

        $this->drawProductIllustration($img, (string) $spec['type'], $accent, $white);

        // Top badge
        imagefilledrectangle($img, 32, 28, 236, 62, $accent);
        $badgeTextColor = imagecolorallocate($img, 15, 23, 42);
        $this->drawText($img, $font, 11, 46, 51, $badgeTextColor, 'VERIFIED TEMPLATE');

        // Bottom caption glass bar
        imagefilledrectangle($img, 0, 412, $w, $h, $darkGlass);
        imagefilledrectangle($img, 32, 434, 42, 512, $accent);
        $this->drawText($img, $font, 22, 58, 470, $white, (string) $spec['label']);
        $this->drawText($img, $font, 13, 58, 504, $muted, (string) $spec['sub']);

        imagepng($img, $path, 6);
        imagedestroy($img);
    }

    protected function drawProductIllustration($img, string $type, int $accent, int $white): void
    {
        $dark = imagecolorallocate($img, 30, 41, 59);
        $lightGray = imagecolorallocate($img, 241, 245, 249);

        switch ($type) {
            case 'panjabi':
                // Tunic body & sleeves
                imagefilledpolygon($img, [255, 115, 465, 115, 535, 195, 495, 230, 455, 190, 455, 365, 265, 365, 265, 190, 225, 230, 185, 195], $white);
                imagefilledrectangle($img, 348, 125, 372, 255, $accent);
                imagefilledellipse($img, 360, 122, 60, 24, $accent);
                break;

            case 'book':
                imagefilledrectangle($img, 240, 115, 480, 355, $accent);
                imagefilledrectangle($img, 255, 128, 468, 342, $white);
                imagefilledrectangle($img, 275, 150, 355, 215, $accent);
                imagefilledrectangle($img, 370, 150, 448, 215, $dark);
                imagefilledrectangle($img, 275, 235, 448, 265, $dark);
                imagefilledrectangle($img, 275, 282, 448, 315, $accent);
                break;

            case 'speaker':
                imagefilledrectangle($img, 225, 150, 495, 325, $dark);
                imagerectangle($img, 225, 150, 495, 325, $accent);
                imagefilledellipse($img, 300, 238, 112, 112, $accent);
                imagefilledellipse($img, 300, 238, 60, 60, $dark);
                imagefilledellipse($img, 420, 238, 112, 112, $accent);
                imagefilledellipse($img, 420, 238, 60, 60, $dark);
                break;

            case 'attar':
                imagefilledpolygon($img, [330, 95, 390, 95, 410, 130, 310, 130], $accent);
                imagefilledrectangle($img, 344, 130, 376, 155, $accent);
                imagefilledpolygon($img, [285, 155, 435, 155, 465, 245, 425, 355, 295, 355, 255, 245], $white);
                imagefilledpolygon($img, [305, 180, 415, 180, 435, 245, 405, 335, 315, 335, 285, 245], $accent);
                break;

            case 'cover':
                for ($i = 0; $i < 4; $i++) {
                    $y = 140 + ($i * 50);
                    imagefilledrectangle($img, 250, $y, 470, $y + 38, $i % 2 === 0 ? $white : $lightGray);
                    imagerectangle($img, 250, $y, 470, $y + 38, $accent);
                }
                imagefilledarc($img, 360, 140, 220, 75, 180, 360, $accent, IMG_ARC_PIE);
                break;

            case 'rack':
                imagefilledrectangle($img, 240, 115, 254, 360, $white);
                imagefilledrectangle($img, 466, 115, 480, 360, $white);
                foreach ([155, 230, 305] as $y) {
                    imagefilledrectangle($img, 240, $y, 480, $y + 16, $accent);
                }
                break;

            case 'belt':
                imagefilledellipse($img, 360, 235, 230, 170, $accent);
                imagefilledellipse($img, 360, 235, 168, 110, $dark);
                imagefilledrectangle($img, 255, 200, 330, 270, $white);
                imagerectangle($img, 265, 210, 320, 260, $accent);
                break;

            case 'digital':
                imagefilledrectangle($img, 235, 145, 485, 315, $white);
                imagefilledrectangle($img, 250, 160, 470, 285, $dark);
                imagefilledpolygon($img, [345, 185, 375, 185, 375, 230, 398, 230, 360, 268, 322, 230, 345, 230], $accent);
                imagefilledrectangle($img, 210, 315, 510, 335, $accent);
                break;

            case 'herbal':
            case 'serum':
                imagefilledellipse($img, 360, 245, 175, 175, $accent);
                imagefilledrectangle($img, 315, 130, 405, 345, $white);
                imagefilledrectangle($img, 342, 95, 378, 130, $accent);
                imagefilledellipse($img, 360, 240, 70, 70, $accent);
                break;

            case 'massager':
                imagefilledellipse($img, 360, 210, 185, 140, $white);
                imagefilledellipse($img, 305, 290, 56, 70, $accent);
                imagefilledellipse($img, 342, 300, 56, 70, $accent);
                imagefilledellipse($img, 378, 300, 56, 70, $accent);
                imagefilledellipse($img, 415, 290, 56, 70, $accent);
                break;

            case 'oil':
            case 'honey':
                imagefilledrectangle($img, 325, 100, 395, 145, $accent);
                imagefilledrectangle($img, 280, 145, 440, 350, $white);
                imagefilledrectangle($img, 294, 185, 426, 332, $accent);
                break;

            case 'posture':
                imagefilledellipse($img, 360, 128, 60, 60, $white);
                imagefilledpolygon($img, [300, 172, 420, 172, 400, 330, 320, 330], $white);
                imagefilledrectangle($img, 348, 172, 372, 330, $accent);
                imagefilledrectangle($img, 310, 265, 410, 290, $accent);
                break;

            case 'solar':
                imagefilledrectangle($img, 250, 125, 470, 230, $dark);
                imagerectangle($img, 250, 125, 470, 230, $accent);
                imagefilledrectangle($img, 270, 245, 450, 345, $white);
                for ($row = 0; $row < 2; $row++) {
                    for ($col = 0; $col < 5; $col++) {
                        imagefilledellipse($img, 296 + ($col * 32), 275 + ($row * 40), 18, 18, $accent);
                    }
                }
                break;
        }
    }

    /**
     * @param  array{0: int, 1: int, 2: int}  $top
     * @param  array{0: int, 1: int, 2: int}  $bottom
     */
    protected function fillGradient($img, int $w, int $h, array $top, array $bottom): void
    {
        for ($y = 0; $y < $h; $y++) {
            $ratio = $y / max(1, $h - 1);
            $r = (int) round($top[0] + (($bottom[0] - $top[0]) * $ratio));
            $g = (int) round($top[1] + (($bottom[1] - $top[1]) * $ratio));
            $b = (int) round($top[2] + (($bottom[2] - $top[2]) * $ratio));
            $color = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $w, $y, $color);
        }
    }

    protected function drawText($img, ?string $font, int $size, int $x, int $y, int $color, string $text): void
    {
        if ($font && function_exists('imagettftext')) {
            @imagettftext($img, $size, 0, $x, $y, $color, $font, $text);

            return;
        }

        imagestring($img, 5, $x, max(2, $y - 16), $text, $color);
    }
}
