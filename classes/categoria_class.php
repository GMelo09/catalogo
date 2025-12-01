<?php
require_once('banco_class.php');
class Categoria{
    public $id;
    public $nome;
    public function Cadastrar()
    {
        $sql = "INSERT INTO categorias_produtos (nome)
        VALUES (?)";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->nome
        ]);
        Banco::desconectar();
        return $comando->rowCount();
    }
    public function Listar() {
        $sql = "SELECT * FROM categorias_produtos";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute();
        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);
        Banco::desconectar();
        return $arr_resultado;
    }
}
?>