<?php

// Validação de SESSÃO:
session_start();
if (!isset($_SESSION['usuario'])) {
    // Devolver o usuário para a tela inicial:
    header('Location: ../index.php');
    exit();
}else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once('../classes/categoria_class.php');
    $categoria = new Categoria();
    // Pendente: sanitização de strings..
    $categoria->nome = strip_tags($_POST['nome']);

    // Validar os dados:
    if (empty($categoria->nome)) {
        echo "O nome não foi informado.";
    } else {
        // Prosseguir com o cadastro:
        if ($categoria->Cadastrar() == 1) {
            // Redirecionar com "sucesso":
            header('Location: ../admin/painel.php');
        } else {
            echo "Falha ao cadastrar categoria.";
        }
    }
} else {
    echo "Essa página deve ser carregada por POST.";
}
