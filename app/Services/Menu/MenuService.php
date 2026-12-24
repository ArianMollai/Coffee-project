<?php

namespace App\Services\Menu;

use App\Services\Table\Contract\TableServiceInterface;
use App\Services\Product\Contract\ProductServiceInterface;
use App\Services\Menu\Contract\MenuServiceInterface;
use App\Models\Reservation;
use App\Models\User;
use App\Services\Reservation\contract\ReservationServiceInterface;

class MenuService implements MenuServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private TableServiceInterface $tableService,
        private ProductServiceInterface $productService,
        private ReservationServiceInterface $reservationService
    ){}

    public function getMenuByTable(string $uuid): array
    {
        $table = $this->tableService->getTableByUuid($uuid);

        $products = $this->productService->ViewProducts();

        return [
            'table' => $table,
            'products' => $products
        ];
    }

    public function getActiveReservationByTable(User $user, string $uuid): ?Reservation
    {
        $table = $this->tableService->getTableByUuid($uuid);

        return $this->reservationService->getActiveReservation($user, $table);
    }
}
