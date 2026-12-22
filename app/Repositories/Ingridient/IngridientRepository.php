<?php

namespace App\Repositories\Ingridient;

use Illuminate\Support\Collection;
use App\Models\Ingridient;
use App\Repositories\Ingridient\Contract\IngridientRepositoryInterface;

class IngridientRepository implements IngridientRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function ViewIngridients(): Collection
    {
        return Ingridient::with('Unit')->get();
    }

    public function ViewIngridient(int $id): Ingridient
    {
        return Ingridient::with('Unit')->findOrFail($id);
    }

    public function CreateIngridient(array $data): Ingridient
    {
        $ingridient=Ingridient::create($data);

        return $ingridient->load('Unit');
    }

    public function UpdateIngridient(Ingridient $ingridient, array $data): Ingridient
    {
        $ingridient->update($data);

        return $ingridient->load('Unit');
    }

    public function DeleteIngridient(Ingridient $ingridient): bool
    {
        return $ingridient->delete();
    }

    public function IncrementQuantity(Ingridient $ingridient, float $amount): void
    {
        if($amount<=0 || !is_finite($amount)){
            throw new Exception("Invalid amount");
        }

        $ingridient->increment('quantity', $amount);
    }

    public function DecrementQuantity(Ingridient $ingridient, float $amount): bool
    {
        if($amount<=0 || !is_finite($amount)){
            throw new Exception("Invalid amount");
        }

        return Ingridient::where('id', $ingridient->id)->where('quantity', '>=', $amount)->decrement('quantity', $amount) > 0;
    }

    public function getIngridientsByIds(array $ids): Collection
    {
        return Ingridient::whereIn('id', $ids)->get();
    }
}
