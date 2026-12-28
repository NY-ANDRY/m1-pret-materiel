<?php
namespace App\Core;

class Request
{
    private string $methode = '';
    private string $chemin = '';

    public function __construct()
    {
        $this->methode = $_SERVER['REQUEST_METHOD'];
        $this->chemin = chemin_courant();
    }

    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string
    {
        $result = $_GET[$cle] ?? '';
        return trim($result);
    }

    public function post(string $cle): string
    {
        $result = $_GET[$cle] ?? '';
        return trim($result);
    }
}