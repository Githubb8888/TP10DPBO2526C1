<?php
require_once __DIR__ . '/CrudViewModel.php';
class CategoryViewModel extends CrudViewModel
{
    protected string $entity = 'categories';
    protected string $singular = 'Category';
}
