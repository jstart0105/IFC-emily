document.addEventListener('DOMContentLoaded', function() {
    //inicializa componentes do materialize
    M.AutoInit();
    iniciarLocalStorage();

    //logica da tela principal
    if (document.getElementById('grid-cachorros')) {
        carregarCachorros();
        pesquisarCachorroRaca();
    } 

    //logica de perfil do pet
    else if (document.getElementById('nome-pet')) {
        carregarPerfilPet();
    } 
    //logica de cadastro de novo pet
    else if (document.getElementById('form-novo-pet')) {
        formularioNovoPet();
    }

    if (document.querySelector('.body-paginas-cadastrais')) {
        acaoIcones();
    }

    //botao logar da pagina login
    botaoLogin();
});
function iniciarLocalStorage() {
    const cachorrosExemplo = [
        {
            id: 'dog_001',
            nome: 'Thor',
            raca: 'Golden Retriever',
            foto: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ00Ym3TKb6yQILTznwHr4tqBf4oaZDqQffaQ&s',
            nomePai: 'Zeus',
            racaPai: 'Golden Retriever',
            nomeMae: 'Athena',
            racaMae: 'Golden Retriever',
            nascimento: '2020-05-15',
            historia: 'Thor é um cão extremamente dócil e energético. Adora nadar e brincar de buscar bolinha.',
            saude: {
                doencas: 'Nenhuma',
                problemas: 'Leve displasia (controlada)',
                vacinasPendentes: ['Giárdia'],
                vacinasRealizadas: ['V10', 'Antirrábica', 'Tosse dos Canis']
            },
            ancestrais: {
                avoPaterno: 'Apollo (Golden)',
                avoPaterna: 'Hera (Golden)',
                avoMaterno: 'Odin (Golden)',
                avoMaterna: 'Freya (Golden)'
            }
        },
        {
            id: 'dog_002',
            nome: 'Luna',
            raca: 'Bulldog Francês',
            foto: 'https://img.olx.com.br/images/13/139503391376900.jpg',
            nomePai: 'Paco',
            racaPai: 'Bulldog Francês',
            nomeMae: 'Lola',
            racaMae: 'Bulldog Francês',
            nascimento: '2021-08-10',
            historia: 'Luna é a mascote da casa. Preguiçosa mas muito carinhosa.',
            saude: {
                doencas: 'Dermatite atópica',
                problemas: 'Nenhum',
                vacinasPendentes: [],
                vacinasRealizadas: ['V8', 'Antirrábica']
            },
            ancestrais: {
                avoPaterno: 'Brutus (Bulldog)',
                avoPaterna: 'Chanel (Bulldog)',
                avoMaterno: 'Hugo (Bulldog)',
                avoMaterna: 'Coco (Bulldog)'
            }
        }
    ];
    if (!localStorage.getItem('genetipet_cachorros')) {
        localStorage.setItem('genetipet_cachorros', JSON.stringify(cachorrosExemplo));
    }
}

function acaoIcones() {
    const limparCampoUsuario = document.getElementById('limparCampoUsuario');
    const inputUsuario = document.getElementById('usuario');
    const limparCampoEmail = document.getElementById('limparCampoEmail');
    const inputEmail = document.getElementById('email');

    if (limparCampoUsuario && inputUsuario) {
        limparCampoUsuario.addEventListener('click', function() {
            inputUsuario.value = '';
            inputUsuario.focus();
        });
    }
    if (limparCampoEmail && inputEmail) {
        limparCampoEmail.addEventListener('click', function() {
            inputEmail.value = '';
            inputEmail.focus();
        });
    }
    alternarSenha('verSenha', 'senha');     
    alternarSenha('verConfirmacaoSenha', 'confirmarSenha'); //usado no cadastro
    alternarSenha('verConfirmarSenha', 'confirmarSenha');   //usado no redefinir
}

function alternarSenha(botaoId, inputId) {
    const botao = document.getElementById(botaoId);
    const input = document.getElementById(inputId);
    
    if (botao && input) {
        botao.addEventListener('click', function() {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            //muda o icone
            this.textContent = type === 'password' ? 'visibility_off' : 'visibility';
        });
    }
}
// 
function botaoLogin() {
    const botaoLogin = document.getElementById('login');
    if (botaoLogin) {
        botaoLogin.addEventListener('click', function() {
            window.location.href = "login.php";
        });
    }
}

function carregarCachorros() {
    const cachorros = JSON.parse(localStorage.getItem('genetipet_cachorros'));
    const grid = document.getElementById('grid-cachorros');
    
    if (!grid) return;
    grid.innerHTML = ''; 
    cachorros.forEach(cachorro => {
        const cardHTML = `
            <div class="col s12 m6 l4 dog-card-container">
                <div class="card hoverable card-cachorro" onclick="verPet('${cachorro.id}')" style="cursor: pointer; border-radius: 15px; overflow: hidden;">
                    <div class="card-imagem">
                        <img src="${cachorro.foto}" alt="${cachorro.nome}" style="height: 200px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/300?text=Sem+Foto'">
                        <span class="card-titulo" style="font-family: 'Lilita One'; text-shadow: 1px 1px 2px black;">${cachorro.nome}</span>
                    </div>
                    <div class="card-content">
                        <p class="breed-text"><i class="material-icons tiny">fiber_manual_record</i> ${cachorro.raca}</p>
                    </div>
                </div>
            </div>
        `;
        grid.innerHTML += cardHTML;
    });
}

