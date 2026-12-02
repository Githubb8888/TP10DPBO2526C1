<?php
require_once __DIR__ . '/BaseModel.php';
class AuthorModel extends BaseModel
{
    protected string $table = 'authors';
    protected array $fields = ['name', 'country'];
}
