<?php

namespace App\Services\Inventory;

use App\Services\UnitConversion\Contract\UnitConversionServiceInterface;
use Exception;
use App\Repositories\Ingridient\Contract\IngridientRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Services\Inventory\Contract\InventoryServiceInterface;

class InventoryService implements InventoryServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private UnitConversionServiceInterface $unitConversionService,
        private IngridientRepositoryInterface $ingridientRepository
        )
    {
        //
    }

    private function calculateRequiredIngredients(iterable $items): array
    {
        $requiredIngridients = [];

        foreach($items as $item){
            $price = $item->price;
            $quantity = $item->quantity;

            if( !$price || $quantity <= 0 || $price->Ingridients->isEmpty()){
                throw new Exception("Invalid product or quantity");
            }

            foreach($price->Ingridients as $ingridient){
                $convertedVolume = $this->unitConversionService->Convert(
                    $ingridient->pivot->volume,
                    $ingridient->pivot->unit_id,
                    $ingridient->base_unit_id
                );

                $totalRequired = $convertedVolume * $quantity;

                $ingridientId =  $ingridient->id;

                $requiredIngridients[$ingridientId] = ($requiredIngridients[$ingridientId] ?? 0) + $totalRequired;
            }
        }

        return $requiredIngridients;
    }

    public function checkAvailability(iterable $items): bool
    {
        $requiredIngridients = $this->calculateRequiredIngredients($items);

        $ingridients = $this->ingridientRepository->getIngridientsByIds(array_keys($requiredIngridients))->keyBy('id');

        foreach($requiredIngridients as $ingridientId => $quantity){
            $ingridient = $ingridients->get($ingridientId);

            if(!$ingridient || $ingridient->quantity < $quantity){
                return false;
            }
        }

        return true;
    }

    public function deductStock(iterable $items): void
    {
        DB::transaction(function() use($items){
            $requiredIngridients = $this->calculateRequiredIngredients($items);

            ksort($requiredIngridients);

            $ingridients = $this->ingridientRepository->getIngridientsByIds(array_keys($requiredIngridients))->keyBy('id');

            foreach($requiredIngridients as $ingridientId => $quantity){
                $ingridient = $ingridients->get($ingridientId);
                if(!$ingridient){
                    throw new Exception("Ingredient not found");
                }

                $result = $this->ingridientRepository->DecrementQuantity($ingridient, $quantity);
                if(!$result){
                    throw new Exception("Insufficient stock for ingredient: " . $ingridientId);
                }
            }

        });
    }
}
