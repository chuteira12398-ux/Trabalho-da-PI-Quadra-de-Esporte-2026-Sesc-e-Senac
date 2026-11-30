
<?php

require_once 'conexao.php';

$pagina = $_GET['pagina'] ?? 'academia';

$menu = [
    'academia' => 'Academia',
    'aulas' => 'Aulas',
    'eventos' => 'Eventos',
    'loja' => 'Loja',
    'gourmet' => 'Espaço Gourmet'
];

// AULAS
$aulas = [
    [
        'nome' => 'Pilates',
        'professor' => 'Ana Souza',
        'descricao' => 'Exercícios de postura, equilíbrio, mobilidade e fortalecimento.',
        'dias' => 'Segunda e quinta',
        'horarios' => ['07:00', '08:00'],
        'preco' => 35,
        'vagas' => 12
    ],
    [
        'nome' => 'Funcional',
        'professor' => 'Rafael Lima',
        'descricao' => 'Treinamento para desenvolver força, coordenação e resistência.',
        'dias' => 'Segunda e quarta',
        'horarios' => ['18:00', '19:00'],
        'preco' => 30,
        'vagas' => 10
    ],
    [
        'nome' => 'Spinning',
        'professor' => 'Camila Santos',
        'descricao' => 'Exercícios em bicicletas com música e intensidade variada.',
        'dias' => 'Terça e sexta',
        'horarios' => ['19:00', '20:00'],
        'preco' => 30,
        'vagas' => 8
    ],
    [
        'nome' => 'Alongamento',
        'professor' => 'Lucas Ferreira',
        'descricao' => 'Exercícios de alongamento, mobilidade e relaxamento.',
        'dias' => 'Todos os dias',
        'horarios' => ['06:30', '07:30'],
        'preco' => 25,
        'vagas' => 15
    ]
];

// EVENTOS
$eventos = [
    ['nome' => 'Torneio de Futsal', 'data' => '20 de Setembro', 'hora' => '14:00', 'icone' => '⚽'],
    ['nome' => 'Campeonato de Vôlei', 'data' => '27 de Setembro', 'hora' => '16:00', 'icone' => '🏐'],
    ['nome' => 'Jogo Amistoso de Basquete', 'data' => '28 de Setembro', 'hora' => '10:00', 'icone' => '🏀']
];

// PRODUTOS
$produtos = [
    ['nome' => 'Camisa Dry Fit', 'preco' => '89,90', 'icone' => '👕'],
    ['nome' => 'Shorts de Treino', 'preco' => '59,90', 'icone' => '👖'],
    ['nome' => 'Chuteira Campo Sintético', 'preco' => '120,00', 'icone' => '👟'],
    ['nome' => 'Chuteira de Futsal', 'preco' => '50,00', 'icone' => '👟'],
    ['nome' => 'Tênis de Esteira', 'preco' => '100,00', 'icone' => '👟'],
    ['nome' => 'Bola de Futebol', 'preco' => '50,00', 'icone' => '⚽'],
    ['nome' => 'Bola de Vôlei', 'preco' => '50,00', 'icone' => '🏐'],
    ['nome' => 'Bola de Basquete', 'preco' => '50,00', 'icone' => '🏀']
];

// COMIDAS: CONSULTA AO MYSQL COM MYSQLI
$comidas = [];

$sqlComidas = "SELECT * FROM comidas ORDER BY categoria, nome";

$resultadoComidas = mysqli_query($conexao, $sqlComidas);

if (!$resultadoComidas) {
    die("Erro ao consultar comidas: " . mysqli_error($conexao));
}

while ($comida = mysqli_fetch_assoc($resultadoComidas)) {
    $comidas[] = $comida;
}

$mensagem = '';
$mensagemAula = '';
$inscricaoConcluida = false;
$aulaSelecionada = null;

