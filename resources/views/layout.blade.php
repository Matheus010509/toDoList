<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMaster</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#f5f7fb;
        }

        .navbar-taskmaster{
            background:white;
            border-bottom:1px solid #ddd;
            padding:15px;
        }

        .logo{
            color:#0d6efd;
            font-size:24px;
            font-weight:bold;
        }

        .main-content{
            padding:20px;
            margin-bottom:90px;
        }

        .bottom-nav{
            position:fixed;
            bottom:0;
            left:0;
            width:100%;
            background:white;
            border-top:1px solid #ddd;
            padding:10px 0;
        }

        .bottom-nav a{
            text-decoration:none;
            color:#6c757d;
            font-size:14px;
        }

        .fab{
            position:fixed;
            bottom:80px;
            right:25px;
            width:60px;
            height:60px;
            border-radius:50%;
            font-size:28px;
        }

    </style>

</head>

<body>

    <!-- Header -->

    <nav class="navbar-taskmaster">

        <div class="container">

            <div class="d-flex justify-content-between align-items-center">

                <span class="logo">
                    ✓ TaskMaster
                </span>

                <button class="btn btn-sm">
                    ☰
                </button>

            </div>

        </div>

    </nav>

    <!-- Conteúdo das páginas -->

    <main class="container main-content">

        @yield('content')

    </main>

    <!-- Botão Nova Tarefa -->

    <a
     
        class="btn btn-primary fab">

        +

    </a>

    <!-- Menu Inferior -->

    <div class="bottom-nav">

        <div class="container">

            <div class="row text-center">

                <div class="col">
                    <a href="{{ route('tarefa.index') }}">
                        📋<br>
                        Tarefas
                    </a>
                </div>

        

                <div class="col">
                    <a href="{{ route('categoria.index') }}">
                        🏷️<br>
                        Categorias
                    </a>
                </div>



            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>