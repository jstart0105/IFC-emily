<?php include 'valida.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Genetipet - Novo Cadastro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bitter:wght@400;700&family=Lilita+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <nav>
        <div class="nav-wrapper container">
            <a href="home.php" class="brand-logo left" style="font-family: 'Lilita One'; font-size: 1.5rem;">Novo Pedigree</a>
            <ul class="right">
                <li><a href="home.php"><i class="material-icons left">arrow_back</i> Cancelar</a></li>
            </ul>
        </div>
    </nav>
    <div class="container">
        <div class="form-card">
            <h4 class="center-align" style="font-family: 'Lilita One'; color: #619885;">Ficha de Registro</h4>
            <form id="form-novo-pet">
                <h5 class="titulo-novo-pet">Identificação</h5>
                <div class="row">
                    <div class="input-field col s12 m6">
                        <input id="nome" type="text" required>
                        <label for="nome">Nome do Cachorro</label>
                    </div>
                    <div class="input-field col s12 m6">
                        <input id="raca" type="text" required>
                        <label for="raca">Raça</label>
                    </div>
                    <div class="input-field col s12 m6">
                        <input id="nascimento" type="date" required>
                        <label for="nascimento">Data de Nascimento</label>
                    </div>
                    <div class="input-field col s12 m6">
                        <input id="url-foto" type="url">
                        <label for="url-foto">URL da Foto (opcional)</label>
                        <span class="helper-text">Cole o link de uma imagem da internet</span>
                    </div>
                    <div class="input-field col s12">
                        <textarea id="story" class="materialize-textarea"></textarea>
                        <label for="story">Uma pequena história sobre ele</label>
                    </div>
                </div>
                <h5 class="titulo-novo-pet">Filiação</h5>
                <div class="row">
                    <div class="input-field col s6">
                        <input id="nome-pai" type="text">
                        <label for="nome-pai">Nome do Pai</label>
                    </div>
                    <div class="input-field col s6">
                        <input id="raca-pai" type="text">
                        <label for="raca-pai">Raça do Pai</label>
                    </div>
                    <div class="input-field col s6">
                        <input id="nome-mae" type="text">
                        <label for="nome-mae">Nome da Mãe</label>
                    </div>
                    <div class="input-field col s6">
                        <input id="raca-mae" type="text">
                        <label for="raca-mae">Raça da Mãe</label>
                    </div>
                </div>
                <h5 class="titulo-novo-pet">Ancestrais</h5>
                <div class="row">
                    <div class="input-field col s6 m3">
                        <input id="avo-paterno" type="text">
                        <label for="avo-paterno">Avô Paterno</label>
                    </div>
                    <div class="input-field col s6 m3">
                        <input id="avo-paterna" type="text">
                        <label for="avo-paterna">Avó Paterna</label>
                    </div>
                    <div class="input-field col s6 m3">
                        <input id="avo-materno" type="text">
                        <label for="avo-materno">Avô Materno</label>
                    </div>
                    <div class="input-field col s6 m3">
                        <input id="avo-materna" type="text">
                        <label for="avo-materna">Avó Materna</label>
                    </div>
                </div>
                <h5 class="titulo-novo-pet">Saúde</h5>
                <div class="row">
                    <div class="input-field col s12 m6">
                        <input id="doencas" type="text">
                        <label for="doencas">Doenças</label>
                    </div>
                    <div class="input-field col s12 m6">
                        <input id="problemas" type="text">
                        <label for="problemas">Outros Problemas</label>
                    </div>
                    <div class="input-field col s12">
                        <input id="vacinas-tomadas" type="text" placeholder="Ex: V10, Raiva">
                        <label for="vacinas-tomadas">Vacinas Realizadas (separe por vírgula)</label>
                    </div>
                    <div class="input-field col s12">
                        <input id="vacinas-pendentes" type="text" placeholder="Ex: Giárdia">
                        <label for="vacinas-pendentes">Vacinas Pendentes (separe por vírgula)</label>
                    </div>
                </div>
                <div class="row">
                    <div class="col s12">
                        <button class="btn botao-grande-novo-pet waves-effect waves-light" type="submit">
                            SALVAR NOVO PET
                            <i class="material-icons right">save</i>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>