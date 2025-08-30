<?php
namespace App\Controllers;
use App\Models\VideojuegoModel;

class VideojuegosController {
    private $model;

    public function __construct() {
        $this->model = new VideojuegoModel();
    }

    public function index() {
        $videojuegos = $this->model->obtenerTodos();
        $title = 'Videojuegos';
        $css_specific = 'videojuego';
        $content = '../app/Views/Videojuegos/index.php';
        require '../app/Views/layout.php';
    }
}