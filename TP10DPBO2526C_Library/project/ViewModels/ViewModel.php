<?php
// Base helpers: load an .html template, sanitize values, bind {{placeholders}}.
abstract class ViewModel
{
    protected function template(string $name): string
    {
        return file_get_contents(__DIR__ . '/../Views/' . $name . '.html');
    }

    // Sanitize (htmlspecialchars). Braces are also encoded so user input
    // can never inject a placeholder of its own.
    protected function e($value): string
    {
        $safe = htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
        return str_replace(['{', '}'], ['&#123;', '&#125;'], $safe);
    }

    // {{key}}   -> escaped value
    // {{{key}}} -> HTML already built (and sanitized) by the ViewModel
    protected function bind(string $tpl, array $vars = [], array $raw = []): string
    {
        $search = [];
        $replace = [];
        foreach ($raw as $k => $v)  { $search[] = '{{{' . $k . '}}}'; $replace[] = $v; }
        foreach ($vars as $k => $v) { $search[] = '{{' . $k . '}}';   $replace[] = $this->e($v); }
        return str_replace($search, $replace, $tpl);
    }
}
