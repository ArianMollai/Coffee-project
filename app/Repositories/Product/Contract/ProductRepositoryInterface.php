<?php

namespace App\Repositories\Product\Contract;

use Illuminate\Support\Collection;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Price;
use App\Models\Cart_item;

interface ProductRepositoryInterface
{
    public function ViewProducts(): Collection;
    public function ViewProduct(int $id): ?Product;
    public function CreateProduct(array $data): Product;
    public function UpdateProduct(Product $product, array $data): Product;
    public function DeleteProduct(Product $product);
    public function getProductByPrice(Price $price): Product;
    public function getProductByCartItem(Cart_item $cartItem): Product;
}
