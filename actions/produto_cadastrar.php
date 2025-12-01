<?php

// print_r($_POST);
// echo "<br>";
// print_r($_FILES);

// Validação de SESSÃO:
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../admin/index.php');
    exit();
} else if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../admin/painel.php');
    exit();
}else if(!isset($_POST['nome']) || !isset($_POST['descricao']) || !isset($_POST['id_categoria']) || !isset($_POST['estoque']) || !isset($_POST['preco']) || !isset($_FILES['foto'])){
    header('Location: ../admin/painel.php');
    exit();
}else if(empty($_POST['nome']) || empty($_POST['descricao']) || empty($_POST['id_categoria']) || empty($_POST['estoque']) || empty($_POST['preco']) || empty($_FILES['foto']['name'])){
    header('Location: ../admin/painel.php');
    exit();
} else if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    header('Location: ../admin/painel.php');
    exit();
} else if ($_FILES['foto']['size'] > 2 * 1024 * 1024) { // 2MB
    header('Location: ../admin/painel.php');
    exit();
} else if (!in_array(mime_content_type($_FILES['foto']['tmp_name']), ['image/jpeg', 'image/png', 'image/gif'])) {
    header('Location: ../admin/painel.php');
    exit();
} else if(!is_numeric($_POST['preco']) || !is_numeric($_POST['estoque']) || !is_numeric($_POST['id_categoria'])){
    header('Location: ../admin/painel.php');
    exit();
} else{
    require_once('../classes/produto_class.php');

    $produto = new Produto();
    $produto->nome = trim($_POST['nome']);
    $produto->descricao = trim($_POST['descricao']);
    $produto->id_categoria = intval($_POST['id_categoria']);
    $produto->estoque = intval($_POST['estoque']);
    $produto->preco = floatval($_POST['preco']);
    $produto->id_usuario_resp = $_SESSION['usuario']['id']; // obter id do usuário logado

    // Processamento da foto:
    $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $novo_nome = uniqid('produto_', true) . '.' . $extensao;
    $caminho_destino = '../uploads/' . $novo_nome;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminho_destino)) {
        $produto->foto = $novo_nome;

        // Cadastrar o produto no banco de dados
        $resultado = $produto->Cadastrar();
        if ($resultado > 0) {
            // Sucesso no cadastro
            header('Location: ../admin/painel.php');
            exit();
        } else {
            // Falha no cadastro
            // Remover a foto enviada
            unlink($caminho_destino);
        }
        // Redirecionar de volta ao painel
        header('Location: ../admin/painel.php');
        exit();
    } else {
        // Falha ao mover o arquivo
        header('Location: ../admin/painel.php');
        exit();
    }
}
?>