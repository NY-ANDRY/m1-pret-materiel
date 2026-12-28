<?php
namespace App\Controller;
use App\Core\Controller;

class AccueilController extends Controller
{

    public function __construct()
    {
        vue('accueil', [], 'Accueil');
    }

}