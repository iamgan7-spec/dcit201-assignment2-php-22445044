<?php
declare(strict_types=1);

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must use Y-m-d format.");
        }
    }

    public function isExpired(string $today): bool
    {
        $expiry = new DateTime($this->expiryDate);
        $current = new DateTime($today);

        return $expiry < $current;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expiry Date: {$this->expiryDate}";
    }
}
