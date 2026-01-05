<?php

declare(strict_types=1);

namespace Supermarket\Model;

use Ds\Hashable;

class Product implements Hashable
{
    public function __construct(
        private string $name,
        private ProductUnit $unit
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getUnit(): ProductUnit
    {
        return $this->unit;
    }

    /**
     * @param Product $product
     */
    public function equals($product): bool
    {
        return $product instanceof self &&
            $this->getName() === $product->getName() &&
            $this->getUnit() === $product->getUnit();
    }

    public function hash(): string
    {
        return "{$this->getName()}__{$this->getUnit()}";
    }
}
