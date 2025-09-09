<?php

use TCPDFBarcode;

if (!function_exists('generate_barcode')) {
    /**
     * Generate Code-128 barcode PNG (atau Base64) menggunakan TCPDF.
     *
     * @param string $code      The code / data to encode.
     * @param bool   $drawText  Draw human-readable text under the bars (uses GD).
     * @param bool   $asBase64  Return Base64 (true) or raw PNG bytes (false).
     *
     * @return string Raw PNG bytes or Base64-encoded PNG, depending on $asBase64
     */
    function generate_barcode(string $code, bool $drawText = true, bool $asBase64 = false): string
    {
        // Generate barcode using TCPDF
        $barcode = new TCPDFBarcode($code, 'C128');

        // Raw PNG without text
        $pngData = $barcode->getBarcodePngData(2, 40, [0,0,0]);

        // Optional human-readable label (requires GD)
        if ($drawText && function_exists('imagecreatefromstring')) {
            $src = imagecreatefromstring($pngData);
            if ($src !== false) {
                $w = imagesx($src);
                $h = imagesy($src);

                $font   = 3;
                $padY   = 4;
                $textW  = imagefontwidth($font) * strlen($code);
                $textH  = imagefontheight($font);
                $labelH = $textH + ($padY * 2);

                $dst = imagecreatetruecolor($w, $h + $labelH);

                $white = imagecolorallocate($dst, 255, 255, 255);
                imagefilledrectangle($dst, 0, 0, $w, $h + $labelH, $white);

                imagecopy($dst, $src, 0, 0, 0, 0, $w, $h);

                $black = imagecolorallocate($dst, 0, 0, 0);
                $textX = (int) max(0, ($w - $textW) / 2);
                $textY = $h + $padY;
                imagestring($dst, $font, $textX, $textY, $code, $black);

                ob_start();
                imagepng($dst);
                $pngData = ob_get_clean();

                imagedestroy($dst);
                imagedestroy($src);
            }
        }

        return $asBase64 ? base64_encode($pngData) : $pngData;
    }
}