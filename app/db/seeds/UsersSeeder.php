<?php

use Phinx\Seed\AbstractSeed;

class UsersSeeder extends AbstractSeed
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $data = [
            [
                'id' => 1,
                'name' => 'AdminUser',
                'email' => 'admin@example.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'phone' => 1234567890,
                'address' => 'HQ',
                'status' => 1,
                'role_id' => 1,
                'created_at' => $now,
            ],
        ];

        $table = $this->table('users');
        $table->insert($data)->save();
    }
}