function pesquisarCachorroRaca() {
    const inputPesquisa = document.getElementById('procurar');
    if(!inputPesquisa) return;
    inputPesquisa.addEventListener('keyup', (e) => {
        const termo = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.dog-card-container');        
        cards.forEach(card => {
            const nome = card.querySelector('.card-titulo').innerText.toLowerCase();
            const raca = card.querySelector('.breed-text').innerText.toLowerCase();
            
            if (nome.includes(termo) || raca.includes(termo)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

function verPet(id) {
    localStorage.setItem('id_pet_selecionado', id);
    window.location.href = 'perfil-pet.html';
}

function carregarPerfilPet() {
    const id = localStorage.getItem('id_pet_selecionado');
    const cachorros = JSON.parse(localStorage.getItem('genetipet_cachorros'));
    const cachorro = cachorros.find(d => d.id === id);

    if (!cachorro) {
        M.toast({html: 'Erro: Pet não encontrado!', classes: 'red'});
        setTimeout(() => window.location.href = 'home.php', 1000);
        return;
    }

    const imgFoto = document.getElementById('foto-pet');
    if(imgFoto) imgFoto.src = cachorro.foto;    
    definir('nome-pet', cachorro.nome);
    definir('raca-pet', cachorro.raca);
    definir('historia-pet', cachorro.historia);

    //aba sobre
    definir('nascimento', formatarData(cachorro.nascimento));
    definir('pai', cachorro.nomePai);
    definir('raca-pai', cachorro.racaPai);
    definir('mae', cachorro.nomeMae);
    definir('raca-mae', cachorro.racaMae);

    //aba saude
    definir('doencas', cachorro.saude.doencas || 'Nenhuma');
    definir('problemas', cachorro.saude.problemas || 'Nenhum');

    // lista de vacinas
    const listaVacinas = document.getElementById('lista-vacinas');
    if (listaVacinas) {
        let vacHTML = '<ul class="collection with-header" style="border: none;"><li class="collection-header" style="background: transparent; padding-left: 0;"><h6>Histórico Vacinal</h6></li>';

        //vacinas realizadas
        if(cachorro.saude.vacinasRealizadas){
            cachorro.saude.vacinasRealizadas.forEach(v => {
                vacHTML += `<li class="collection-item"><div>${v}<a href="#!" class="secondary-content"><i class="material-icons green-text">check_circle</i></a></div></li>`;
            });
        }
        
        //vacinas pendentes
        if(cachorro.saude.vacinasPendentes){
            cachorro.saude.vacinasPendentes.forEach(v => {
                vacHTML += `<li class="collection-item"><div>${v}<a href="#!" class="secondary-content"><i class="material-icons orange-text">warning</i></a></div></li>`;
            });
        }
        vacHTML += '</ul>';
        listaVacinas.innerHTML = vacHTML;
    }
    // arvore genealógica
    definir('pai-arvore', cachorro.nomePai);
    definir('mae-arvore', cachorro.nomeMae);
    definir('arvore-avo-paterno', cachorro.ancestrais.avoPaterno);
    definir('arvore-avo-paterna', cachorro.ancestrais.avoPaterna);
    definir('arvore-avo-materno', cachorro.ancestrais.avoMaterno);
    definir('arvore-avo-materna', cachorro.ancestrais.avoMaterna);
    definir('eu-arvore', cachorro.nome);
}

function definir(id, texto) {
    const el = document.getElementById(id);
    if (el) el.innerText = texto;
}

function formularioNovoPet() {
    const form = document.getElementById('form-novo-pet');
    if(!form) return;
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const novoCachorro = {
            id: 'dog_' + Date.now(),
            nome: obterValor('nome'),
            raca: obterValor('raca'),
            nascimento: obterValor('nascimento'),
            foto: obterValor('url-foto') || 'https://via.placeholder.com/300?text=Pet+Genetipet',
            historia: obterValor('story'),
            nomePai: obterValor('nome-pai'),
            racaPai: obterValor('raca-pai'),
            nomeMae: obterValor('nome-mae'),
            racaMae: obterValor('raca-mae'),
            saude: {
                doencas: obterValor('doencas'),
                problemas: obterValor('problemas'),
                vacinasRealizadas: obterValor('vacinas-tomadas').split(',').map(s=>s.trim()).filter(s=>s),
                vacinasPendentes: obterValor('vacinas-pendentes').split(',').map(s=>s.trim()).filter(s=>s)
            },            
            ancestrais: {
                avoPaterno: obterValor('avo-paterno'),
                avoPaterna: obterValor('avo-paterna'),
                avoMaterno: obterValor('avo-materno'),
                avoMaterna: obterValor('avo-materna')
            }
        };
        //salva no LocalStorage
        const cachorros = JSON.parse(localStorage.getItem('genetipet_cachorros')) || [];
        cachorros.push(novoCachorro);
        localStorage.setItem('genetipet_cachorros', JSON.stringify(cachorros));

        M.toast({html: 'Pet cadastrado com sucesso!', classes: 'rounded green'});
        setTimeout(() => {
            window.location.href = 'home.php';
        }, 1000);
    });
}

function obterValor(id) {
    const el = document.getElementById(id);
    return el ? el.value : '';
}

function formatarData(dataString) {
    if(!dataString) return '--/--/----';
    const partesData = dataString.split('-'); 
    if(partesData.length === 3) {
        return `${partesData[2]}/${partesData[1]}/${partesData[0]}`;
    }
    return dataString;
}