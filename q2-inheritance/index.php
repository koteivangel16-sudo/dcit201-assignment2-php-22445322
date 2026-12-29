<?php

declare(strict_types=1);

class Product
{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(
        string $name,
        float $price,
        string $sku
    ) {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return "Product: {$this->name}, Price: GHS " .
            number_format($this->price, 2) .
            ", SKU: {$this->sku}";
    }

    public function applyDiscount(float $percentage): void
    {
        if ($percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= $this->price * ($percentage / 100);
    }
}
class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must use YYYY-MM-DD format."
            );
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            ", Expiry Date: {$this->expiryDate}";
    }
}
    class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            ", Warranty: {$this->warrantyMonths} months";
    }
}
    class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            ", Storage: {$this->storageGB}GB";
    }
}
// ==================================
// TEST PROGRAM - QUESTION 2
// ==================================

echo "FOOD ITEMS" . PHP_EOL;

$food1 = new FoodItem(
    "Fresh Milk",
    25.00,
    "FOOD001",
    "2026-12-20"
);

$food2 = new FoodItem(
    "Rice",
    100.00,
    "FOOD002",
    "2027-12-20"
);

echo $food1->getSummary() . PHP_EOL;
echo "Expired: " . ($food1->isExpired("2026-12-29") ? "Yes" : "No") . PHP_EOL;

echo $food2->getSummary() . PHP_EOL;
echo "Expired: " . ($food2->isExpired("2026-12-29") ? "Yes" : "No") . PHP_EOL;


echo PHP_EOL . "ELECTRONIC ITEMS" . PHP_EOL;

$electronic = new ElectronicItem(
    "Laptop",
    5000.00,
    "ELEC001",
    24
);

echo $electronic->getSummary() . PHP_EOL;


echo PHP_EOL . "SMARTPHONE" . PHP_EOL;

$phone = new SmartPhone(
    "Samsung Phone",
    3500.00,
    "PHONE001",
    12,
    256
);

echo $phone->getSummary() . PHP_EOL;


// Test discount
$phone->applyDiscount(10);

echo "Phone price after 10% discount: GHS " .
    number_format($phone->getPrice(), 2) . PHP_EOL;


// Test inheritance relationships
echo PHP_EOL . "INHERITANCE TESTS" . PHP_EOL;

var_dump($phone instanceof Product);
var_dump($phone instanceof ElectronicItem);

echo "Parent of SmartPhone: " .
    get_parent_class(SmartPhone::class) . PHP_EOL;
