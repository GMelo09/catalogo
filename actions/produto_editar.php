<?php
//editar os produtos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once('../classes/produto_class.php');
    $produto = new Produto();
    $produto->id = $_POST['id'];
 
 
    // Atribuir os valores do POST:
    $produto->nome = $_POST['nome'];
    $produto->descricao = $_POST['descricao'];
    $produto->estoque = $_POST['estoque'];
    $produto->preco = $_POST['preco'];
    $produto->id_categoria = $_POST['id_categoria'];
 
    // Validar campos:
    if (empty($produto->nome)) {
        echo "O nome não foi preenchido!";
    } else if (empty($produto->descricao)) {
        echo "A descrição não foi preenchida!";
    } else if (empty($produto->estoque)) {
        echo "O estoque não foi preenchido!";
    } else if (empty($produto->preco)) {
        echo "O preço não foi preenchido!";
    } else if (empty($produto->id_categoria)) {
        echo "A categoria não foi preenchida!";
    } else {
        $resultado = $produto->Editar();
        //Editar no banco
        if ($resultado == 1) {
            // Redirecionar o usuário de volta ao formulário:
             header('Location: ../admin/painel.php');
            exit(); // ou die();
        } else {
            echo "Falha ao editar produto.";
        }
    }
} else {
    echo "Jovem, essa página só pode ser carregada por POST!";
}
?>