<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['id' => 1, 'name' => 'create user'],
            ['id' => 2, 'name' => 'view user'],
            ['id' => 3, 'name' => 'update user'],
            ['id' => 4, 'name' => 'view all users'],
            ['id' => 5, 'name' => 'delete user'],

            ['id' => 6, 'name' => 'create product'],
            ['id' => 7, 'name' => 'view product'],
            ['id' => 8, 'name' => 'update product'],
            ['id' => 9, 'name' => 'view all products'],
            ['id' => 10, 'name' => 'delete product'],

            ['id' => 11, 'name' => 'create order'],
            ['id' => 12, 'name' => 'view order'],
            ['id' => 13, 'name' => 'update order'],
            ['id' => 14, 'name' => 'view all orders'],

            ['id' => 15, 'name' => 'create used product'],
            ['id' => 16, 'name' => 'view used product'],
            ['id' => 17, 'name' => 'update used product'],
            ['id' => 18, 'name' => 'view all used products'],
            ['id' => 19, 'name' => 'delete used product'],

            ['id' => 20, 'name' => 'create supplier'],
            ['id' => 21, 'name' => 'view supplier'],
            ['id' => 22, 'name' => 'update supplier'],
            ['id' => 23, 'name' => 'view all suppliers'],
            ['id' => 24, 'name' => 'delete supplier'],

            ['id' => 25, 'name' => 'view all permissions'],
            ['id' => 26, 'name' => 'update permission'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['id' => $permission['id']], $permission);
        }
    }
}
