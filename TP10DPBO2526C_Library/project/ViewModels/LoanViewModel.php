<?php
require_once __DIR__ . '/CrudViewModel.php';
class LoanViewModel extends CrudViewModel
{
    protected string $entity = 'loans';
    protected string $singular = 'Loan';

    public function __construct(LoanModel $model, private BookModel $books, private MemberModel $members)
    {
        parent::__construct($model);
    }

    protected function defaults(): array { return ['loan_date' => date('Y-m-d'), 'days' => 7]; }

    protected function formRaw(array $record): array
    {
        return [
            'book_options'   => $this->options($this->books->all(), 'title', $record['book_id'] ?? ''),
            'member_options' => $this->options($this->members->all(), 'name', $record['member_id'] ?? ''),
        ];
    }
}
