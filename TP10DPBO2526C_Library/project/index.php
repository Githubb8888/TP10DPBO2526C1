<?php
// Entry point + router. URL pattern: index.php?entity=books&action=edit&id=1
require_once __DIR__ . '/config/database.php';

foreach (['Category', 'Author', 'Member', 'Book', 'Loan'] as $name) {
    require_once __DIR__ . "/Models/{$name}Model.php";
    require_once __DIR__ . "/ViewModels/{$name}ViewModel.php";
}
require_once __DIR__ . '/ViewModels/LayoutViewModel.php';

$db = getConnection();

$category = new CategoryModel($db);
$author   = new AuthorModel($db);
$member   = new MemberModel($db);
$book     = new BookModel($db);
$loan     = new LoanModel($db);

// entity => ViewModel factory
$routes = [
    'books'      => fn() => new BookViewModel($book, $author, $category),
    'authors'    => fn() => new AuthorViewModel($author),
    'categories' => fn() => new CategoryViewModel($category),
    'members'    => fn() => new MemberViewModel($member),
    'loans'      => fn() => new LoanViewModel($loan, $book, $member),
];

$entity = $_GET['entity'] ?? 'books';
if (!isset($routes[$entity])) { $entity = 'books'; }
$action = $_GET['action'] ?? 'index';
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

function friendlyError(Throwable $e): string
{
    if ($e instanceof PDOException && $e->getCode() === '23000') {
        return 'Action blocked: this record is still referenced by other data (or violates a constraint).';
    }
    if ($e instanceof InvalidArgumentException || $e instanceof RuntimeException) {
        return $e->getMessage();
    }
    return 'Something went wrong. Please try again.';
}

function redirect(string $entity, array $params): never
{
    header('Location: index.php?' . http_build_query(['entity' => $entity] + $params));
    exit;
}

$vm      = $routes[$entity]();
$content = '';
$error   = $_GET['error'] ?? null;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            switch ($action) {
                case 'store':  $vm->store($_POST);            $msg = 'Record created.'; break;
                case 'update': $vm->update((int) $id, $_POST); $msg = 'Record updated.'; break;
                case 'delete': $vm->destroy((int) $id);        $msg = 'Record deleted.'; break;
                default: throw new RuntimeException('Unknown action.');
            }
            redirect($entity, ['success' => $msg]);
        } catch (Throwable $e) {
            redirect($entity, ['error' => friendlyError($e)]);
        }
    }

    $content = match ($action) {
        'create' => $vm->form(),
        'edit'   => $vm->form($id),
        default  => $vm->index(),
    };
} catch (Throwable $e) {
    $error = friendlyError($e);
}

echo (new LayoutViewModel())->render(
    ucfirst($entity), $content, $entity, array_keys($routes), $_GET['success'] ?? null, $error
);
