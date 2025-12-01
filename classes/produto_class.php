<?php

require_once('banco_class.php');

class Produto{
    public $id;
    public $nome;
    public $descricao;
    public $id_categoria;
    public $estoque;
    public $preco;
    public $foto;
    public $id_usuario_resp;

    public function Cadastrar()
    {
        $sql = "INSERT INTO produtos (nome, foto, preco, descricao,  id_categoria, estoque, id_usuario_resp)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->nome,
            $this->foto,
            $this->preco,
            $this->descricao,
            $this->id_categoria,
            $this->estoque,
            $this->id_usuario_resp
        ]);
        Banco::desconectar();
        return $comando->rowCount();
    }

    public function Listar() {
        $sql = "SELECT p.id, p.nome, p.descricao, c.nome AS categoria, p.estoque, p.preco, p.foto
                FROM produtos p
                JOIN categorias_produtos c ON p.id_categoria = c.id";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute();
        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);
        Banco::desconectar();
        return $arr_resultado;
    }  
    public function Excluir() {
        $sql = "DELETE FROM produtos WHERE id = ?";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->id
        ]);
        Banco::desconectar();
        return $comando->rowCount();
    }
    public function Editar() {
        $sql = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, id_categoria = ? WHERE id = ?";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->nome,
            $this->descricao,
            $this->preco,
            $this->id_categoria,
            $this->id
        ]);
        Banco::desconectar();
        return $comando->rowCount();
    }
    //faca um metodo para buscar por id do produto
    public function BuscarPorId() {
        $sql = "SELECT * FROM produtos WHERE id = ?";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->id
        ]);
        $resultado = $comando->fetch(PDO::FETCH_ASSOC);
        Banco::desconectar();
        return $resultado;
    }
}

?>