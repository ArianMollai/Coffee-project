<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Reservation\admin\ReservationController;
use App\Models\Reservation;
use App\Http\Controllers\Api\CartItem\admin\CartItemController;
use App\Models\Cart_item;
use App\Http\Controllers\Api\Order\admin\OrderController;
use App\Models\Order;
use App\Http\Controllers\Api\Checkout\admin\CheckoutController;
use App\Models\User;
use App\Http\Controllers\Api\CartExtra\admin\CartExtraController;
use App\Models\CartExtra;
use App\Http\Controllers\Api\Wallet\Admin\WalletController;
use App\Models\Wallet;
use App\Models\Payment;
use App\Http\Controllers\Api\WalletTransaction\Admin\WalletTransactionController;
use App\Http\Controllers\Api\Payment\Admin\PaymentController;


Route::middleware(['jwt', 'throttle:api'])->group(function(){
    Route::get('/V1/admin/reservations', [ReservationController::class, 'adminViewReservations'])->middleware('can:adminviewAnyReservation,' .Reservation::class);
    Route::get('/V1/admin/reservations/{reservation}', [ReservationController::class, 'adminViewReservationById'])->middleware('can:adminviewReservation,' .Reservation::class);
    Route::get('/V1/admin/reservation/user/{user}', [ReservationController::class, 'adminViewReservationByUser'])->middleware('can:adminviewReservation,' .Reservation::class);
    Route::get('/V1/admin/reservation/table/{table}', [ReservationController::class, 'adminViewReservationByTable'])->middleware('can:adminviewReservation,' .Reservation::class);
    Route::post('/V1/admin/reservations/create', [ReservationController::class, 'adminCreateReservation'])->middleware('can:adminCreateReservation,' .Reservation::class);
    Route::put('/V1/admin/reservations/update/{reservation}', [ReservationController::class, 'adminUpdateReservation'])->middleware('can:adminUpdateReservation,' .Reservation::class);
    Route::delete('/V1/admin/reservations/delete/{reservation}', [ReservationController::class, 'adminDeleteReservation'])->middleware('can:adminDeleteReservation,' .Reservation::class);
    //Route::put('/V1/admin/reservations/complete/{reservation}', [ReservationController::class, 'completeReservation'])->middleware('can:adminCompleteReservation,' .Reservation::class);

    Route::get('/V1/admin/cart_items', [CartItemController::class, 'viewCartItems'])->middleware('can:adminViewCartItems,' .Cart_item::class);
    Route::get('/V1/admin/cart_items/{user}', [CartItemController::class, 'viewCartItemByUser'])->middleware('can:adminViewCartItemsByUser,' . Cart_item::class . ',user');
    Route::post('/V1/admin/cart_items/create', [CartItemController::class, 'createCartItem'])->middleware('can:adminCreateCartItems,' .Cart_item::class);
    Route::patch('/V1/admin/cart_items/update/{cartItem}', [CartItemController::class, 'updateCartItem'])->middleware('can:adminUpdateCartItems,' .Cart_item::class);
    Route::delete('/V1/admin/cart_items/delete/{cartItem}', [CartItemController::class, 'deleteCartItem'])->middleware('can:adminDeleteCartItems,' .Cart_item::class);

    Route::get('/V1/admin/orders', [OrderController::class, 'viewOrders'])->middleware('can:adminviewAny,' .Order::class);
    Route::get('/V1/admin/orders/order/{order}', [OrderController::class, 'viewOrder'])->middleware('can:adminview,' .Order::class);
    Route::get('/V1/admin/orders/user/{user}', [OrderController::class, 'viewOrdersByUser'])->middleware('can:adminViewByUser,' . Order::class . ',user');
    Route::patch('/V1/admin/orders/update/{order}', [OrderController::class, 'updateOrder'])->middleware('can:adminupdate,' .Order::class);
    Route::patch('/V1/admin/orders/update_status/{order}', [OrderController::class, 'updateOrderStatus'])->middleware('can:adminUpdateStatus,' .Order::class);
    Route::patch('/V1/admin/orders/cancel/{order}', [OrderController::class, 'cancelOrder'])->middleware('can:adminCancel,' .Order::class);
    Route::get('/V1/admin/orders/order_item/{orderItem}', [OrderController::class, 'viewOrderItem'])->middleware('can:viewOrderItem,' . Order::class . ',orderItem');

    Route::post('/V1/admin/checkout/{user}', [CheckoutController::class, 'checkout'])->middleware('can:adminCheckout,' .Order::class);

    Route::get('/V1/admin/session', [UserController::class, 'adminSession'])->middleware('can:adminSession,' .User::class);

    Route::get('/V1/admin/cart_extras/{user}', [CartExtraController::class, 'viewCartExtrasByUser'])->middleware('can:adminViewCartExtras,' . CartExtra::class);
    Route::patch('/V1/admin/cart_extras/{user}/update/{cartExtra}', [CartExtraController::class, 'updateCartExtra'])->middleware('can:adminUpdateCartExtra,' . CartExtra::class);
    Route::delete('/V1/admin/cart_extras/{user}/delete/{cartExtra}', [CartExtraController::class, 'deleteCartExtra'])->middleware('can:adminDeleteCartExtra,' . CartExtra::class);

    Route::get('/V1/admin/wallets', [WalletController::class, 'viewWallets'])->middleware('can:viewAny,' .Wallet::class);
    Route::get('/V1/admin/wallets/{user}', [WalletController::class, 'viewWalletByUser'])->middleware('can:view,' .Wallet::class);
    Route::patch('/V1/admin/wallets/update/status/{wallet}', [WalletController::class, 'updateWalletStatus'])->middleware('can:updateStatus,' .Wallet::class);
    Route::delete('/V1/admin/wallets/delete/{wallet}', [WalletController::class, 'deleteWallet'])->middleware('can:delete,' . Wallet::class . ',wallet');

    Route::get('/V1/admin/wallet_transactions', [WalletTransactionController::class, 'viewTransactions'])->middleware('can:viewAny,' .Wallet::class);
    Route::get('/V1/admin/wallet_transactions/{walletTransaction}', [WalletTransactionController::class, 'viewWalletTransaction'])->middleware('can:viewAny,' .Wallet::class);
    Route::get('/V1/admin/wallet_transactions/wallet/{wallet}', [WalletTransactionController::class, 'viewTransactionByWallet'])->middleware('can:viewAny,' .Wallet::class);
    Route::get('/V1/admin/wallet_transactions/user/{user}', [WalletTransactionController::class, 'viewTransactionByUser'])->middleware('can:viewAny,' .Wallet::class);
    Route::post('/V1/admin/wallet_transactions/deposit/{user}', [WalletTransactionController::class, 'deposit'])->middleware('can:deposit,' .Wallet::class);
    Route::post('/V1/admin/wallet_transactions/withdraw/{user}', [WalletTransactionController::class, 'withdraw'])->middleware('can:withdraw,' .Wallet::class);

    Route::get('/V1/admin/payments', [PaymentController::class, 'viewPayments'])->middleware('can:adminViewAny,' . Payment::class);
    Route::get('/V1/admin/payments/{payment}', [PaymentController::class, 'viewPayment'])->middleware('can:adminView,' .  Payment::class . ',payment');
    Route::get('/V1/admin/payments/user/{user}', [PaymentController::class, 'viewPaymentsByUser'])->middleware('can:adminViewByUser,' . Payment::class);
    Route::post('/V1/admin/payments/pay/reservation/{reservation}', [PaymentController::class, 'payReservationByWallet'])->middleware('can:adminpayReservationByWallet,' . Payment::class);
});