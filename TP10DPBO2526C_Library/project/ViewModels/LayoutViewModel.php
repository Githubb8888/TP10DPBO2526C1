<?php
require_once __DIR__ . '/ViewModel.php';
class LayoutViewModel extends ViewModel
{
    public function render(string $title, string $content, string $active, array $routeKeys, ?string $success, ?string $error): string
    {
        $flash = '';
        if ($success) { $flash = '<div class="flash success">' . $this->e($success) . '</div>'; }
        if ($error)   { $flash = '<div class="flash error">'   . $this->e($error)   . '</div>'; }

        $vars = ['title' => $title];
        foreach ($routeKeys as $key) {
            $vars['active_' . $key] = ($key === $active) ? 'active' : '';
        }
        return $this->bind($this->template('layout'), $vars, ['flash' => $flash, 'content' => $content]);
    }
}
