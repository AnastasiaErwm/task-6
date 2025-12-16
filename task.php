<?php
class InvalidAmountException extends Exception {}
class InsufficientFundsException extends Exception {}

class BankAccount
{
    private float $balance;
    
    public function __construct(float $initialBalance)
    {
        if ($initialBalance < 0) {
            throw new InvalidAmountException();
        }
        $this->balance = $initialBalance;
    }
    
    public function getBalance(): float
    {
        return $this->balance;
    }
    
    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException();
        }
        $this->balance += $amount;
    }
    
    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException();
        }
        
        if ($amount > $this->balance) {
            throw new InsufficientFundsException();
        }
        
        $this->balance -= $amount;
    }
}

try {
    $account = new BankAccount(1000);
    echo "Счет создан. Начальный баланс: " . $account->getBalance() . "\n";
    
    $account->deposit(500);
    echo "Пополнение на 500 успешно. Баланс: " . $account->getBalance() . "\n";
    
    try {
        $account->deposit(-200);
    } catch (InvalidAmountException $e) {
        echo "Ошибка при пополнении: недопустимая сумма\n";
    }
    
    $account->withdraw(300);
    echo "Снятие 300 успешно. Баланс: " . $account->getBalance() . "\n";
    
    try {
        $account->withdraw(2000);
    } catch (InsufficientFundsException $e) {
        echo "Ошибка при снятии: недостаточно средств\n";
    }
    
    try {
        $account->withdraw(-100);
    } catch (InvalidAmountException $e) {
        echo "Ошибка при снятии: недопустимая сумма\n";
    }
    
    $account->withdraw(1200);
    echo "Снятие 1200 успешно. Баланс: " . $account->getBalance() . "\n";
    
    try {
        $account->withdraw(100);
    } catch (InsufficientFundsException $e) {
        echo "Ошибка при снятии: недостаточно средств\n";
    }
    
} catch (InvalidAmountException $e) {
    echo "Ошибка при создании счета: недопустимый начальный баланс\n";
}