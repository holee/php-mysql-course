<?php
declare(strict_types=1);

class Account
{
    private int $balance = 0;

    public function __construct(public readonly string $owner)
    {
    }

    public function deposit(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('ចំនួនត្រូវធំជាងសូន្យ');
        }
        $this->balance += $amount;
    }

    public function withdraw(int $amount): void
    {
        if ($amount <= 0 || $amount > $this->balance) {
            throw new InvalidArgumentException('ដកមិនបាន');
        }
        $this->balance -= $amount;
    }

    public function getBalance(): int
    {
        return $this->balance;
    }
}

$account = new Account('សុខា');
$account->deposit(500);
$account->withdraw(120);
echo "{$account->owner}: {$account->getBalance()}\n";

try {
    $account->owner = 'អ្នកផ្សេង';
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
