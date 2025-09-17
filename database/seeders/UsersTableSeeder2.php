<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class UsersTableSeeder2 extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'Username' => 'User2',
                'password' => \bcrypt('senha'), // password_hash('senha', PASSWORD_DEFAULT)
                'active'   => true
            ],

            [
                'Username' => 'User3',
                'password' => \bcrypt('senha'), // password_hash('senha', PASSWORD_DEFAULT)
                'active'   => true
            ],

            [
                'Username' => 'User4',
                'password' => \bcrypt('senha'), // password_hash('senha', PASSWORD_DEFAULT)
                'active'   => true
            ]
        ];

        DB::table('Users')->insert($users);
    }
}
