<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds = User::all()->pluck('id')->toArray();
        $roleIds = Role::all()->pluck('id')->toArray();

        foreach ($userIds as $userId) {
            // Assign each user a random role
            $randomRoleId = $roleIds[array_rand($roleIds)];
            $user = User::find($userId);
            $user->roles()->attach($randomRoleId); //eloquent
        }
    }
}
