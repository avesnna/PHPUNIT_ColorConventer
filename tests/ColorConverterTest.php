<?php
require __DIR__ . '/../vendor/autoload.php';
use PHPUnit\Framework\TestCase;
use App\ColorConverter;

class ColorConverterTest extends TestCase
{
    private ColorConverter $converter;

    protected function setUp(): void
    {
        $this->converter = new ColorConverter();
    }

    public function testHexToRgbValid()
    {
        $result = $this->converter->hexToRgb("#FFA500");

        $this->assertEquals([
            'r' => 255,
            'g' => 165,
            'b' => 0
        ], $result);
    }

    public function testHexToRgbWithoutHash()
    {
        $result = $this->converter->hexToRgb("00FF00");

        $this->assertEquals([
            'r' => 0,
            'g' => 255,
            'b' => 0
        ], $result);
    }

    public function testHexToRgbInvalidLength()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->converter->hexToRgb("FFF");
    }

    public function testHexToRgbInvalidCharacters()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->converter->hexToRgb("#GGHHHH");
    }

    public function testRgbToHexValid()
    {
        $hex = $this->converter->rgbToHex(255, 0, 128);
        $this->assertEquals("#FF0080", $hex);
    }

    public function testRgbToHexOutOfRange()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->converter->rgbToHex(-10, 300, 256);
    }
}
