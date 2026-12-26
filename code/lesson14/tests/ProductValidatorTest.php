<?php
declare(strict_types=1);

namespace Tests;

use App\Model\ProductValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ProductValidatorTest extends TestCase
{
    public function testAcceptsValidProduct(): void
    {
        $validator = new ProductValidator();                                      // Arrange
        $errors = $validator->validate(['name' => 'ក្តារចុច', 'price' => '15.50', 'stock' => '3']); // Act
        self::assertSame([], $errors);                                            // Assert
    }

    #[DataProvider('invalidPrices')]
    public function testRejectsInvalidPrice(string $price): void
    {
        $errors = (new ProductValidator())->validate(['name' => 'A', 'price' => $price, 'stock' => '1']);
        self::assertArrayHasKey('price', $errors);
    }

    public static function invalidPrices(): array
    {
        return [
            'empty' => [''],
            'negative' => ['-5'],
            'text' => ['abc'],
            'three decimals' => ['1.234'],
        ];
    }
}
