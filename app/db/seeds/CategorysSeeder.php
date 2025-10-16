<?php

use Phinx\Seed\AbstractSeed;

class CategorysSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            ['id' => 1, 'name' => 'Snacks', 'descriptin' => 'Packaged snacks', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'name' => 'Drinks', 'descriptin' => 'Beverages', 'created_at' => date('Y-m-d H:i:s')],
        ];
        $this->table('categorys')->insert($data)->save();
    }
}
