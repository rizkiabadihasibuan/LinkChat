<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Rizki', 'phone' => '081234567890', 'email' => 'rizki@linkchat.local'],
            ['name' => 'Sultan', 'phone' => '081234567891', 'email' => 'sultan@linkchat.local'],
            ['name' => 'Aulia', 'phone' => '081234567892', 'email' => 'aulia@linkchat.local'],
            ['name' => 'Dimas', 'phone' => '081234567893', 'email' => 'dimas@linkchat.local'],
            ['name' => 'Putri', 'phone' => '081234567894', 'email' => 'putri@linkchat.local'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['phone' => $u['phone']],
                array_merge($u, ['password' => Hash::make('123456')])
            );
        }
    }
}
