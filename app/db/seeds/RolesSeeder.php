<?php

use Phinx\Seed\AbstractSeed;

class RolesSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            ['id' => 1, 'name' => 'admin', 'status' => 1],
            ['id' => 2, 'name' => 'user', 'status' => 1],
        ];

        $table = $this->table('roles');
        $table->insert($data)->save();
    }
}