// LOCALIZAR A AULA ESCOLHIDA
if ($pagina === 'aulas') {

    $nomeAula = $_GET['aula'] ?? $_POST['aula'] ?? '';

    foreach ($aulas as $aula) {
        if ($aula['nome'] === $nomeAula) {
            $aulaSelecionada = $aula;
            break;
        }
    }

    // CONFIRMAR INSCRIÇÃO
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_inscricao'])) {

        if (!$aulaSelecionada) {
            $mensagemAula = 'Aula não encontrada.';
        } else {

            $horarioEscolhido = $_POST['horario'] ?? '';
            $pagamento = $_POST['pagamento'] ?? '';

            $horarioValido = in_array(
                $horarioEscolhido,
                $aulaSelecionada['horarios']
            );

            $pagamentosPermitidos = [
                'PIX',
                'Cartão de crédito',
                'Cartão de débito'
            ];

            if (!$horarioValido || !in_array($pagamento, $pagamentosPermitidos)) {

                $mensagemAula = 'Selecione um horário e uma forma de pagamento válidos.';

            } else {

                $mensagemAula = 'Inscrição realizada com sucesso!';
                $inscricaoConcluida = true;

                $_SESSION['inscricao_aula'] = [
                    'aula' => $aulaSelecionada['nome'],
                    'professor' => $aulaSelecionada['professor'],
                    'horario' => $horarioEscolhido,
                    'pagamento' => $pagamento,
                    'preco' => $aulaSelecionada['preco']
                ];
            }
        }
    }
}

// RESERVA GOURMET
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pagina === 'gourmet') {

    $data = $_POST['data'] ?? '';
    $horario = $_POST['horario'] ?? '';

    if ($data && $horario) {
        $mensagem = "Solicitação de reserva para $data às $horario recebida!";
    } else {
        $mensagem = 'Preencha a data e o horário.';
    }
}

// FUNÇÃO PARA PROTEGER OS TEXTOS
function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SportPlex</title>

    <link rel="stylesheet" href="paginainicial.css">

    <style>
        .formulario-aula {
            max-width: 650px;
            margin: 25px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.10);
        }

        .formulario-aula label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .formulario-aula select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        .detalhes-aula {
            max-width: 650px;
            margin: 25px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.10);
        }

        .mensagem-aula {
            padding: 12px;
            margin: 15px 0;
            background: #e5f7e9;
            color: #176b2c;
            border-radius: 7px;
        }

        .botao-aula {
            display: inline-block;
            padding: 12px 20px;
            margin-top: 15px;
            background: #303f98;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        .botao-aula:hover {
            background: #24347f;
        }
    </style>
</head>

<body>

<header class="topo">

    <a href="paginainicial.php" class="logo">
        SP <span>SPORTPLEX</span>
    </a>

    <nav>
        <?php foreach ($menu as $link => $nome): ?>

            <a href="paginainicial.php?pagina=<?= h($link) ?>"
               class="<?= $pagina === $link ? 'ativo' : '' ?>">

                <?= h($nome) ?>

            </a>

        <?php endforeach; ?>
    </nav>

</header>

<div class="botoes-acesso">

    <a href="cadastro.php" class="btn-verde">Criar conta</a>

    <a href="login.php" class="btn-verde">Entrar</a>

</div>

<main class="container">

<?php if ($pagina === 'academia'): ?>

    <h1>Academia</h1>

    <p class="subtitulo">
        Conheça nossa estrutura e equipamentos.
    </p>

    <section class="banner academia">
        <div>
            <h2>Treine na SportPlex</h2>
            <p>Uma estrutura completa para você alcançar seus objetivos.</p>
        </div>
    </section>

    <div class="indicadores">

        <div class="indicador">
            <h2>35%</h2>
            <p>Ocupação</p>
            <a href="ocupacoes.php" class="btn-indicador">
                Ver ocupações
            </a>
        </div>

        <div class="indicador">
            <h2>Premium</h2>
            <p>Plano</p>
            <a href="planos.php" class="btn-indicador">
                Ver planos
            </a>
        </div>

    </div>

    <h2 class="titulo-secao">
        Equipamentos em destaque na SportPlex
    </h2>

    <section class="grade">

        <article class="card">
            <div class="foto musculacao"></div>
            <h3>Musculação</h3>
        </article>

        <article class="card">
            <div class="foto cardio"></div>
            <h3>Cardio</h3>
        </article>

        <article class="card">
            <div class="foto funcional"></div>
            <h3>Funcional</h3>
        </article>

    </section>


