<?php
require_once __DIR__ . '/CrudViewModel.php';
class MemberViewModel extends CrudViewModel
{
    protected string $entity = 'members';
    protected string $singular = 'Member';
}
