<?php

declare(strict_types=1);

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain exactly 10 digits and start with 0."
            );
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
class BankTransfer implements PaymentMethod
{
    private string $bankName;

    public function __construct(string $bankName)
    {
        $this->bankName = $bankName;
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() .
        PHP_EOL .
        "Amount: GHS " . number_format($amount, 2) .
        PHP_EOL .
        "Fee: GHS " . number_format($fee, 2) .
        PHP_EOL .
        "Total: GHS " . number_format($total, 2);
}
// ==================================
// TEST PROGRAM - QUESTION 3
// ==================================

$amount = 200.00;

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB"),
];

foreach ($payments as $payment) {
    echo checkout($payment, $amount);
    echo PHP_EOL . "----------------------" . PHP_EOL;
}
// Test invalid mobile money phone number
echo "Testing Invalid Phone Number:" . PHP_EOL;

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid phone rejected: " . $e->getMessage() . PHP_EOL;
}