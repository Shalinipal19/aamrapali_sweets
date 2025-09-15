<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Admin',
            'type' => 'superadmin',
            'mobile' => '9999999999',
            'email' => 'admin@aamrapali.com',
            'password' => Hash::make('12345'),
            'image' => '',
            'status' => 1
        ]);
    }
}
