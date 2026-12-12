<?php

namespace App\Tests\Entity;

use App\Entity\Measurement;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MeasurementTest extends TestCase
{
    public static function dataGetFahrenheit(): array
    {
        return [
            ['0', '32'],
            ['-100', '-148'],
            ['100', '212'],
            ['0.5', '32.9'],
            ['-0.5', '31.1'],
            ['10', '50'],
            ['-40', '-40'],
            ['25', '77'],
            ['12.5', '54.5'],
            ['36.5', '97.7'],
        ];
    }

    #[DataProvider('dataGetFahrenheit')]
    public function testGetFahrenheit(string $celsius, string $expectedFahrenheit ): void
    {
        $measurement = new Measurement();
        $measurement->setCelsius(ceil($celsius));
        $this->assertSame($expectedFahrenheit,$measurement->getFahrenheit());
    }
}
