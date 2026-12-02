<?php
require_once __DIR__ . '/CrudViewModel.php';
class AuthorViewModel extends CrudViewModel
{
    protected string $entity = 'authors';
    protected string $singular = 'Author';
}
