<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class UsersTableSeeder1 extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('Users')->insert([
            'Username' => 'User1',
            'password' => \bcrypt('senha'), // password_hash('senha', PASSWORD_DEFAULT)
            'active'   => true
        ]);
    }
}
