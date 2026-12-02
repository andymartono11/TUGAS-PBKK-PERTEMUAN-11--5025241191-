<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = new UserModel($this->db);
        $accounts = [
            ['Administrator', 'admin@shopease.test', 'Admin12345', 'admin'],
            ['Customer Satu', 'customer1@shopease.test', 'Customer12345', 'customer'],
            ['Customer Dua', 'customer2@shopease.test', 'Customer12345', 'customer'],
        ];

        foreach ($accounts as [$name, $email, $password, $role]) {
            if ($users->where('email', $email)->first() !== null) {
                continue;
            }

            $users->insert([
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => $role,
            ]);
        }
    }
}
