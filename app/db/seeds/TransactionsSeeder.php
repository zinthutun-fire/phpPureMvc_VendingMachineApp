<?php

use Phinx\Seed\AbstractSeed;

class TransactionsSeeder extends AbstractSeed
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $data = [
            ['quantity' => 1, 'total_price' => 150, 'users_id' => 1, 'machine_id' => 1, 'products_id' => 1, 'created_at' => $now],
        ];
        $this->table('transactions')->insert($data)->save();
    }
}
