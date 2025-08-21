<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
Use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i=0; $i<10; $i++){
            User::updateOrCreate(
                [
                'name'=>'User' .$i,
                'email'=>'User'.$i .'@gmail.com',
                'password'=> Hash::make('password'),
                ]
                );
        }
    }
}
