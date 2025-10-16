<?php

use Phinx\Migration\AbstractMigration;

class AddQuantityToProducts extends AbstractMigration
{
    public function change()
    {
        if ($this->hasTable('products')) {
            $table = $this->table('products');
            // add column if missing
            $cols = $table->getColumns();
            if (!array_key_exists('quantity', $cols)) {
                $table->addColumn('quantity', 'integer', ['signed' => false, 'default' => 0, 'null' => false])
                      ->save();
            }
        }
    }
}
