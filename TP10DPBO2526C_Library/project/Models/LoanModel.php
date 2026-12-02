<?php
require_once __DIR__ . '/BaseModel.php';
class LoanModel extends BaseModel
{
    protected string $table = 'loans';
    protected array $fields = ['book_id', 'member_id', 'loan_date', 'days'];

    public function all(): array
    {
        return $this->db->query(
            "SELECT l.*, b.title AS book_title, m.name AS member_name
             FROM loans l
             JOIN books b   ON b.id = l.book_id
             JOIN members m ON m.id = l.member_id
             ORDER BY l.id"
        )->fetchAll();
    }
}
