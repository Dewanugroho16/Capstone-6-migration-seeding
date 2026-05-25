<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [

            [
                'username' => 'admin',
                'email'    => 'admin@gmail.com',
                'password' => password_hash('123456', PASSWORD_DEFAULT),
                'role'     => 'admin'
            ],

            [
                'username' => 'user',
                'email'    => 'user@gmail.com',
                'password' => password_hash('123456', PASSWORD_DEFAULT),
                'role'     => 'user'
            ]

        ];

        $this->db->table('users')->insertBatch($data);
    }
}