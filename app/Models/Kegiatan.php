<?php

require_once __DIR__ . '/BaseModel.php';

class Kegiatan extends BaseModel
{
    protected $table = 'kegiatan';

    public function all()
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}