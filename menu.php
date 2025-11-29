<nav>
    <div class="nav-wrapper">
        <a href="home.php" class="brand-logo left hide-on-small-only"><img src="img/logo.png" style="height: 40px; margin-top:10px; filter: brightness(0) invert(1);"></a>
        <a href="#" data-target="mobile-demo" class="sidenav-trigger"><i class="material-icons">menu</i></a>
        <ul class="right hide-on-med-and-down">
            <li><a href="home.php">INÍCIO</a></li>
            <li><a href="sobre-nos.php">SOBRE NÓS</a></li>
            <li><a href="acaoLogin.php?acao=logoff" style="background-color: rgba(0,0,0,0.2);">SAIR (<?php echo $_SESSION['user']; ?>)</a></li>
        </ul>
    </div>
</nav>
<ul class="sidenav" id="mobile-demo">
    <li><a href="home.php">Início</a></li>
    <li><a href="sobre-nos.php">Sobre Nós</a></li>
    <li><a href="acaoLogin.php?acao=logoff">Sair</a></li>
</ul>