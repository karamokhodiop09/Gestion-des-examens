<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;


class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            $admin = new User();
            $admin->name = 'Administrateur';
            $admin->email = 'admin@gestionexamisi.com'; 
            $admin->password = Hash::make('Admin@gestion24!'); 
            $admin->role = 'admin'; 
            $admin->save();
    }
}
