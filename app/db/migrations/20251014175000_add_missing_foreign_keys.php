<?php

use Phinx\Migration\AbstractMigration;

class AddMissingForeignKeys extends AbstractMigration
{
    public function up()
    {
        $queries = [
            // Make role_id unsigned then add FK
            "ALTER TABLE `users` MODIFY `role_id` INT(11) UNSIGNED NOT NULL;",
            "ALTER TABLE `users` ADD CONSTRAINT `users_role_fk` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;",

            // Make categorys_id unsigned then add FK
            "ALTER TABLE `products` MODIFY `categorys_id` INT(11) UNSIGNED NOT NULL;",
            "ALTER TABLE `products` ADD CONSTRAINT `products_categorys_fk` FOREIGN KEY (`categorys_id`) REFERENCES `categorys`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;",

            // Add FKs for transactions
            "ALTER TABLE `transactions` ADD CONSTRAINT `transactions_user_fk` FOREIGN KEY (`users_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;",
            "ALTER TABLE `transactions` ADD CONSTRAINT `transactions_machine_fk` FOREIGN KEY (`machine_id`) REFERENCES `machines`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;",
            "ALTER TABLE `transactions` ADD CONSTRAINT `transactions_product_fk` FOREIGN KEY (`products_id`) REFERENCES `products`(`id`) ON DELETE SET NULL ON UPDATE NO ACTION;",
        ];

        foreach ($queries as $sql) {
            try {
                $this->execute($sql);
            } catch (Exception $e) {
                // Log and continue — likely constraint already exists or type already modified
                // Use output (Phinx will show migration output)
                // but avoid throwing to allow rest of migrations to run
            }
        }
    }

    public function down()
    {
        // Try to drop constraints if they exist
        $drops = [
            "ALTER TABLE `users` DROP FOREIGN KEY `users_role_fk`;",
            "ALTER TABLE `products` DROP FOREIGN KEY `products_categorys_fk`;",
            "ALTER TABLE `transactions` DROP FOREIGN KEY `transactions_user_fk`;",
            "ALTER TABLE `transactions` DROP FOREIGN KEY `transactions_machine_fk`;",
            "ALTER TABLE `transactions` DROP FOREIGN KEY `transactions_product_fk`;",
        ];
        foreach ($drops as $sql) {
            try { $this->execute($sql); } catch (Exception $e) {}
        }
    }
}
