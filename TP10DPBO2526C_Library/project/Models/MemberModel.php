<?php
require_once __DIR__ . '/BaseModel.php';
class MemberModel extends BaseModel
{
    protected string $table = 'members';
    protected array $fields = ['name', 'email'];
}
