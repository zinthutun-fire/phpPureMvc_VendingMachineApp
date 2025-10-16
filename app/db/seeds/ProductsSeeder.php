<?php

use Phinx\Seed\AbstractSeed;

class ProductsSeeder extends AbstractSeed
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $data = [
            ['id' => 1, 'name' => 'Chocolate Bar', 'description' => 'Sweet bar', 'price' => '1.50', 'images' => json_encode(['choc.jpg']), 'prduct_code' => 'CHOC1', 'categorys_id' => 1, 'created_at' => $now],
            ['id' => 2, 'name' => 'Bottled Water', 'description' => '500ml', 'price' => '0.99', 'images' => json_encode(['water.jpg']), 'prduct_code' => 'WATR1', 'categorys_id' => 2, 'created_at' => $now],
        ];
        $this->table('products')->insert($data)->save();
    }
}
