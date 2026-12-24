<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\MenuResource;
use App\Services\Menu\Contract\MenuServiceInterface;
use App\Http\Resources\ReservationResource;


class MenuController extends Controller
{
    public function __construct(private MenuServiceInterface $menuService){}

    public function viewMenu(string $uuid){
        return new MenuResource($this->menuService->getMenuByTable($uuid));
    }

    public function viewActiveReservation(Request $request, string $uuid){
        $reservation = $this->menuService->getActiveReservationByTable($request->user(), $uuid);
        if(!$reservation){
            return response()->json([
                'data' => null
            ]);
        }

        return new ReservationResource($reservation);
    }
}
