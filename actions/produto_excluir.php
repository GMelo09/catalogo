
<?php
require_once('../classes/produto_class.php');
if($_SERVER['REQUEST_METHOD'] === 'GET'){
    if(isset($_GET['id']) && !empty($_GET['id'])){
        $produto = new Produto();
        $produto->id = strip_tags($_GET['id']);
        //chamar o metodo de exclusao:
        $resultado = $produto->Excluir();
        if($resultado > 0){
            //redirecionar para o painel
            header('Location: ../admin/painel.php');
            exit();
        }else{
            echo "Erro ao excluir o produto.";
        }
    }else{
        echo "ID do produto não informado.";
    }
}else{  
    echo "Essa página deve ser carregada por GET.";
}
?>