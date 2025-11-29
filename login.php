<?php 
  session_start();
  if (isset($_SESSION['user'])) {
      header("location:home.php");
      exit;
  }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Genetipet - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bitter:wght@400;500;700&family=Lilita+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="body-paginas-cadastrais">
    <nav class="nav-paginas-cadastrais">
        <div class="nav-wrapper">
            <a href="index.html" class="left">
                <div class="logo-paginas-cadastrais">
                    <img src="img/logo.png" alt="Logo Genetipet" style="height: 40px;">
                </div>
            </a>
            <ul class="right">
                <li>
                    <a href="sobre-nos.html" class="sobre-navbar">
                        SOBRE <i class="material-icons right" style="font-size: 2rem; margin-left: 10px;">account_circle</i>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="container-paginas-cadastrais">
        <div class="card-paginas-cadastrais">  
            <div class="titulo-paginas-cadastrais">
                <h4>LOGIN</h4>
            </div>
            <?php 
                if (isset($_GET['msg'])){
                    echo "<p style='color: red; font-weight: bold; background: #ffcccc; padding: 10px; border-radius: 10px;'>" . $_GET['msg'] . "</p>";
                }
            ?>
            <form action="acaoLogin.php" method="POST">
                <div class="caixa-input">
                    <div class="input">
                        <input id="usuario" name="user" type="text" placeholder="............" required>
                        <i class="material-icons action-icon" id="limparCampoUsuario">cancel</i> 
                    </div>
                    <span class="label-input">Nome de usuário</span>
                </div>
                <div class="caixa-input">
                    <div class="input">
                        <input id="senha" name="pass" type="password" placeholder="......" required>
                        <i class="material-icons action-icon" id="verSenha">visibility_off</i>
                    </div>
                    <span class="label-input">Senha</span>
                </div>
                <input type="hidden" name="acao" value="Login">
                <button type="submit" id="botaoLogin" class="botao-grande waves-effect waves-light">
                    LOGAR
                </button>
                <a href="redefinir-senha.html" id="redefinir-senha" class="redefinir-senha">ESQUECEU SUA SENHA?</a>
            </form>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>