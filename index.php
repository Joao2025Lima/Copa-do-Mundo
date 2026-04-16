<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'conexoes.php';
$database = new Database();
$db = $database->getConnection();

if (!$db) { die("Erro: O MySQL está desligado. Ligue o MySQL e tente de novo."); }

$acao = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n = $_POST['nome'];
    $g = $_POST['grupo'];
    $t = $_POST['titulo'];
    $p = $_POST['participacoes'];

    if ($acao == 'create') {
        $sql = "INSERT INTO selecoes (nome, grupo, titulo, participacoes) VALUES (:n, :g, :t, :p)";
        $stmt = $db->prepare($sql);
        $stmt->execute([':n' => $n, ':g' => $g, ':t' => $t, ':p' => $p]);
    } elseif ($acao == 'update') {
        $id = $_POST['id'];
        $sql = "UPDATE selecoes SET nome=:n, grupo=:g, titulo=:t, participacoes=:p WHERE id_selecoes=:id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':n' => $n, ':g' => $g, ':t' => $t, ':p' => $p, ':id' => $id]);
    }
    header("Location: index.php");
    exit;
}

if ($acao == 'excluir' && isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM selecoes WHERE id_selecoes = :id");
    $stmt->execute([':id' => $_GET['id']]);
    header("Location: index.php");
    exit;
}

$dados = $db->query("SELECT * FROM selecoes ORDER BY id_selecoes DESC");
$selecoes = $dados->fetchAll(PDO::FETCH_ASSOC);

$editando = null;
if ($acao == 'editar' && isset($_GET['id'])) {
    $st = $db->prepare("SELECT * FROM selecoes WHERE id_selecoes = :id");
    $st->execute([':id' => $_GET['id']]);
    $editando = $st->fetch(PDO::FETCH_ASSOC);
}

include 'view/index.php';