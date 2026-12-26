<?php
// Name: Agumbillah Ted Sacksera | Student ID: 22472520 | Question 02

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * $percent / 100;
    }
}
