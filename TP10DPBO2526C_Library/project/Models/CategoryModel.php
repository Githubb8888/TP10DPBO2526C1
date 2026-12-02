<?php
require_once __DIR__ . '/BaseModel.php';
class CategoryModel extends BaseModel
{
    protected string $table = 'categories';
    protected array $fields = ['name'];
}
