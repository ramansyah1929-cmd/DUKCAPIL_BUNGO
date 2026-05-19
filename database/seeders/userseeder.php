<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'piak',
            'email' => 'piak@gmail.com',
            'password' => Hash::make('piak2929')
        ]);
    }
}