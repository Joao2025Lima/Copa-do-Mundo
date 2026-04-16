<?php
require_once 'models/selecao.php';

class SelecaoController {
    private $db;
    private $selecao;

    public function __construct($db) {
        $this->db = $db;
        $this->selecao = new Selecao($db);
    }

    public function index() {
        $stmt = $this->selecao->listar();
        $selecoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include 'view/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->selecao->criar($_POST['nome'], $_POST['grupo'], $_POST['titulo']);
            header("Location: index.php");
            exit;
        }
        include 'view/create.php';
    }
}