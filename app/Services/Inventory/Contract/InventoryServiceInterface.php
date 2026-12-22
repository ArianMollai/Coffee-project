<?php

namespace App\Services\Inventory\Contract;

interface InventoryServiceInterface
{
    //private function calculateRequiredIngredients(iterable $items): array;
    public function checkAvailability(iterable $items): bool;
    public function deductStock(iterable $items): void;
}
