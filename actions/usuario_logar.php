<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    require_once('../classes/usuario_class.php');
    $usuario = new Usuario();
    $usuario->email = strip_tags($_POST['email']);
    $usuario->senha = strip_tags($_POST['senha']);
    if(empty($usuario->email)){
        echo "O email não foi informado.";
    }else if(empty($usuario->senha)) {
        echo "A senha não foi informada.";
    }else{
        $resultado = $usuario ->logar();
        if(sizeof($resultado) == 0){
            echo "o E-mail e/ou senha incorretos";
        }else{
            //iniciar a sessão:
            session_start();
            //criar a sessão com os usuarios  vindo do BD:
            $_SESSION['usuario'] = $resultado[0];
            //Redirecionar para o painel:
            header('Location: ../admin/painel.php');
            exit();
        }
    }
}else{
    echo "Essa página deve ser carregada por POST.";
}
?>