<?php
require_once __DIR__ . '/BaseModel.php';
class BookModel extends BaseModel
{
    protected string $table = 'books';
    protected array $fields = ['title', 'author_id', 'category_id', 'published_year'];

    // JOIN so the list can show author and category names instead of raw IDs
    public function all(): array
    {
        return $this->db->query(
            "SELECT b.*, a.name AS author_name, c.name AS category_name
             FROM books b
             JOIN authors a    ON a.id = b.author_id
             JOIN categories c ON c.id = b.category_id
             ORDER BY b.id"
        )->fetchAll();
    }
}