<?php elseif ($pagina === 'aulas'): ?>

    <h1>Aulas SportPlex</h1>

    <p class="subtitulo">
        Conheça nossos professores e escolha sua atividade.
    </p>

    <?php if (!$aulaSelecionada): ?>

        <section class="lista">

            <?php foreach ($aulas as $aula): ?>

                <article class="card-aula">

                    <div class="icone-aula">🏋️</div>

                    <div class="info">

                        <h3><?= h($aula['nome']) ?></h3>

                        <p>Professor: <?= h($aula['professor']) ?></p>

                        <p><?= h($aula['dias']) ?></p>

                        <p>Horários:
                            <?= h(implode(' e ', $aula['horarios'])) ?>
                        </p>

                        <p>
                            R$ <?= number_format($aula['preco'], 2, ',', '.') ?> por aula
                        </p>

                        <small>
                            <?= h($aula['vagas']) ?> vagas disponíveis
                        </small>

                    </div>

                    <a href="paginainicial.php?pagina=aulas&aula=<?= urlencode($aula['nome']) ?>"
                       class="botao pequeno">

                        Participar

                    </a>

                </article>

            <?php endforeach; ?>

        </section>

    <?php else: ?>

        <section class="detalhes-aula">

            <h2><?= h($aulaSelecionada['nome']) ?></h2>

            <h3>
                Professor: <?= h($aulaSelecionada['professor']) ?>
            </h3>

            <p><?= h($aulaSelecionada['descricao']) ?></p>

            <p>
                <strong>Dias das aulas:</strong>
                <?= h($aulaSelecionada['dias']) ?>
            </p>

            <p>
                <strong>Horários:</strong>
                <?= h(implode(' e ', $aulaSelecionada['horarios'])) ?>
            </p>

            <p>
                <strong>Vagas disponíveis:</strong>
                <?= h($aulaSelecionada['vagas']) ?>
            </p>

            <p>
                <strong>Preço por aula:</strong>
                R$ <?= number_format($aulaSelecionada['preco'], 2, ',', '.') ?>
            </p>

        </section>

        <section class="formulario-aula">

            <h2>Inscrição na aula</h2>

            <?php if ($mensagemAula): ?>

                <div class="mensagem-aula">
                    <?= h($mensagemAula) ?>
                </div>

            <?php endif; ?>

            <?php if (!$inscricaoConcluida): ?>

                <form method="POST"
                      action="paginainicial.php?pagina=aulas&aula=<?= urlencode($aulaSelecionada['nome']) ?>">

                    <input type="hidden"
                           name="aula"
                           value="<?= h($aulaSelecionada['nome']) ?>">

                    <label>Escolha o horário:</label>

                    <select name="horario" required>

                        <option value="">Selecione um horário</option>

                        <?php foreach ($aulaSelecionada['horarios'] as $horario): ?>

                            <option value="<?= h($horario) ?>">
                                <?= h($horario) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <label>Forma de pagamento:</label>

                    <select name="pagamento" required>

                        <option value="">Selecione uma forma de pagamento</option>

                        <option value="PIX">PIX</option>

                        <option value="Cartão de crédito">
                            Cartão de crédito
                        </option>

                        <option value="Cartão de débito">
                            Cartão de débito
                        </option>

                    </select>

                    <p>
                        <strong>Total:</strong>
                        R$ <?= number_format($aulaSelecionada['preco'], 2, ',', '.') ?>
                    </p>

                    <button type="submit"
                            name="confirmar_inscricao"
                            class="botao-aula">

                        Confirmar inscrição e pagamento

                    </button>

                </form>

            <?php else: ?>

                <p>
                    Aula: <?= h($aulaSelecionada['nome']) ?>
                </p>

                <p>
                    Professor: <?= h($aulaSelecionada['professor']) ?>
                </p>

                <p>
                    Horário escolhido:
                    <?= h($_SESSION['inscricao_aula']['horario']) ?>
                </p>

                <p>
                    Pagamento:
                    <?= h($_SESSION['inscricao_aula']['pagamento']) ?>
                </p>

                <p>
                    Valor:
                    R$ <?= number_format($aulaSelecionada['preco'], 2, ',', '.') ?>
                </p>

                <p>
                    Pagamento demonstrativo. Nenhuma cobrança real foi realizada.
                </p>

            <?php endif; ?>

            <a href="paginainicial.php?pagina=aulas" class="botao-aula">
                Voltar para todas as aulas
            </a>

        </section>

    <?php endif; ?>


