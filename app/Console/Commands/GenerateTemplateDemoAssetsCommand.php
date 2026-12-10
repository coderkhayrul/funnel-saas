<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateTemplateDemoAssetsCommand extends Command
{
    protected $signature = 'templates:generate-demo-assets';

    protected $description = 'Generate high-contrast Upsell-style marketing thumbnails, product demo images, showcase scenes, and avatars for all 15 funnel templates';

    public function handle(): int
    {
        if (! extension_loaded('gd')) {
            $this->error('PHP GD extension is required to generate template demo PNG images.');

            return self::FAILURE;
        }

        $thumbnailsDir = public_path('images/demo/thumbnails');
        $templatesDir = public_path('images/demo/templates');
        $avatarsDir = public_path('images/demo/avatars');
        File::ensureDirectoryExists($thumbnailsDir);
        File::ensureDirectoryExists($templatesDir);
        File::ensureDirectoryExists($avatarsDir);

        $font = $this->findFont();

        $avatars = [
            'customer-1.png' => [[79, 70, 229], [56, 189, 248], 'TA'],
            'customer-2.png' => [[16, 185, 129], [4, 120, 87], 'NJ'],
            'customer-3.png' => [[245, 158, 11], [217, 119, 6], 'MH'],
            'customer-4.png' => [[236, 72, 153], [190, 24, 93], 'SR'],
            'customer-5.png' => [[14, 165, 233], [3, 105, 161], 'RK'],
            'customer-6.png' => [[139, 92, 246], [91, 33, 182], 'FI'],
        ];

        foreach ($avatars as $file => [$c1, $c2, $initials]) {
            $this->generateAvatar($avatarsDir . DIRECTORY_SEPARATOR . $file, $c1, $c2, $initials, $font);
        }

        $specs = [
            'panjabi-royal' => ['type' => 'panjabi', 'niche' => 'FASHION & APPAREL', 'badge' => '32% OFF • EID DEAL', 'price' => 'BDT 1,490', 'c1' => [107, 15, 26], 'c2' => [34, 8, 16], 'accent' => [212, 175, 55], 'title' => 'ROYAL EID PANJABI', 'sub' => '100% Egyptian Cotton & Silk Embroidery', 'detail' => 'BREATHABLE FABRIC & SNAP BUTTONS'],
            'intelligence-book-combo' => ['type' => 'book', 'niche' => 'BOOKS & EDUCATION', 'badge' => '38% OFF • KIDS COMBO', 'price' => 'BDT 890', 'c1' => [30, 58, 138], 'c2' => [15, 23, 42], 'accent' => [250, 204, 21], 'title' => 'SMART KIDS SOUND BOOK', 'sub' => 'Touch Audio Bangla, English & Arabic Combo', 'detail' => 'SCREEN-FREE EARLY LEARNING PAGES'],
            'portable-speaker-pro' => ['type' => 'speaker', 'niche' => 'GADGETS & TECH', 'badge' => '25% OFF • 24H BASS', 'price' => 'BDT 1,290', 'c1' => [15, 23, 42], 'c2' => [2, 6, 23], 'accent' => [56, 189, 248], 'title' => 'PRO BASS SPEAKER X9', 'sub' => '24H Battery • Dual Driver • IPX6 Waterproof', 'detail' => '360° DEEP BASS ACOUSTIC CHAMBER'],
            'royal-attar-perfume' => ['type' => 'attar', 'niche' => 'ATTAR & PERFUME', 'badge' => 'GIFT BOX • 24H OUD', 'price' => 'BDT 750', 'c1' => [24, 20, 18], 'c2' => [56, 40, 14], 'accent' => [234, 179, 8], 'title' => 'ROYAL OUD & MUSK ATTAR', 'sub' => 'Alcohol-Free 24H Longevity Gift Collection', 'detail' => 'TOP • HEART • BASE FRAGRANCE PYRAMID'],
            'food-safety-cover' => ['type' => 'cover', 'niche' => 'HOME & KITCHEN', 'badge' => '5-LAYER HYGIENE LOCK', 'price' => 'BDT 690', 'c1' => [6, 95, 70], 'c2' => [4, 47, 46], 'accent' => [52, 211, 153], 'title' => '5-LAYER FOOD SAFETY COVER', 'sub' => 'Dust & Fly Shield • Thermal Dining Lock', 'detail' => 'STACKABLE BPA-FREE KITCHEN ORGANIZER'],
            'iron-dish-rack' => ['type' => 'rack', 'niche' => 'HOME & KITCHEN', 'badge' => 'RUST-PROOF • 40KG HOLD', 'price' => 'BDT 1,650', 'c1' => [51, 65, 85], 'c2' => [15, 23, 42], 'accent' => [249, 115, 22], 'title' => '3-TIER IRON DISH RACK', 'sub' => 'Anti-Rust Carbon Steel • Auto Drain Tray', 'detail' => 'HEAVY-DUTY SINK COUNTERTOP STAND'],
            'luxury-leather-belt' => ['type' => 'belt', 'niche' => 'FASHION & APPAREL', 'badge' => '5YR CRACK WARRANTY', 'price' => 'BDT 950', 'c1' => [67, 20, 7], 'c2' => [28, 15, 8], 'accent' => [217, 119, 6], 'title' => 'EXECUTIVE LEATHER BELT', 'sub' => 'Genuine Cowhide • Auto-Lock Zinc Buckle', 'detail' => 'GIFT BOX EDITION & METAL BUCKLE'],
            'digital-bundle-pro' => ['type' => 'digital', 'niche' => 'DIGITAL PRODUCTS', 'badge' => 'INSTANT DOWNLOAD • NO COD FEE', 'price' => 'BDT 490', 'c1' => [79, 70, 229], 'c2' => [49, 46, 129], 'accent' => [168, 85, 247], 'title' => 'DIGITAL CREATOR MEGA PACK', 'sub' => '5000+ Templates • Courses • Instant Access', 'detail' => 'LIFETIME CLOUD DOWNLOAD & UPDATES'],
            'herbal-sugar-infusion' => ['type' => 'herbal', 'niche' => 'HEALTH & HERBAL', 'badge' => '100% NATURAL HERBS', 'price' => 'BDT 790', 'c1' => [20, 83, 45], 'c2' => [5, 46, 22], 'accent' => [132, 204, 22], 'title' => 'HERBAL SUGAR BALANCE TEA', 'sub' => 'Bitter Melon, Cinnamon & Moringa Blend', 'detail' => 'MORNING & EVENING NATURAL WELLNESS'],
            'smart-scalp-massager' => ['type' => 'massager', 'niche' => 'HEALTH & HERBAL', 'badge' => 'IPX7 WATERPROOF • 4-HEAD', 'price' => 'BDT 1,190', 'c1' => [13, 148, 136], 'c2' => [17, 94, 89], 'accent' => [103, 232, 249], 'title' => '3D SMART SCALP MASSAGER', 'sub' => '4 Silicone Kneading Heads • USB-C Fast Charge', 'detail' => 'DEEP FOLLICLE STIMULATION & RELAX'],
            'stress-relief-oil' => ['type' => 'oil', 'niche' => 'HEALTH & HERBAL', 'badge' => 'SLEEP & MIGRAINE CARE', 'price' => 'BDT 590', 'c1' => [88, 28, 135], 'c2' => [46, 16, 101], 'accent' => [192, 132, 252], 'title' => 'AROMA STRESS RELIEF OIL', 'sub' => 'French Lavender, Rosemary & Peppermint Roll', 'detail' => 'INSTANT CALM, SLEEP & MIGRAINE SOOTHER'],
            'organic-honey-combo' => ['type' => 'honey', 'niche' => 'ORGANIC FOOD', 'badge' => 'BCSIR LAB CERTIFIED', 'price' => 'BDT 890', 'c1' => [146, 64, 14], 'c2' => [69, 26, 3], 'accent' => [251, 191, 36], 'title' => 'SUNDARBAN HONEY & KALOJIRA', 'sub' => 'Raw Unfiltered Kholisha Honey + Black Seed', 'detail' => '100% PURE RAW JAR COMBO'],
            'posture-corrector-belt' => ['type' => 'posture', 'niche' => 'HEALTH & HERBAL', 'badge' => 'SPINE ALIGNMENT PRO', 'price' => 'BDT 750', 'c1' => [3, 105, 161], 'c2' => [12, 74, 110], 'accent' => [56, 189, 248], 'title' => 'ORTHOPEDIC POSTURE BRACE', 'sub' => 'Dual Lumbar & Clavicle Alignment Belt', 'detail' => 'OFFICE, STUDY & DRIVING BACK SUPPORT'],
            'solar-motion-light' => ['type' => 'solar', 'niche' => 'GADGETS & TECH', 'badge' => '120 LED • ZERO BILL', 'price' => 'BDT 990', 'c1' => [17, 24, 39], 'c2' => [3, 7, 18], 'accent' => [250, 204, 21], 'title' => '120 LED SOLAR SECURITY LAMP', 'sub' => 'Radar Motion Sensor • IP65 Stormproof', 'detail' => 'AUTO NIGHT LIGHT • 3 SENSOR MODES'],
            'herbal-hair-serum' => ['type' => 'serum', 'niche' => 'HEALTH & HERBAL', 'badge' => '15 & 30 DAY RESULTS', 'price' => 'BDT 850', 'c1' => [22, 101, 52], 'c2' => [6, 78, 59], 'accent' => [245, 158, 11], 'title' => 'HERBAL ANTI-HAIRFALL SERUM', 'sub' => 'Redensyl, Bhringraj & Rosemary Root Tonic', 'detail' => '15-DAY & 30-DAY ROOT STRENGTH FORMULA'],
        ];

        foreach ($specs as $slug => $spec) {
            // Card marketing thumbnail: public/images/demo/thumbnails/{slug}.png
            $this->generateMarketingThumbnail($thumbnailsDir . DIRECTORY_SEPARATOR . "{$slug}.png", $spec, $font);

            // Clean hero product demo visual: public/images/demo/templates/{slug}.png
            $this->generateSceneImage($templatesDir . DIRECTORY_SEPARATOR . "{$slug}.png", 800, 600, $spec, true, $font);

            // Also generate -hero.png and -showcase.png for rich multi-section showcase blocks
            $this->generateSceneImage($templatesDir . DIRECTORY_SEPARATOR . "{$slug}-hero.png", 800, 600, $spec, true, $font);
            $this->generateSceneImage($templatesDir . DIRECTORY_SEPARATOR . "{$slug}-showcase.png", 800, 520, $spec, false, $font);
        }

        $this->info('Generated 15 marketing thumbnails, 45 template demo/showcase PNGs, and 6 customer avatars.');

        return self::SUCCESS;
    }

    protected function findFont(): ?string
    {
        foreach ([
            'C:\\Windows\\Fonts\\segoeuib.ttf',
            'C:\\Windows\\Fonts\\arialbd.ttf',
            'C:\\Windows\\Fonts\\arial.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        ] as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $spec
     */
    protected function generateMarketingThumbnail(string $path, array $spec, ?string $font): void
    {
        $w = 760;
        $h = 480;
        $img = imagecreatetruecolor($w, $h);
        imageantialias($img, true);

        $this->fillGradient($img, $w, $h, $spec['c1'], $spec['c2']);

        $accent = imagecolorallocate($img, $spec['accent'][0], $spec['accent'][1], $spec['accent'][2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        $dark = imagecolorallocate($img, 15, 23, 42);
        $muted = imagecolorallocate($img, 226, 232, 240);
        $cardGlass = imagecolorallocatealpha($img, 15, 23, 42, 46);
        $halo = imagecolorallocatealpha($img, $spec['accent'][0], $spec['accent'][1], $spec['accent'][2], 90);

        // Top Accent Strip
        imagefilledrectangle($img, 0, 0, $w, 10, $accent);

        // Right-side visual halo + product illustration
        $cx = 555;
        $cy = 240;
        imagefilledellipse($img, $cx, $cy, 290, 290, $halo);
        imageellipse($img, $cx, $cy, 335, 335, imagecolorallocatealpha($img, 255, 255, 255, 105));
        $this->drawArtwork($img, (string) $spec['type'], $cx, $cy, $accent, $white, $dark);

        // Left-side marketing copy card
        imagefilledrectangle($img, 28, 36, 404, 444, $cardGlass);
        imagerectangle($img, 28, 36, 404, 444, imagecolorallocatealpha($img, 255, 255, 255, 105));

        // Category pill
        imagefilledrectangle($img, 48, 58, 280, 90, $accent);
        $this->drawText($img, $font, 10, 62, 79, $dark, (string) $spec['niche']);

        // Bold product headline (wrapped across 2 lines cleanly)
        $words = explode(' ', (string) $spec['title']);
        $line1 = implode(' ', array_slice($words, 0, 2));
        $line2 = implode(' ', array_slice($words, 2));
        $this->drawText($img, $font, 22, 48, 146, $white, $line1);
        if ($line2 !== '') {
            $this->drawText($img, $font, 22, 48, 182, $accent, $line2);
        }

        // Subtitle
        $this->drawText($img, $font, 10, 48, 222, $muted, substr((string) $spec['sub'], 0, 38));

        // Discount / Highlight Pill
        imagefilledrectangle($img, 48, 252, 344, 292, imagecolorallocate($img, 16, 185, 129));
        $this->drawText($img, $font, 11, 64, 278, $white, (string) $spec['badge']);

        // Price & Quick Funnel CTA preview pill
        imagefilledrectangle($img, 48, 324, 378, 412, $white);
        $this->drawText($img, $font, 10, 64, 352, $dark, '1-STEP COD FUNNEL TEMPLATE');
        $this->drawText($img, $font, 20, 64, 392, imagecolorallocate($img, $spec['c1'][0], $spec['c1'][1], $spec['c1'][2]), (string) $spec['price']);

        imagepng($img, $path, 6);
        imagedestroy($img);
    }

    /**
     * @param  array{0: int, 1: int, 2: int}  $c1
     * @param  array{0: int, 1: int, 2: int}  $c2
     */
    protected function generateAvatar(string $path, array $c1, array $c2, string $initials, ?string $font): void
    {
        $size = 200;
        $img = imagecreatetruecolor($size, $size);
        imageantialias($img, true);

        $this->fillGradient($img, $size, $size, $c1, $c2);

        $white = imagecolorallocate($img, 255, 255, 255);
        $ring = imagecolorallocatealpha($img, 255, 255, 255, 85);
        imagefilledellipse($img, 100, 100, 174, 174, $ring);
        imagefilledellipse($img, 100, 74, 58, 58, $white);
        imagefilledarc($img, 100, 180, 134, 108, 180, 360, $white, IMG_ARC_PIE);

        $badge = imagecolorallocate($img, $c2[0], $c2[1], $c2[2]);
        imagefilledellipse($img, 152, 152, 46, 46, $badge);
        $this->drawText($img, $font, 12, 141, 158, $white, $initials);

        imagepng($img, $path, 6);
        imagedestroy($img);
    }

    /**
     * @param  array<string, mixed>  $spec
     */
    protected function generateSceneImage(string $path, int $w, int $h, array $spec, bool $isHero, ?string $font): void
    {
        $img = imagecreatetruecolor($w, $h);
        imageantialias($img, true);

        $c1 = $isHero ? $spec['c1'] : $spec['c2'];
        $c2 = $isHero ? $spec['c2'] : $spec['c1'];
        $this->fillGradient($img, $w, $h, $c1, $c2);

        $accent = imagecolorallocate($img, $spec['accent'][0], $spec['accent'][1], $spec['accent'][2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        $muted = imagecolorallocate($img, 226, 232, 240);
        $dark = imagecolorallocate($img, 15, 23, 42);
        $glow = imagecolorallocatealpha($img, $spec['accent'][0], $spec['accent'][1], $spec['accent'][2], 95);
        $glass = imagecolorallocatealpha($img, 15, 23, 42, 42);
        $ring = imagecolorallocatealpha($img, 255, 255, 255, 102);

        $centerX = $isHero ? (int) ($w * 0.5) : (int) ($w * 0.34);
        $centerY = $isHero ? (int) ($h * 0.42) : (int) ($h * 0.48);

        imagefilledellipse($img, $centerX, $centerY, 310, 310, $glow);
        imageellipse($img, $centerX, $centerY, 370, 370, $ring);

        $this->drawArtwork($img, (string) $spec['type'], $centerX, $centerY, $accent, $white, $dark);

        if ($isHero) {
            imagefilledrectangle($img, 36, 30, 260, 66, $accent);
            $this->drawText($img, $font, 11, 50, 54, $dark, '100% AUTHENTIC EDITION');

            imagefilledrectangle($img, 0, $h - 132, $w, $h, $glass);
            imagefilledrectangle($img, 36, $h - 108, 46, $h - 24, $accent);
            $this->drawText($img, $font, 23, 64, $h - 70, $white, (string) $spec['title']);
            $this->drawText($img, $font, 13, 64, $h - 34, $muted, (string) $spec['sub']);
        } else {
            imagefilledrectangle($img, 455, 58, 760, $h - 58, $glass);
            imagerectangle($img, 455, 58, 760, $h - 58, $accent);
            imagefilledrectangle($img, 478, 86, 736, 122, $accent);
            $this->drawText($img, $font, 10, 490, 110, $dark, 'QUALITY & FEATURE PROOF');
            $this->drawText($img, $font, 15, 478, 168, $white, (string) $spec['title']);

            for ($row = 0; $row < 3; $row++) {
                $ry = 204 + ($row * 72);
                imagefilledrectangle($img, 478, $ry, 736, $ry + 52, imagecolorallocatealpha($img, 255, 255, 255, 110));
                imagefilledellipse($img, 504, $ry + 26, 24, 24, $accent);
                $label = $row === 0 ? 'LAB & QUALITY TESTED' : ($row === 1 ? 'CASH ON DELIVERY READY' : (string) $spec['detail']);
                $this->drawText($img, $font, 10, 526, $ry + 32, $white, substr($label, 0, 24));
            }
        }

        imagepng($img, $path, 6);
        imagedestroy($img);
    }

    protected function drawArtwork($img, string $type, int $cx, int $cy, int $accent, int $white, int $dark): void
    {
        switch ($type) {
            case 'panjabi':
                imagefilledpolygon($img, [$cx - 100, $cy - 115, $cx + 100, $cy - 115, $cx + 165, $cy - 40, $cx + 125, $cy - 5, $cx + 90, $cy - 40, $cx + 90, $cy + 120, $cx - 90, $cy + 120, $cx - 90, $cy - 40, $cx - 125, $cy - 5, $cx - 165, $cy - 40], $white);
                imagefilledrectangle($img, $cx - 12, $cy - 105, $cx + 12, $cy + 25, $accent);
                imagefilledellipse($img, $cx, $cy - 108, 56, 22, $accent);
                break;

            case 'book':
                imagefilledrectangle($img, $cx - 115, $cy - 115, $cx + 115, $cy + 115, $accent);
                imagefilledrectangle($img, $cx - 100, $cy - 100, $cx + 100, $cy + 100, $white);
                imagefilledrectangle($img, $cx - 80, $cy - 80, $cx - 8, $cy - 12, $accent);
                imagefilledrectangle($img, $cx + 8, $cy - 80, $cx + 80, $cy - 12, $dark);
                imagefilledrectangle($img, $cx - 80, $cy + 10, $cx + 80, $cy + 40, $dark);
                imagefilledrectangle($img, $cx - 80, $cy + 56, $cx + 80, $cy + 84, $accent);
                break;

            case 'speaker':
                imagefilledrectangle($img, $cx - 130, $cy - 82, $cx + 130, $cy + 82, $dark);
                imagerectangle($img, $cx - 130, $cy - 82, $cx + 130, $cy + 82, $accent);
                imagefilledellipse($img, $cx - 58, $cy, 108, 108, $accent);
                imagefilledellipse($img, $cx - 58, $cy, 56, 56, $dark);
                imagefilledellipse($img, $cx + 58, $cy, 108, 108, $accent);
                imagefilledellipse($img, $cx + 58, $cy, 56, 56, $dark);
                break;

            case 'attar':
                imagefilledpolygon($img, [$cx - 28, $cy - 135, $cx + 28, $cy - 135, $cx + 46, $cy - 100, $cx - 46, $cy - 100], $accent);
                imagefilledrectangle($img, $cx - 16, $cy - 100, $cx + 16, $cy - 75, $accent);
                imagefilledpolygon($img, [$cx - 72, $cy - 75, $cx + 72, $cy - 75, $cx + 100, $cy + 12, $cx + 64, $cy + 118, $cx - 64, $cy + 118, $cx - 100, $cy + 12], $white);
                imagefilledpolygon($img, [$cx - 52, $cy - 52, $cx + 52, $cy - 52, $cx + 74, $cy + 12, $cx + 44, $cy + 98, $cx - 44, $cy + 98, $cx - 74, $cy + 12], $accent);
                break;

            case 'cover':
                imagefilledarc($img, $cx, $cy - 85, 210, 74, 180, 360, $accent, IMG_ARC_PIE);
                for ($i = 0; $i < 4; $i++) {
                    $y = ($cy - 85) + ($i * 48);
                    imagefilledrectangle($img, $cx - 105, $y, $cx + 105, $y + 38, $white);
                    imagerectangle($img, $cx - 105, $y, $cx + 105, $y + 38, $accent);
                }
                break;

            case 'rack':
                imagefilledrectangle($img, $cx - 115, $cy - 115, $cx - 101, $cy + 115, $white);
                imagefilledrectangle($img, $cx + 101, $cy - 115, $cx + 115, $cy + 115, $white);
                foreach ([-80, -8, 64] as $offset) {
                    imagefilledrectangle($img, $cx - 115, $cy + $offset, $cx + 115, $cy + $offset + 18, $accent);
                }
                break;

            case 'belt':
                imagefilledellipse($img, $cx, $cy, 220, 162, $accent);
                imagefilledellipse($img, $cx, $cy, 158, 102, $dark);
                imagefilledrectangle($img, $cx - 102, $cy - 34, $cx - 28, $cy + 34, $white);
                imagerectangle($img, $cx - 92, $cy - 24, $cx - 38, $cy + 24, $accent);
                break;

            case 'digital':
                imagefilledrectangle($img, $cx - 120, $cy - 85, $cx + 120, $cy + 75, $white);
                imagefilledrectangle($img, $cx - 104, $cy - 69, $cx + 104, $cy + 49, $dark);
                imagefilledpolygon($img, [$cx - 15, $cy - 45, $cx + 15, $cy - 45, $cx + 15, $cy, $cx + 38, $cy, $cx, $cy + 38, $cx - 38, $cy, $cx - 15, $cy], $accent);
                imagefilledrectangle($img, $cx - 140, $cy + 75, $cx + 140, $cy + 94, $accent);
                break;

            case 'herbal':
            case 'serum':
                imagefilledellipse($img, $cx, $cy + 15, 175, 175, $accent);
                imagefilledrectangle($img, $cx - 45, $cy - 95, $cx + 45, $cy + 110, $white);
                imagefilledrectangle($img, $cx - 18, $cy - 128, $cx + 18, $cy - 95, $accent);
                imagefilledellipse($img, $cx, $cy + 10, 68, 68, $accent);
                break;

            case 'massager':
                imagefilledellipse($img, $cx, $cy - 25, 180, 132, $white);
                foreach ([-54, -18, 18, 54] as $dx) {
                    imagefilledellipse($img, $cx + $dx, $cy + 58, 50, 64, $accent);
                }
                break;

            case 'oil':
            case 'honey':
                imagefilledrectangle($img, $cx - 36, $cy - 128, $cx + 36, $cy - 82, $accent);
                imagefilledrectangle($img, $cx - 80, $cy - 82, $cx + 80, $cy + 118, $white);
                imagefilledrectangle($img, $cx - 64, $cy - 42, $cx + 64, $cy + 98, $accent);
                break;

            case 'posture':
                imagefilledellipse($img, $cx, $cy - 100, 56, 56, $white);
                imagefilledpolygon($img, [$cx - 60, $cy - 56, $cx + 60, $cy - 56, $cx + 42, $cy + 98, $cx - 42, $cy + 98], $white);
                imagefilledrectangle($img, $cx - 12, $cy - 56, $cx + 12, $cy + 98, $accent);
                imagefilledrectangle($img, $cx - 50, $cy + 34, $cx + 50, $cy + 58, $accent);
                break;

            case 'solar':
                imagefilledrectangle($img, $cx - 110, $cy - 108, $cx + 110, $cy - 8, $dark);
                imagerectangle($img, $cx - 110, $cy - 108, $cx + 110, $cy - 8, $accent);
                imagefilledrectangle($img, $cx - 90, $cy + 8, $cx + 90, $cy + 108, $white);
                for ($r = 0; $r < 2; $r++) {
                    for ($c = 0; $c < 5; $c++) {
                        imagefilledellipse($img, ($cx - 64) + ($c * 32), ($cy + 38) + ($r * 40), 18, 18, $accent);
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
