<?php

require_once('banco_class.php');

class Usuario
{
    public $id;
    public $nome_completo;
    public $email;
    public $senha;

    public function Logar() {
        $sql = "SELECT * FROM usuarios WHERE email = ? AND senha = ?";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->email,
            hash('sha256', $this->senha)
        ]);
        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);
        Banco::desconectar();
        return $arr_resultado;
    }
    public function Cadastrar()
    {
        $sql = "INSERT INTO usuarios (nome_completo, email, senha)
        VALUES (?, ?, ?)";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->nome_completo,
            $this->email,
            hash('sha256', $this->senha)
        ]);
        Banco::desconectar();
        return $comando->rowCount();
    }
}