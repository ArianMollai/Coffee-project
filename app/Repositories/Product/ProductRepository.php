<?php

namespace App\Repositories\Product;

use Illuminate\Support\Collection;
use App\Models\Product;
use App\Repositories\Product\Contract\ProductRepositoryInterface;
use App\Models\Price;
use App\Models\Cart_item;

class ProductRepository implements ProductRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function ViewProducts(): Collection
    {
        return Product::with([
            'Prices',
            'Prices.AttributeValues',
            'Prices.AttributeValues.Attribute'
        ])->latest()->get();
    }

    public function ViewProduct(int $id): ?Product
    {
        return Product::findOrFail($id);
    }

    public function CreateProduct(array $data): Product
    {
        return Product::create($data);
    }

    public function UpdateProduct(Product $product, array $data): Product
    {
        $product->update($data);

        return $product;
    }

    public function DeleteProduct(Product $product){
        return $product->delete();
    }

    public function getProductByPrice(Price $price): Product 
    {
        return $price->Product;
    }

    public function getProductByCartItem(Cart_item $cartItem): Product
    {
        $product = $cartItem->Product;
        if(!$product){
            throw new Exception("No product found");
        }

        return $product;
    }
}
