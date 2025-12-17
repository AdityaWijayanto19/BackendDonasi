<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\support\Facades\DB; //untuk melakukan insert data user ke dalam database dengan Query Builder
use Illuminate\support\Facades\Hash; //untuk melakukan hash password ke dalam database.
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

//================================================
//                      NOTES
/**
 * php artisan db:seed --class=UserSeeder -> perintah agar data user masuk ke database
 */
//================================================


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(
            [
                [
                    'name' => 'Dzaky Alfauzy Naw-waf Akbar',
                    'email' => 'admin@gmail.com',
                    'password' => Hash::make('password'),
                ]
            ]
        );
    }
}
