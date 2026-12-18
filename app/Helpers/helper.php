<?php

use App\Models\Order;
use App\Models\Setting;
use App\Models\PaymentTransaction;

if(!function_exists('total_recharge_amount')){
    function total_recharge_amount(){
        return PaymentTransaction::where('user_id',auth()->user()->id)->get()->sum('amount');
    }
}


if(!function_exists('total_order_amount')){
    function total_order_amount(){
        return Order::where('user_id',auth()->user()->id)->get()->sum('amount');
    }
}

if(!function_exists('total_amount')){
    function total_amount(){
        return total_recharge_amount()-total_order_amount();
    }
}

if(!function_exists('file_cost')){
    function file_cost(){
        $setting=Setting::get()->first();
        return number_format($setting?->amount,2);
    }
}

if(!function_exists('able_to_work')){
    function able_to_work(){
        $setting=Setting::get()->first();
        if(total_amount()>=$setting?->amount){
        
            return true;
        }else{
        
            return false;
        }
       
    }
}

if (!function_exists('generate_qr_code_base64')) {
    /**
     * Generate a base64-encoded PNG QR code, falling back to GD when imagick is unavailable.
     */
    function generate_qr_code_base64(string $content, int $size = 150): string
    {
        if (extension_loaded('imagick')) {
            return base64_encode(
                \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                    ->size($size)
                    ->generate($content)
            );
        }

        if (!extension_loaded('gd')) {
            throw new \RuntimeException('Either the imagick or gd PHP extension is required to generate PNG QR codes.');
        }

        $qrCode = \BaconQrCode\Encoder\Encoder::encode(
            $content,
            \BaconQrCode\Common\ErrorCorrectionLevel::L(),
            'UTF-8'
        );
        $matrix = $qrCode->getMatrix();
        $matrixWidth = $matrix->getWidth();
        $matrixHeight = $matrix->getHeight();

        $margin = 1;
        $totalModules = $matrixWidth + ($margin * 2);
        $moduleSize = max(1, (int) floor($size / $totalModules));
        $canvasSize = max($size, $totalModules * $moduleSize);

        $image = imagecreatetruecolor($canvasSize, $canvasSize);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        imagefilledrectangle($image, 0, 0, $canvasSize - 1, $canvasSize - 1, $white);

        $offsetX = (int) floor(($canvasSize - ($matrixWidth * $moduleSize)) / 2);
        $offsetY = (int) floor(($canvasSize - ($matrixHeight * $moduleSize)) / 2);

        for ($y = 0; $y < $matrixHeight; $y++) {
            for ($x = 0; $x < $matrixWidth; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $x1 = $offsetX + ($x * $moduleSize);
                    $y1 = $offsetY + ($y * $moduleSize);
                    imagefilledrectangle(
                        $image,
                        $x1,
                        $y1,
                        $x1 + $moduleSize - 1,
                        $y1 + $moduleSize - 1,
                        $black
                    );
                }
            }
        }

        if ($canvasSize !== $size) {
            $resized = imagecreatetruecolor($size, $size);
            imagecopyresized($resized, $image, 0, 0, 0, 0, $size, $size, $canvasSize, $canvasSize);
            imagedestroy($image);
            $image = $resized;
        }

        ob_start();
        imagepng($image);
        $pngData = ob_get_clean();
        imagedestroy($image);

        return base64_encode($pngData);
    }
}

if (!function_exists('service_media_url')) {
    function service_media_url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        } elseif (str_starts_with($normalized, 'public/')) {
            $normalized = substr($normalized, strlen('public/'));
        }

        return route('service.media', ['path' => $normalized]);
    }
}

if (!function_exists('normalize_fa_icon_class')) {
    function normalize_fa_icon_class(?string $value, string $default): string
    {
        $trimmed = trim(preg_replace('/\s+/', ' ', (string) $value));

        if ($trimmed !== '' && preg_match('/^(fa|fas|far|fab)\s+fa-[a-z0-9-]+$/i', $trimmed)) {
            return strtolower($trimmed);
        }

        return $default;
    }
}

if (!function_exists('fa_sidebar_icon_class')) {
    function fa_sidebar_icon_class(string $iconClass): string
    {
        $parts = preg_split('/\s+/', trim($iconClass));
        if (!$parts || count($parts) < 2) {
            return $iconClass;
        }

        if (in_array('fa-fw', $parts, true)) {
            return implode(' ', $parts);
        }

        return $parts[0] . ' fa-fw ' . implode(' ', array_slice($parts, 1));
    }
}




