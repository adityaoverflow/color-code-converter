<?php

namespace WsPackages\ColorCodeConverter\Tests\Feature;

use WsPackages\ColorCodeConverter\Services\ColorCodeConverter;
use WsPackages\ColorCodeConverter\Tests\TestCase;

class ColorConverterTest extends TestCase
{
    public function test_a_basic_request()
    {
        $color_code = new ColorCodeConverter();
        $rgb_color = $color_code->convertHexToRgba('#d43533', 0.15);

        $this->assertEquals('rgba(212,53,51,0.15)', $rgb_color);
    }
}