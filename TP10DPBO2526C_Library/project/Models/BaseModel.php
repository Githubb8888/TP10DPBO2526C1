<?php
// Generic CRUD logic shared by all Models. Only talks to the database.
abstract class BaseModel
{
    protected string $table;
    protected array $fields = [];   // writable columns (excluding id)

    public function __construct(protected PDO $db) {}

    public function getFields(): array { return $this->fields; }

    public function all(): array
    {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY id")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $cols = implode(', ', $this->fields);
        $phs  = implode(', ', array_map(fn($f) => ":$f", $this->fields));
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ($cols) VALUES ($phs)");
        $stmt->execute($this->pick($data));
    }

    public function update(int $id, array $data): void
    {
        $set  = implode(', ', array_map(fn($f) => "$f = :$f", $this->fields));
        $stmt = $this->db->prepare("UPDATE {$this->table} SET $set WHERE id = :id");
        $stmt->execute($this->pick($data) + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    private function pick(array $data): array
    {
        $out = [];
        foreach ($this->fields as $f) { $out[$f] = $data[$f]; }
        return $out;
    }
}
