<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::create([
            'Nama_Admin' => 'andini',
            'Email' => 'admin@example.com',
            'Password' => Hash::make('admin123'),
        ]);
    }
}