<?php
require_once __DIR__ . '/ViewModel.php';

// Generic list / form / save logic. Child classes only declare their entity.
abstract class CrudViewModel extends ViewModel
{
    protected string $entity;     // route name + template prefix, e.g. "books"
    protected string $singular;   // used in headings, e.g. "Book"

    public function __construct(protected BaseModel $model) {}

    /** Hooks for child classes */
    protected function rowVars(array $row): array { return $row; }
    protected function defaults(): array { return []; }
    protected function formRaw(array $record): array { return []; }

    protected function options(array $rows, string $labelKey, $selected): string
    {
        $html = '';
        foreach ($rows as $r) {
            $sel = ((string) $r['id'] === (string) $selected) ? ' selected' : '';
            $html .= '<option value="' . $this->e($r['id']) . '"' . $sel . '>'
                   . $this->e($r[$labelKey]) . '</option>';
        }
        return $html;
    }

    /** READ (list) */
    public function index(): string
    {
        $tpl  = $this->template($this->entity . '_list');
        $rows = $this->model->all();
        $html = '';

        // The repeating <tr> lives between ROW_START / ROW_END comments in the .html file
        if (preg_match('/<!--\s*ROW_START\s*-->(.*?)<!--\s*ROW_END\s*-->/s', $tpl, $m)) {
            foreach ($rows as $row) {
                $html .= $this->bind($m[1], $this->rowVars($row));
            }
            if ($html === '') {
                $html = '<tr><td colspan="99" class="empty">No data yet.</td></tr>';
            }
            $tpl = str_replace($m[0], '{{{rows}}}', $tpl);
        }
        return $this->bind($tpl, ['count' => count($rows)], ['rows' => $html]);
    }

    /** Form for CREATE (no id) or UPDATE (with id) */
    public function form(?int $id = null): string
    {
        $edit   = $id !== null;
        $record = array_fill_keys($this->model->getFields(), '') + ['id' => ''];
        $record = $this->defaults() + $record;

        if ($edit) {
            $found = $this->model->find($id);
            if (!$found) { throw new RuntimeException('Record not found.'); }
            $record = $found;
        }

        $vars = $record + [
            'heading' => ($edit ? 'Edit ' : 'Add ') . $this->singular,
            'action'  => 'index.php?entity=' . $this->entity . '&action=' . ($edit ? 'update&id=' . $id : 'store'),
            'entity'  => $this->entity,
        ];
        return $this->bind($this->template($this->entity . '_form'), $vars, $this->formRaw($record));
    }

    public function store(array $post): void            { $this->model->create($this->collect($post)); }
    public function update(int $id, array $post): void  { $this->model->update($id, $this->collect($post)); }
    public function destroy(int $id): void              { $this->model->delete($id); }

    private function collect(array $post): array
    {
        $data = [];
        foreach ($this->model->getFields() as $f) {
            $value = trim((string) ($post[$f] ?? ''));
            if ($value === '') { throw new InvalidArgumentException('All fields are required.'); }
            $data[$f] = $value;
        }
        return $data;
    }
}
