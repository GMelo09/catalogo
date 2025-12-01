<?php
// Verificar se o usuario possui sessão:
session_start();
if (!isset($_SESSION['usuario'])) {
    // Devolver o usuário para a tela de login:
    header('Location: index.php');
    exit();
}
//Buscar as categorias:
require_once('../classes/categoria_class.php');
$categorias = new Categoria();
$categorias_lista = $categorias->Listar();

//Buscar os produtos:
require_once('../classes/produto_class.php');
$produtos = new Produto();
$produtos_lista = $produtos->Listar();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Listagem de Produtos</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Gerenciamento de Produtos</h1>
        <div class="row mb-3">
            <div class="col d-flex justify-content-end">
                <button type="button" class="btn btn-success mx-1" data-toggle="modal" data-target="#modalCadastro"><i class="bi bi-plus-circle"></i> Cadastrar Produto</button>
                <a class="btn btn-danger mx-1 text-white" href="sair.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
            </div>
        </div>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Categoria</th>
                    <th>Estoque</th>
                    <th>Preço</th>
                    <th>Ação</th>

                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td><img src="https://via.placeholder.com/150x150.png" alt="Produto 1"></td>
                    <td>Produto 1</td>
                    <td>Descrição do Produto 1</td>
                    <td>Categoria 1</td>
                    <td>10</td>
                    <td>R$ 100,00</td>
                    <td>
                        <button class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Editar</button>
                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Excluir</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td><img src="https://via.placeholder.com/150x150.png" alt="Produto 2"></td>
                    <td>Produto 2</td>
                    <td>Descrição do Produto 2</td>
                    <td>Categoria 2</td>
                    <td>5</td>
                    <td>R$ 50,00</td>
                    <td>
                        <button class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Editar</button>
                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Excluir</button>
                    </td>
                </tr>
                <?php foreach ($produtos_lista as $p) {?>
                    <tr>
                        <td><?= $p['id'] ?></td>

                        <td>
                            <img src="../uploads/<?= $p['foto'] ?>" width="80">
                        </td>

                        <td><?= $p['nome'] ?></td>
                        <td><?= $p['descricao'] ?></td>
                        <td><?= $p['categoria'] ?></td>
                        <td><?= $p['estoque'] ?></td>
                        <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>

                        <td>
                            <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-pencil-square"></i> Editar
                            </a>

                            <a href="../actions/produto_excluir.php?id=<?= $p['id'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Deseja excluir este produto?')">
                                <i class="bi bi-trash"></i> Excluir
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            </tbody>
        </table>

    </div>

    <!-- Modal de Cadastro -->
    <div class="modal fade" id="modalCadastro" tabindex="-1" role="dialog" aria-labelledby="modalCadastroLabel" aria-hidden="true">
        <form method="POST" action="../actions/produto_cadastrar.php" enctype="multipart/form-data">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalCadastroLabel">Cadastro de Produto</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nomeProduto">Nome</label>
                            <input type="text" class="form-control" name="nome" id="nomeProduto" placeholder="Digite o nome do produto">
                        </div>
                        <div class="form-group">
                            <label for="fotoProduto">Foto</label>
                            <input type="file" class="form-control-file" id="fotoProduto" name="foto">
                        </div>
                        <div class="form-group">
                            <label for="descricaoProduto">Descrição</label>
                            <textarea class="form-control" id="descricaoProduto" rows="3" name="descricao"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="categoriaProduto">Categoria</label>
                            <select class="form-control" id="categoriaProduto" name="id_categoria">
                                <?php foreach ($categorias_lista as $c) { ?>
                                    <option value="<?= $c['id'] ?>"><?= $c['nome']  ?> </option>
                                <?php } ?>
                            </select> <br>
                            <div class="row">
                                <div class="col d-flex justify-content-end">
                                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modalAddCategoria">Adicionar Categoria</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="estoqueProduto">Estoque</label>
                            <input type="number" class="form-control" name="estoque" id="estoqueProduto" placeholder="Digite a quantidade em estoque">
                        </div>
                        <div class="form-group">
                            <label for="precoProduto">Preço</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">R$</span>
                                </div>
                                <input type="number" class="form-control" name="preco" id="precoProduto" placeholder="Digite o preço">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="modalAddCategoria" tabindex="-1" role="dialog" aria-labelledby="modalAddCategoriaLabel" aria-hidden="true">
        <form action="../actions/categoria_cadastra.php" method="POST">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAddCategoriaLabel">Adicionar Categoria</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="nomeCategoria">Nome da Categoria</label>
                            <input type="text" class="form-control" name="nome" id="nomeCategoria" placeholder="Digite o nome da categoria">
                        </div>
        </form>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
        <button type="submit" class="btn btn-primary">Adicionar</button>
    </div>
    </div>
    </div>
    </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>

</html>