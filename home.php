<?php include 'valida.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Genetipet - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined|Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bitter:wght@400;700&family=Lilita+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">    
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
        <div>
            <div class="row" style="margin-bottom: 0;">
                <div class="input-field col s12">
                    <i class="material-icons prefix">search</i>
                    <input id="procurar" type="text" placeholder="Pesquise por nome ou raça...">
                </div>
            </div>
        </div>
        

        <h4 class="fonte-lilita" style="color: #67594E; margin-bottom: 20px;">Meus Pets Registrados</h4>
        <div class="row" id="grid-cachorros">
            <div class="col s12 center-align">
                <div class="preloader-wrapper active">
                    <div class="spinner-layer spinner-green-only">
                        <div class="circle-clipper left"><div class="circle"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fixed-action-btn">
        <a href="novo-pet.php" class="btn-floating btn-large brown waves-effect waves-light tooltipped" data-position="left" data-tooltip="Adicionar Novo Pet">
            <i class="material-icons">add</i>
        </a>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>