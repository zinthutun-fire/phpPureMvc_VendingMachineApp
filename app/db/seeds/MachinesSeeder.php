<?php

use Phinx\Seed\AbstractSeed;

class MachinesSeeder extends AbstractSeed
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $rows = [
            ['id' => 1, 'name' => 'Lobby Machine', 'location' => 'Building A', 'created_at' => $now],
            ['id' => 2, 'name' => 'Second Floor', 'location' => 'Building A - 2nd floor', 'created_at' => $now],
        ];

        $pdo = $this->getAdapter()->getConnection();
        foreach ($rows as $r) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM `machines` WHERE id = ?');
            $stmt->execute([$r['id']]);
            if ($stmt->fetchColumn() == 0) {
                $this->table('machines')->insert([$r])->save();
            }
        }
    }
}
