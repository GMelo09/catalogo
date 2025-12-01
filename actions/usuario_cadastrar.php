<?php

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        require_once('../classes/usuario_class.php');
        $usuario = new Usuario();
        // Pendente: sanitização de strings..
        $usuario->nome_completo = strip_tags($_POST['nome_completo']);
        $usuario->email = strip_tags($_POST['email']);
        $usuario->senha = strip_tags($_POST['senha']);

        // Validar os dados:
        if(empty($usuario->nome_completo)){
            echo "O nome não foi informado.";
        }else if(empty($usuario->email)){
            echo "O email não foi informado.";
        }else if(empty($usuario->senha)) {
            echo "A senha não foi informada.";
        }else{
            // Prosseguir com o cadastro:
            if($usuario->Cadastrar() == 1){
                // Redirecionar com "sucesso":
                header('Location: ../admin/index.php');
            }else{
                echo "Falha ao cadastrar usuário";
            }
        }
    }else{
        echo "Essa página deve ser carregada por POST.";
    }
    
?>