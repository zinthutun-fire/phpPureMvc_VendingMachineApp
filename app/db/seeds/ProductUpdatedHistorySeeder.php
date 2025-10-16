<?php

use Phinx\Seed\AbstractSeed;

class ProductUpdatedHistorySeeder extends AbstractSeed
{
    public function run(): void
    {
        // sample history for product 1
        $data = [
            ['products_id' => 1, 'updated_quantity' => 10, 'updated_qt_time' => date('Y-m-d H:i:s'), 'created_at' => date('Y-m-d H:i:s')],
        ];
        $this->table('product_updated_history')->insert($data)->save();
    }
}
