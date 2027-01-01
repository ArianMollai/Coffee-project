<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Reservation\front\ReservationController;
use App\Models\Reservation;
use App\Http\Controllers\Api\CartItem\front\CartItemController;
use App\Models\Cart_item;
use App\Http\Controllers\Api\Order\Front\OrderController;
use App\Models\Order;
use App\Http\Controllers\Api\Checkout\front\CheckoutController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\CartExtra\front\CartExtraController;
use App\Models\CartExtra;
use App\Http\Controllers\Api\Wallet\Front\WalletController;
use App\Http\Controllers\Api\WalletTransaction\Front\WalletTransactionController;
use App\Http\Controllers\Api\Payment\Front\PaymentController;
use App\Models\Payment;

Route::middleware(['jwt', 'throttle:api'])->group(function (){
    Route::get('/V1/front/reservations/{reservation}', [ReservationController::class, 'ViewReservation'])->middleware('can:viewReservations,reservation,' .Reservation::class);
    Route::post('/V1/front/reservations/create', [ReservationController::class, 'CreateReservation'])->middleware('can:createReservation,' .Reservation::class);
    Route::put('/V1/front/reservations/update/{reservation}', [ReservationController::class, 'UpdateReservation'])->middleware('can:updateReservation,reservation,' .Reservation::class);
    Route::delete('/V1/front/reservations/delete/{reservation}', [ReservationController::class, 'DeleteReservation'])->middleware('can:deleteReservation,reservation,' .Reservation::class);
    //Route::patch('/V1/front/reservations/complete/{reservation}', [ReservationController::class, 'completeReservation'])->middleware('can:completeReservation,reservation,' .Reservation::class);

    Route::get('/V1/front/cart_items', [CartItemController::class, 'viewCartItemsByUser'])->middleware('can:viewAny,' .Cart_item::class);
    Route::post('/V1/front/cart_items/create', [CartItemController::class, 'createCartItems'])->middleware('can:create,' .Cart_item::class);
    Route::patch('/V1/front/cart_items/update/{cartItem}', [CartItemController::class, 'updateCartItems'])->middleware('can:update,cartItem,' .Cart_item::class);
    Route::delete('/V1/front/cart_items/delete/{cartItem}', [CartItemController::class, 'deleteCartItem'])->middleware('can:delete,cartItem,' .Cart_item::class);

    Route::get('/V1/front/orders', [OrderController::class, 'viewOrdersByUser'])->middleware('can:viewOrdersByUser,' .Order::class);
    Route::get('/V1/front/orders/{order}', [OrderController::class, 'viewOrder'])->middleware('can:viewOrder,' . Order::class . ',order');
    Route::patch('/V1/front/orders/update/{order}', [OrderController::class, 'updateOrder'])->middleware('can:updateOrder,' . Order::class . ',order');
    Route::patch('/V1/front/orders/cancel/{order}', [OrderController::class, 'cancelOrder'])->middleware('can:cancelOrder,' . Order::class . ',order');
    Route::get('/V1/front/orders/order_items/{order_item}', [OrderController::class, 'viewOrderItem'])->middleware('can:viewOrderItem,' . Order::class . ',order_item');

    Route::post('/V1/front/checkout', [CheckoutController::class, 'checkout']);

    Route::get('/V1/front/menu/{uuid}/active-reservation', [MenuController::class, 'viewActiveReservation']);

    Route::get('/V1/front/cart_extras', [CartExtraController::class, 'viewCartExtrasByUser']);
    Route::patch('/V1/front/cart_extras/update/{cartExtra}', [CartExtraController::class, 'updateCartExtra'])->middleware('can:update,cartExtra');
    Route::delete('/V1/front/cart_extras/delete/{cartExtra}', [CartExtraController::class, 'deleteCartExtra'])->middleware('can:delete,cartExtra');

    Route::get('/V1/front/wallets', [WalletController::class, 'viewWalletByUser']);

    Route::get('/V1/front/wallet_transactions', [WalletTransactionController::class, 'viewMyTransactions']);

    Route::get('/V1/front/payments', [PaymentController::class, 'viewPayments']);
    Route::post('/V1/front/payments/reservations/{reservation}', [PaymentController::class, 'payReservationByWallet'])->middleware('can:payReservationByWallet,' . Payment::class . ',reservation');
});

Route::get('/V1/front/menu/{uuid}', [MenuController::class, 'viewMenu'])->middleware('throttle:api');
