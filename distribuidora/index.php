<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loira Gelada Bebidas</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/931/931949.png" type="image/x-icon">

    <style>

        .navbar-custom {
            background-color: #380bdaff;
        }

        .navbar-custom .navbar-brand, 
        .navbar-custom .nav-link {
            color: #FFD700 !important; 
            font-weight: bold;
        }

        .navbar-custom .nav-link:hover {
            color: #FFFACD !important;
        }
        
        .carousel-item img {
            height: 400px;
            object-fit: cover; 
            opacity: 0.8;
        }
    </style>

</head>

<body>

  <!-- Criação da barra de navegação interna do site -->

  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        
        <div class="container-fluid">
            
            <a class="navbar-brand" href="#">
                <img src="https://cdn-icons-png.flaticon.com/512/931/931949.png" alt="Logo" width="30" height="30" class="d-inline-block align-text-top">
                Loira Gelada Bebidas</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    
                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    
                    <!-- Categorias -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Categorias</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar_categoria">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar_categoria">Listar</a></li>
                        </ul>
                    </li>

                    <!-- Marcas -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Marcas</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar_marca">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar_marca">Listar</a></li>
                        </ul>
                    </li>

                    <!-- Fornecedores -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Fornecedores</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar_fornecedor">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar_fornecedor">Listar</a></li>
                        </ul>
                    </li>

                    <!-- Clientes -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Clientes</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar_cliente">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar_cliente">Listar</a></li>
                        </ul>
                    </li>

                    <!-- Funcionários -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Funcionários</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar_funcionario">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar_funcionario">Listar</a></li>
                        </ul>
                    </li>

                    <!-- Produtos -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Produtos</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar_produto">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar_produto">Listar</a></li>
                        </ul>
                    </li>

                    <!-- Vendas -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Vendas</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar_venda">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar_venda">Listar</a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

  <div class="container mt-4">
        <div class="row">
            <div class="col">
                <?php

                    // Inclusão da conexão com o banco de dados
                    include("config.php"); 

                    // Switch pega o valor que veio no link e decide qual arquivo abrir.
                    switch (@$_REQUEST["page"]) {
                        
                        // Categorias
                        case "cadastrar_categoria":
                            include("cadastrar_categoria.php");
                            break;
                        case "listar_categoria":
                            include("listar_categoria.php");
                            break;
                        case "editar_categoria":
                            include("editar_categoria.php");
                            break;
                        case "salvar_categoria":
                            include("salvar_categoria.php");
                            break;
                        
                        // Fornecedores
                        case "cadastrar_fornecedor":
                            include("cadastrar_fornecedor.php");
                            break;
                        case "listar_fornecedor":
                            include("listar_fornecedor.php");
                            break;
                        case "editar_fornecedor":
                            include("editar_fornecedor.php");
                            break;
                        case "salvar_fornecedor":
                            include("salvar_fornecedor.php");
                            break;

                        // Marcas
                        case "cadastrar_marca":
                            include("cadastrar_marca.php");
                            break;
                        case "listar_marca":
                            include("listar_marca.php");
                            break;
                        case "editar_marca":
                            include("editar_marca.php");
                            break;
                        case "salvar_marca":
                            include("salvar_marca.php");
                            break;

                        // Produtos
                        case "cadastrar_produto":
                            include("cadastrar_produto.php");
                            break;
                        case "listar_produto":
                            include("listar_produto.php");
                            break;
                        case "editar_produto":
                            include("editar_produto.php");
                            break;
                        case "salvar_produto":
                            include("salvar_produto.php");
                            break;

                        // Clientes
                        case "cadastrar_cliente":
                            include("cadastrar_cliente.php");
                            break;
                        case "listar_cliente":
                            include("listar_cliente.php");
                            break;
                        case "editar_cliente":
                            include("editar_cliente.php");
                            break;
                        case "salvar_cliente":
                            include("salvar_cliente.php");
                            break;

                        // Funcionários
                        case "cadastrar_funcionario":
                            include("cadastrar_funcionario.php");
                            break;
                        case "listar_funcionario":
                            include("listar_funcionario.php");
                            break;
                        case "editar_funcionario":
                            include("editar_funcionario.php");
                            break;
                        case "salvar_funcionario":
                            include("salvar_funcionario.php");
                            break;

                        // Vendas
                        case "cadastrar_venda":
                            include("cadastrar_venda.php");
                            break;
                        case "listar_venda":
                            include("listar_venda.php");
                            break;
                        case "editar_venda":
                            include("editar_venda.php");
                            break;
                        case "salvar_venda":
                            include("salvar_venda.php");
                            break;
                        default:
                            print "<br><br><h1>Bem-vindo à Loira Gelada!</h1>";
                            print "<br><br><p>Navegue pelas opções na barra de navegação acima.</p>";
                            
                            // Carrossel
                            print ' <br><br>
                            <div id="carouselExampleIndicators" class="carousel slide mt-4" data-bs-ride="carousel">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
                                </div>
                                <div class="carousel-inner rounded">
                                    <div class="carousel-item active">
                                        <img src="https://img.freepik.com/fotos-premium/um-copo-de-cerveja-com-gotas_553012-91913.jpg" class="d-block w-100" alt="Cerveja">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h2 class="fw-bold">As Melhores Cervejas</h2>
                                            <p class="fs-4">Qualidade e preço baixo.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="https://img.r7.com/images/balde-de-cervejas-04122019151942238?dimensions=1920x1271" class="d-block w-100" alt="Estoque">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h2 class="fw-bold">Estoque Sempre Cheio</h2>
                                            <p class="fs-4">Sempre pronto para suprir sua sede por felicidade.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="https://brktecnologia.com.br/wp-content/uploads/2023/07/Transporte-de-bebidas-capa.jpg" class="d-block w-100" alt="Entregas">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h2 class="fw-bold">Logística Eficiente</h2>
                                            <p class="fs-4">Entrega para toda a região.</p>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            </div>
                            ';

                            break;
                    }
                ?>
            </div>
        </div>
    </div>

      <script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>
