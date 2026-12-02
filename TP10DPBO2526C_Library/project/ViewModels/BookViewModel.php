<?php
require_once __DIR__ . '/CrudViewModel.php';
class BookViewModel extends CrudViewModel
{
    protected string $entity = 'books';
    protected string $singular = 'Book';

    public function __construct(BookModel $model, private AuthorModel $authors, private CategoryModel $categories)
    {
        parent::__construct($model);
    }

    // Builds the <option> lists for the two foreign keys
    protected function formRaw(array $record): array
    {
        return [
            'author_options'   => $this->options($this->authors->all(), 'name', $record['author_id']),
            'category_options' => $this->options($this->categories->all(), 'name', $record['category_id']),
        ];
    }
}
