<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Users;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1-add users directly
        // DB::table('Users')->insert([
        //     'Username' => 'User1',
        //     'password' => \bcrypt('senha'), // password_hash('senha', PASSWORD_DEFAULT)
        //     'active'   => true
        // ]);

        //2-add more users
        // $users = [
        //     [
        //         'Username' => 'User2',
        //         'password' => \bcrypt('senha'), // password_hash('senha', PASSWORD_DEFAULT)
        //         'active'   => true
        //     ],

        //     [
        //         'Username' => 'User3',
        //         'password' => \bcrypt('senha'), // password_hash('senha', PASSWORD_DEFAULT)
        //         'active'   => true
        //     ],

        //     [
        //         'Username' => 'User4',
        //         'password' => \bcrypt('senha'), // password_hash('senha', PASSWORD_DEFAULT)
        //         'active'   => true
        //     ]
        // ];

        // DB::table('Users')->insert($users);

        // 3-add users with random data
        $users = [ ];
        for($index = 0; $index < 10; $index++){
            $users[] = [
                'username' => Str::random(10),
                'password' => \bcrypt('senha'),
                'active'   => (bool) rand(0, 1)
            ];
        }
        DB::table('Users')->insert($users);

    }
}
