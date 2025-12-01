<?php
require_once("../classes/produto_class.php");
if (isset($_GET['id'])) {
    $produto = new Produto();
    $produto->id = intval($_GET['id']);
 
// Procurar contato
$editado = $produto->BuscarPorId();
} else {
    echo "ID do produto não fornecido.";
    exit();
}  
// Buscar as categorias:
require_once('../classes/categoria_class.php');
$categorias = new Categoria();
$categorias_lista = $categorias->Listar();
// Buscar os produtos:
require_once('../classes/produto_class.php');
$produtos = new Produto();
$produtos_lista = $produtos->Listar();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
</head>
<body>
   
    <form action="../actions/produto_editar.php" method="POST">
    <div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalEditarLabel">Editar</h5>
           
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" value="<?= $editado['id'] ?>">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" class="form-control" name="nome" id="nomeProduto"
                       value="<?= htmlspecialchars($editado['nome']) ?>" required>
            </div>
            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea class="form-control" id="descricaoProduto" rows="3" name="descricao" required>
                    <?= htmlspecialchars($editado['descricao']) ?>
                </textarea>
            </div>
            <div class="form-group">
                <label for="categoria">Categoria</label>
                <select class="form-control" id="categoria" name="id_categoria" required>
                <?php foreach($categorias_lista as $c){ ?>
                                <option value="<?=$c['id']?>"><?=$c['nome']?></option>
                                <?php } ?>
                        </option>
                </select>
            </div>
            <div class="form-group">
                <label for="estoque">Estoque</label>
                <input type="number" class="form-control" name="estoque" id="estoqueProduto"
                       value="<?= $editado['estoque'] ?>" required>
            </div>
            <div class="form-group">
                <label for="preco">Preço</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">R$</span>
                    </div>
                    <input type="number" step="0.01" class="form-control" name="preco" id="precoProduto"
                           value="<?= $editado['preco'] ?>" required>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </div>
</div>
    </form>
</body>
</html>