<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions=[
            ['name' => 'view-users', 'type' => 'users'],
            ['name' => 'create-users', 'type' => 'users'],
            ['name' => 'update-users', 'type' => 'users'],
            ['name' => 'delete-users', 'type' => 'users'],
            ['name' => 'update-level', 'type' => 'users'],

            //------------------------------------------------

            ['name' => 'view-roles', 'type' => 'roles'],
            ['name' => 'create-roles', 'type' => 'roles'],
            ['name' => 'update-roles', 'type' => 'roles'],
            ['name' => 'delete-roles', 'type' => 'roles'],
            ['name' => 'assign-roles', 'type' => 'roles'],

            //------------------------------------------------

            ['name' => 'view-categories', 'type' => 'categories'],
            ['name' => 'create-categories', 'type' => 'categories'],
            ['name' => 'update-categories', 'type' => 'categories'],
            ['name' => 'delete-categories', 'type' => 'categories'],

            //------------------------------------------------

            ['name' => 'view-tables', 'type' => "tables"],
            ['name' => 'create-tables', 'type' => 'tables'],
            ['name' => 'update-tables', 'type' => 'tables'],
            ['name' => 'delete-tables', 'type' => 'tables'],

            //-----------------------------------------------

            ['name' => 'view-attributes', 'type' => 'attributes'],
            ['name' => 'create-attributes', 'type' => 'attributes'],
            ['name' => 'update-attributes', 'type' => 'attributes'],
            ['name' => 'delete-attributes', 'type' => 'attributes'],

            //-------------------------------------------------

            ['name' => 'view-units', 'type' => 'units'],
            ['name' => 'create-units', 'type' => 'units'],
            ['name' => 'update-units', 'type' => 'units'],
            ['name' => 'delete-units', 'type' => 'units'],

            //------------------------------------------------

            ['name' => 'view-ingridients', 'type' => 'ingridients'],
            ['name' => 'create-ingridients', 'type' => 'ingridients'],
            ['name' => 'update-ingridients', 'type' => 'ingridients'],
            ['name' => 'delete-ingridients', 'type' => 'ingridients'],

            //------------------------------------------------------

            ['name' => 'view-products', 'type' => 'products'],
            ['name' => 'create-products', 'type' => 'products'],
            ['name' => 'update-products', 'type' => 'products'],
            ['name' => 'delete-products', 'type' => 'products'],

            //-------------------------------------------------------

            ['name' => 'view-reservations', 'type' => 'reservs'],
            ['name' => 'create-reservations', 'type' => 'reserves'],
            ['name' => 'update-reservations' , 'type' => 'reserves'],
            ['name' => 'delete-reservations', 'type' => 'reserves'],
            ['name' => 'complete-reservations', 'type' => 'reserves'],

            //--------------------------------------------------------

            ['name' => 'view-cart_items', 'type' => 'cart_item'],
            ['name' => 'create-cart_items', 'type' => 'cart_item'],
            ['name' => 'update-cart_items', 'type' => 'cart_item'],
            ['name' => 'delete-cart_items', 'type' => 'cart_item'],

            //--------------------------------------------------------

            ['name' => 'view-orders', 'type' => 'order'],
            ['name' => 'create-orders', 'type' => 'order'],
            ['name' => 'update-orders', 'type' => 'order'],
            ['name' => 'update_status-orders', 'type' => 'order'],
            ['name' => 'cancel-orders', 'type' => 'order'],

            //--------------------------------------------------------

            ['name' => 'view-wallets', 'type' => 'wallet'],
            ['name' => 'update_status-wallets', 'type' => 'wallet'],
            ['name' => 'delete-wallets', 'type' => 'wallet'],
            ['name' => 'deposit', 'type' => 'wallet'],
            ['name' => 'withdraw', 'type' => 'wallet'],

            //--------------------------------------------------------

            ['name' => 'view-payments', 'type' => 'Payment'],
            ['name' => 'pay-reservation', 'type' => 'Payment']
        ];

        foreach($permissions as $permission){
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                ['type' => $permission['type']]
            );
        }
    }
}
