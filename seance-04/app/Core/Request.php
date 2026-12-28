<?php
namespace App\Core;

class Request
{
    public string $methode = '';
    public string $chemin = '';

    public function __construct()
    {
        $this->methode = $_SERVER['REQUEST_METHOD'];
        $this->chemin = chemin_courant();
    }
}