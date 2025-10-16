<?php

use Phinx\Db\Adapter\AdapterFactory;
use Phinx\Migration\AbstractMigration;

class CreateInitialTables extends AbstractMigration
{
    public function change()
    {
        // Create roles table first so users.role_id FK can reference it (create only if missing)
        if (!$this->hasTable('roles')) {
            $this->table('roles')
                ->addColumn('name', 'string', ['limit' => 255,'null' => false])
                ->addColumn('status', 'integer', ['default' => 1, 'null' => false])
                ->create();
        }

        // Create users table per specification (create only if missing)
        if (!$this->hasTable('users')) {
            $this->table('users')
                ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('email', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('phone', 'string', ['null' => false])
            ->addColumn('address', 'string', ['limit' => 512, 'null' => true])
            ->addColumn('status', 'integer', ['default' => 1])
                ->addColumn('role_id', 'integer', ['null' => true, 'signed' => false])
            ->addColumn('created_at', 'datetime', ['null' => true])
            ->addColumn('created_by', 'integer', ['null' => true])
            ->addColumn('updated_at', 'datetime', ['null' => true])
            ->addColumn('updated_by', 'integer', ['null' => true])
            ->addColumn('modified_by', 'integer', ['null' => true])
            ->addColumn('deleted_at', 'datetime', ['null' => true])
            ->addColumn('deleted_by', 'integer', ['null' => true])
            // Ensure role_id is unique to enforce one-to-one relationship (each role assigned to at most one user)
            ->addIndex(['role_id'], ['unique' => true])
                ->addForeignKey('role_id', 'roles', 'id', ['delete' => 'SET_NULL', 'update' => 'NO_ACTION'])
                ->create();
        }

        // Create machines table (create only if missing)
        if (!$this->hasTable('machines')) {
            $this->table('machines')
                ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('location', 'string', ['limit' => 512, 'null' => true])
            ->addColumn('created_at', 'datetime', ['null' => true])
            ->addColumn('created_by', 'integer', ['null' => true])
            ->addColumn('updated_at', 'datetime', ['null' => true])
            ->addColumn('updated_by', 'integer', ['null' => true])
            ->addColumn('modified_by', 'integer', ['null' => true])
            ->addColumn('deleted_at', 'datetime', ['null' => true])
            ->addColumn('deleted_by', 'integer', ['null' => true])
                ->create();
        }

        // Create categorys table (create only if missing)
        if (!$this->hasTable('categorys')) {
            $this->table('categorys')
                ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('descriptin', 'string', ['limit' => 1024, 'null' => true])
            ->addColumn('created_at', 'datetime', ['null' => true])
            ->addColumn('created_by', 'integer', ['null' => true])
            ->addColumn('updated_at', 'datetime', ['null' => true])
            ->addColumn('updated_by', 'integer', ['null' => true])
            ->addColumn('modified_by', 'integer', ['null' => true])
            ->addColumn('deleted_at', 'datetime', ['null' => true])
            ->addColumn('deleted_by', 'integer', ['null' => true])
                ->create();
        }

        // Create products table (create only if missing)
        // Use 'json' for images where supported; otherwise database may store JSON as text
        if (!$this->hasTable('products')) {
            $this->table('products')
                ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('description', 'string', ['limit' => 1024, 'null' => true])
            ->addColumn('price', 'decimal', ['precision' => 10, 'scale' => 2, 'default' => '0.00'])
            ->addColumn('images', 'text', ['null' => true])
            ->addColumn('prduct_code', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('categorys_id', 'integer', ['null' => true, 'signed' => false])
            ->addColumn('created_at', 'datetime', ['null' => true])
            ->addColumn('created_by', 'integer', ['null' => true])
            ->addColumn('updated_at', 'datetime', ['null' => true])
            ->addColumn('updated_by', 'integer', ['null' => true])
            ->addColumn('modified_by', 'integer', ['null' => true])
            ->addColumn('deleted_at', 'datetime', ['null' => true])
            ->addColumn('deleted_by', 'integer', ['null' => true])
            ->addIndex(['categorys_id'])
            ->addForeignKey('categorys_id', 'categorys', 'id', ['delete' => 'SET_NULL', 'update' => 'NO_ACTION'])
                ->create();
        }

        // Create product_updated_history table (create only if missing)
        if (!$this->hasTable('product_updated_history')) {
            $this->table('product_updated_history')
                ->addColumn('products_id', 'integer',['null' => false, 'signed' => false])
            ->addColumn('updated_quantity', 'integer', ['null' => false])
            ->addColumn('updated_qt_time', 'datetime', ['null' => false])
            ->addColumn('created_at', 'datetime', ['null' => true])
            ->addColumn('created_by', 'integer', ['null' => true])
            ->addColumn('updated_at', 'datetime', ['null' => true])
            ->addColumn('updated_by', 'integer', ['null' => true])
            ->addColumn('modified_by', 'integer', ['null' => true])
            ->addColumn('deleted_at', 'datetime', ['null' => true])
            ->addColumn('deleted_by', 'integer', ['null' => true])
            ->addIndex(['products_id'])
            ->addForeignKey('products_id', 'products', 'id', ['delete' => 'CASCADE', 'update' => 'NO_ACTION'])
                ->create();
        }

        // Create transactions table (create only if missing)
        if (!$this->hasTable('transactions')) {
            $this->table('transactions')
                ->addColumn('quantity', 'integer', ['null' => false])
            ->addColumn('total_price', 'integer', ['null' => false])
                ->addColumn('users_id', 'integer', ['null' => true, 'signed' => false])
            ->addColumn('machine_id', 'integer', ['null' => true, 'signed' => false])
            ->addColumn('products_id', 'integer', ['null' => true, 'signed' => false])
            ->addColumn('created_at', 'datetime', ['null' => true])
            ->addColumn('created_by', 'integer', ['null' => true])
            ->addColumn('updated_at', 'datetime', ['null' => true])
            ->addColumn('updated_by', 'integer', ['null' => true])
            ->addColumn('modified_by', 'integer', ['null' => true])
            ->addColumn('deleted_at', 'datetime', ['null' => true])
            ->addColumn('deleted_by', 'integer', ['null' => true])
            ->addIndex(['users_id'])
            ->addIndex(['machine_id'])
            ->addIndex(['products_id'])
            ->addForeignKey('users_id', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'NO_ACTION'])
            ->addForeignKey('machine_id', 'machines', 'id', ['delete' => 'SET_NULL', 'update' => 'NO_ACTION'])
            ->addForeignKey('products_id', 'products', 'id', ['delete' => 'SET_NULL', 'update' => 'NO_ACTION'])
                ->create();
        }
    }
}
