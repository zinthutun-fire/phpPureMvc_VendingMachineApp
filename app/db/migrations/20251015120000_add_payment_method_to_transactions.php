<?php

use Phinx\Migration\AbstractMigration;

class AddPaymentMethodToTransactions extends AbstractMigration
{
    public function change()
    {
        if ($this->hasTable('transactions')) {
            $table = $this->table('transactions');
            if (!array_key_exists('payment_method', $table->getColumns())) {
                $table->addColumn('payment_method', 'string', ['limit' => 50, 'null' => true])->save();
            }
        }
    }
}
