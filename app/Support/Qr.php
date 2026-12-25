<?php

namespace App\Support;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\SvgWriter;

class Qr
{
    private static function builder(string $data, int $size): Builder
    {
        return new Builder(
            writer: new SvgWriter(),
            data: $data,
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: $size,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        );
    }

    /**
     * Return the QR code as an SVG string.
     */
    public static function svg(string $data, int $size = 200): string
    {
        return self::builder($data, $size)->build()->getString();
    }

    /**
     * Return the QR code as a base64 data URI for use in an <img> tag.
     */
    public static function dataUri(string $data, int $size = 200): string
    {
        return self::builder($data, $size)->build()->getDataUri();
    }
}
