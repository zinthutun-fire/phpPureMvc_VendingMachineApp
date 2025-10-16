<?php

use Phinx\Migration\AbstractMigration;

class RemoveUniqueIndexOnUsersRoleId extends AbstractMigration
{
    public function change()
    {
        if ($this->hasTable('users')) {
            $table = $this->table('users');
            // If a foreign key exists on role_id, remove it first
            // We cannot easily introspect FK names portably, so attempt to drop common FK name if present
            try {
                if ($this->getAdapter()->hasForeignKey('users', 'role_id')) {
                    // Phinx doesn't provide a direct dropForeignKey by column name in all versions, so try via table API
                    $table->dropForeignKey('role_id')->save();
                }
            } catch (\Exception $e) {
                // ignore if adapter doesn't support hasForeignKey or drop fails
            }

            // Remove any index on role_id
            if ($table->hasIndex(['role_id'])) {
                $table->removeIndex(['role_id'])->save();
            }

            // Re-add a non-unique index (if desired) and re-create FK to roles.id
            if (!$table->hasIndex(['role_id'])) {
                $table->addIndex(['role_id'], ['unique' => false])->save();
            }

            // Re-create foreign key (role_id -> roles.id) if roles table exists
            if ($this->hasTable('roles')) {
                try {
                    $table->addForeignKey('role_id', 'roles', 'id', ['delete' => 'SET_NULL', 'update' => 'NO_ACTION'])->save();
                } catch (\Exception $e) {
                    // ignore FK creation errors
                }
            }
        }
    }
}