<?php elseif ($pagina === 'eventos'): ?>

    <h1>Eventos e Campeonatos</h1>

    <p class="subtitulo">
        Confira os próximos eventos da SportPlex.
    </p>

    <section class="lista">

        <?php foreach ($eventos as $evento): ?>

            <article class="card-evento">

                <div class="icone-evento">
                    <?= h($evento['icone']) ?>
                </div>

                <div class="info">

                    <h3><?= h($evento['nome']) ?></h3>

                    <p>
                        <?= h($evento['data']) ?>
                        às <?= h($evento['hora']) ?>
                    </p>

                    <small>Inscrições abertas todos os dias</small>

                </div>

                <a href="reservas.php" class="botao-reserva-evento">
                    Reservar horário
                </a>

            </article>

        <?php endforeach; ?>

    </section>

    <div class="convite-reserva">

        <h2>Jogue com seus amigos!</h2>

        <p>
            Escolha uma quadra, marque um horário
            e organize sua partida na SportPlex.
        </p>

        <a href="reservas.php" class="botao-reserva-evento">
            Clique aqui para reservar um horário com seus amigos
        </a>

    </div>


<?php elseif ($pagina === 'loja'): ?>

    <h1>Loja SportPlex</h1>

    <p class="subtitulo">
        Encontre vários produtos para seus treinos diários.
    </p>

    <input type="search"
           id="busca"
           placeholder="Buscar produtos..."
           class="pesquisa">

    <section class="produtos">

        <?php foreach ($produtos as $produto): ?>

            <article class="card-produto">

                <div class="produto-icone">
                    <?= h($produto['icone']) ?>
                </div>

                <h3><?= h($produto['nome']) ?></h3>

                <p class="preco">
                    R$ <?= h($produto['preco']) ?>
                </p>

                <a href="pagamento_loja.php?nome=<?= urlencode($produto['nome']) ?>&preco=<?= urlencode($produto['preco']) ?>"
                   class="botao">

                    Comprar

                </a>

            </article>

        <?php endforeach; ?>

    </section>


<?php elseif ($pagina === 'gourmet'): ?>

    <h1>Espaço Gourmet</h1>

    <p class="subtitulo">
        Um ambiente especial para reunir os amigos enquanto vocês almoçam ou jantam.
    </p>

    <section class="banner gourmet">

        <div>
            <h2>Seu momento de lazer</h2>
            <p>Conforto e qualidade em um só lugar.</p>
        </div>

    </section>

    <a href="reserva_gourmet.php" class="botao">
        Clique aqui para você reservar o seu Espaço Gourmet
    </a>

    <?php if ($mensagem): ?>

        <p class="mensagem">
            <?= h($mensagem) ?>
        </p>

    <?php endif; ?>


<?php else: ?>

    <h1>Página não encontrada</h1>

    <a href="paginainicial.php?pagina=academia" class="botao">
        Voltar ao início
    </a>

<?php endif; ?>

</main>

<footer>

    <p>
        2026 SportPlex | Site feito pelo: Igor, Ronny, Matheus Miranda,
        Gabriel Brey, Bernardo, Vitoria, Luis Henrique e Murilo Schimidt.
    </p>

</footer>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const busca = document.getElementById("busca");
    const produtos = document.querySelectorAll(".card-produto");

    if (busca) {

        busca.addEventListener("input", function () {

            const pesquisa = busca.value.toLowerCase().trim();

            produtos.forEach(function (produto) {

                const nome = produto.textContent.toLowerCase();

                produto.style.display = nome.includes(pesquisa) ? "" : "none";

            });

        });

    }

    const botoes = document.querySelectorAll(
        "button, a, input[type='submit'], input[type='button']"
    );

    botoes.forEach(function (botao) {

        botao.style.transition = "all 0.3s ease";

        botao.addEventListener("mouseenter", function () {
            botao.style.transform = "translateY(-4px) scale(1.04)";
            botao.style.boxShadow = "0 8px 18px rgba(32, 63, 155, 0.25)";
        });

        botao.addEventListener("mouseleave", function () {
            botao.style.transform = "translateY(0) scale(1)";
            botao.style.boxShadow = "none";
        });

    });

});

</script>

</body>
</html>
