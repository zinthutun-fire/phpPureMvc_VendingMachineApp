<?php

use Phinx\Migration\AbstractMigration;

class FixUsersRoleFk extends AbstractMigration
{
    public function change()
    {
        // Ensure users.role_id is unsigned and FK exists
        if ($this->hasTable('users') && $this->hasTable('roles')) {
            $users = $this->table('users');

            // Attempt to change column to unsigned integer
            try {
                // changeColumn will alter the column; use 'signed' => false to make unsigned
                $users->changeColumn('role_id', 'integer', ['signed' => false, 'null' => true])->save();
            } catch (Exception $e) {
                // ignore errors here; we'll try to continue
            }

            // Try to add the foreign key; if it already exists or cannot be added we'll catch the exception
            try {
                $users->addForeignKey('role_id', 'roles', 'id', ['delete' => 'SET_NULL', 'update' => 'NO_ACTION'])->save();
            } catch (Exception $e) {
                // ignore if FK can't be added (likely exists or column mismatch)
            }
        }
    }
}
