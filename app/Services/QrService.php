<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrService
{
    /**
     * Dibuja el QR como SVG: se imprime nítido a cualquier tamaño.
     */
    public function svg(string $texto): string
    {
        return (new QRCode(new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => false,
            'svgAddXmlHeader' => false,
            'eccLevel' => EccLevel::M, // Se lee aunque se dañe cerca del 15 %
            'connectPaths' => true,
            'drawLightModules' => false,
        ])))->render($texto);
    }
}