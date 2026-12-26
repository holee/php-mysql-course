<?php
declare(strict_types=1);

namespace App\Exception;

final class InvalidProduct extends \DomainException
{
    public static function negativePrice(int $price): self
    {
        return new self("តម្លៃ $price មិនត្រឹមត្រូវ");
    }

    public static function emptyName(): self
    {
        return new self('ឈ្មោះមិនអាចទទេ');
    }
}
