<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = collect([
            [
                'name'=>'Admin User',
                'email'=>'admin@gmail.com',
                'role'=>'admin',
                'password'=>Hash::make('password'),
            ],
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'role' => 'user',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'role' => 'user',
                'password' => Hash::make('password'),
            ]
        ]);
        foreach($users as $user){
            User::create([
                'name'=>$user['name'],
                'email'=>$user['email'],
                'role'=>$user['role'],
                'password'=>$user['password']
            ]);
        }
    }
}
