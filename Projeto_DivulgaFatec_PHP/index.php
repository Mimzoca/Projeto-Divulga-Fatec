<?php
declare(strict_types=1);

require_once 'config.php';
require_once 'classes.php';
require_once 'funcoes.php';

$pdo = conectarBanco();
$mensagem = '';
$erro = '';

// Gravação: exclusão, atualização e inclusão conforme a ação enviada.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    try {
        switch ($acao) {
            case 'excluir':
                $idExcluir = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
                if ($idExcluir) {
                    $stmt = $pdo->prepare('DELETE FROM publicacoes WHERE id = :id');
                    $stmt->execute([':id' => $idExcluir]);
                    $mensagem = 'Publicação excluída com sucesso.';
                } else {
                    $erro = 'Publicação inválida para exclusão.';
                }
                break;

            case 'salvar':
            case 'editar':
                $titulo = limparEspacos($_POST['titulo'] ?? '');
                $descricao = limparEspacos($_POST['descricao'] ?? '');
                $data = $_POST['data_publicacao'] ?? '';
                $autorId = filter_input(INPUT_POST, 'autor_id', FILTER_VALIDATE_INT);
                $tipoId = filter_input(INPUT_POST, 'tipo_publicacao_id', FILTER_VALIDATE_INT);
                $divulgacaoId = filter_input(INPUT_POST, 'divulgacao_id', FILTER_VALIDATE_INT);
                $dataValida = DateTime::createFromFormat('Y-m-d', $data);
                $tituloInvalido = ($titulo === '' || strlen($titulo) < 3);
                $relacionamentosOk = ($autorId && $tipoId && $divulgacaoId);
                $editando = ($acao === 'editar');
                $id = $editando ? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) : 0;

                if ($tituloInvalido || !$relacionamentosOk || !$dataValida) {
                    $erro = 'Informe título, data, autor, tipo e evento de divulgação.';
                } elseif ($editando && !$id) {
                    $erro = 'Publicação inválida para edição.';
                } elseif ($editando) {
                    $sql = 'UPDATE publicacoes
                            SET titulo = :titulo, descricao = :descricao, data_publicacao = :data,
                                autor_id = :autor, tipo_publicacao_id = :tipo, divulgacao_id = :divulgacao
                            WHERE id = :id';
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':titulo' => $titulo,
                        ':descricao' => $descricao,
                        ':data' => $dataValida->format('Y-m-d'),
                        ':autor' => $autorId,
                        ':tipo' => $tipoId,
                        ':divulgacao' => $divulgacaoId,
                        ':id' => $id
                    ]);
                    $mensagem = 'Publicação "' . $titulo . '" atualizada.';
                } else {
                    $sql = 'INSERT INTO publicacoes
                            (titulo, descricao, data_publicacao, autor_id, tipo_publicacao_id, divulgacao_id)
                            VALUES (:titulo, :descricao, :data, :autor, :tipo, :divulgacao)';
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':titulo' => $titulo,
                        ':descricao' => $descricao,
                        ':data' => $dataValida->format('Y-m-d'),
                        ':autor' => $autorId,
                        ':tipo' => $tipoId,
                        ':divulgacao' => $divulgacaoId
                    ]);
                    $mensagem = 'Publicação "' . $titulo . '" cadastrada.';
                }
                break;

            case 'salvarDivulgacao':
                $nomeEvento = limparEspacos($_POST['nome_evento'] ?? '');
                $localEvento = limparEspacos($_POST['local_evento'] ?? '');
                $descricaoEvento = limparEspacos($_POST['descricao_evento'] ?? '');
                $dataEvento = $_POST['data_evento'] ?? '';
                $convidadoId = filter_input(INPUT_POST, 'convidado_id', FILTER_VALIDATE_INT);
                $nomeConvidado = limparEspacos($_POST['nome_convidado'] ?? '');
                $emailConvidado = trim($_POST['email_convidado'] ?? '');
                $dataEventoValida = DateTime::createFromFormat('Y-m-d\TH:i', $dataEvento);

                if ($nomeEvento === '' || $localEvento === '' || !$dataEventoValida) {
                    $erro = 'Informe nome, local e data do evento.';
                } elseif (!$convidadoId && ($nomeConvidado === '' || !filter_var($emailConvidado, FILTER_VALIDATE_EMAIL))) {
                    $erro = 'Selecione um convidado ou informe nome e e-mail de um novo.';
                } else {
                    if (!$convidadoId) {
                        $stmt = $pdo->prepare('INSERT INTO convidados (nome, email) VALUES (:nome, :email)');
                        $stmt->execute([':nome' => $nomeConvidado, ':email' => $emailConvidado]);
                        $convidadoId = (int) $pdo->lastInsertId();
                    }
                    $stmt = $pdo->prepare(
                        'INSERT INTO divulgacoes (nome_evento, local_evento, data_evento, descricao, convidado_id)
                         VALUES (:nome, :local, :data, :descricao, :convidado)'
                    );
                    $stmt->execute([
                        ':nome' => $nomeEvento,
                        ':local' => $localEvento,
                        ':data' => $dataEventoValida->format('Y-m-d H:i:s'),
                        ':descricao' => $descricaoEvento,
                        ':convidado' => $convidadoId
                    ]);
                    $mensagem = 'Evento "' . $nomeEvento . '" cadastrado.';
                }
                break;

            case 'salvarAutor':
                $nomeAutor = limparEspacos($_POST['nome_autor'] ?? '');
                $emailAutor = trim($_POST['email_autor'] ?? '');
                $classificacaoId = filter_input(INPUT_POST, 'classificacao_id', FILTER_VALIDATE_INT);
                if ($nomeAutor === '' || !$classificacaoId || !filter_var($emailAutor, FILTER_VALIDATE_EMAIL)) {
                    $erro = 'Informe nome, e-mail válido e classificação do autor.';
                } else {
                    $stmt = $pdo->prepare(
                        'INSERT INTO autores (nome, email, classificacao_id) VALUES (:nome, :email, :classificacao)'
                    );
                    $stmt->execute([
                        ':nome' => $nomeAutor,
                        ':email' => $emailAutor,
                        ':classificacao' => $classificacaoId
                    ]);
                    $mensagem = 'Autor "' . $nomeAutor . '" cadastrado.';
                }
                break;

            default:
                $erro = 'Ação inválida.';
                break;
        }
    } catch (PDOException $excecao) {
        $erro = ($excecao->getCode() == '23000')
            ? 'Não foi possível gravar: e-mail repetido ou vínculo inválido.'
            : 'Não foi possível gravar os dados.';
    }
}

// Leitura das tabelas de apoio.
$tipos = $pdo->query('SELECT id, nome FROM tipos_publicacao ORDER BY nome')->fetchAll();
$classificacoes = $pdo->query('SELECT id, nome FROM classificacoes ORDER BY nome')->fetchAll();

$convidados = [];
$consultaConvidados = $pdo->query('SELECT id, nome, email FROM convidados ORDER BY nome');
while ($convidado = $consultaConvidados->fetch()) {
    $convidados[] = $convidado;
}

$autores = $pdo->query(
    'SELECT a.id, a.nome, a.email, a.classificacao_id, c.nome AS nome_classificacao
     FROM autores a
     INNER JOIN classificacoes c ON c.id = a.classificacao_id
     ORDER BY a.nome'
)->fetchAll();

$divulgacoes = $pdo->query(
    'SELECT d.id, d.nome_evento, d.local_evento, d.data_evento, d.descricao, d.convidado_id,
            cv.nome AS nome_convidado, cv.email AS email_convidado
     FROM divulgacoes d
     INNER JOIN convidados cv ON cv.id = d.convidado_id
     ORDER BY d.data_evento'
)->fetchAll();

// Leitura das publicações com autor, classificação, tipo, evento e convidado.
$sql = 'SELECT p.id, p.titulo, p.descricao, p.data_publicacao, p.autor_id, p.tipo_publicacao_id, p.divulgacao_id,
               a.nome AS nome_autor, a.email AS email_autor, c.nome AS nome_classificacao,
               t.nome AS nome_tipo, d.nome_evento, d.local_evento, d.data_evento, cv.nome AS nome_convidado
        FROM publicacoes p
        INNER JOIN autores a ON a.id = p.autor_id
        INNER JOIN classificacoes c ON c.id = a.classificacao_id
        INNER JOIN tipos_publicacao t ON t.id = p.tipo_publicacao_id
        INNER JOIN divulgacoes d ON d.id = p.divulgacao_id
        INNER JOIN convidados cv ON cv.id = d.convidado_id
        ORDER BY p.id DESC';
$publicacoes = $pdo->query($sql)->fetchAll();

$nomesTipo = [];
foreach ($tipos as $tipo) {
    $nomesTipo[] = $tipo['nome'];
}

$filtro = $_GET['tipo'] ?? 'Todos';
if ($filtro !== 'Todos' && !in_array($filtro, $nomesTipo, true)) {
    $filtro = 'Todos';
}

switch ($filtro) {
    case 'Livro':
        $tituloFiltro = 'Livros';
        break;
    case 'Artigo':
        $tituloFiltro = 'Artigos';
        break;
    case 'Revista':
        $tituloFiltro = 'Revistas';
        break;
    case 'TCC':
        $tituloFiltro = 'TCCs';
        break;
    default:
        $tituloFiltro = ($filtro == 'Todos') ? 'Todas as publicações' : $filtro;
        break;
}

// Conta o acervo inteiro, antes do filtro da tela.
$totalContado = 0;
$somaCaracteres = 0;
$totaisPorTipo = [];
for ($i = 0; $i < count($publicacoes); $i++) {
    $nomeTipo = $publicacoes[$i]['nome_tipo'];
    if (!isset($totaisPorTipo[$nomeTipo])) {
        $totaisPorTipo[$nomeTipo] = 0;
    }
    $totaisPorTipo[$nomeTipo] += 1;
    $somaCaracteres += strlen((string) $publicacoes[$i]['titulo']);
    adicionarContador($totalContado);
}

if ($filtro !== 'Todos') {
    $publicacoes = array_values(array_filter($publicacoes, function ($item) use ($filtro) {
        return $item['nome_tipo'] === $filtro;
    }));
}

$quantidadeEventos = count($divulgacoes);
$mediaTitulo = $totalContado > 0 ? $somaCaracteres / $totalContado : 0;
$saldo = $totalContado - $quantidadeEventos;
$quantidadeLista = count($publicacoes);
$temPublicacoes = ($totalContado > 0 && $totalContado >= 1);
$semPublicacoes = ($quantidadeLista == 0 || $quantidadeLista < 0);
$textoStatus = $temPublicacoes ? 'Publicações cadastradas' : 'Nenhuma publicação';

$legendaTipos = '';
foreach ($totaisPorTipo as $nomeTipo => $quantidade) {
    $legendaTipos .= $nomeTipo . ': ' . $quantidade . ' · ';
}
$legendaTipos = rtrim($legendaTipos, ' · ');

$textoClassificacoes = '';
foreach ($classificacoes as $classificacao) {
    $textoClassificacoes .= $classificacao['nome'] . ', ';
}
$textoClassificacoes = rtrim($textoClassificacoes, ', ');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DivulgaFatec | Publicações</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topo">
    <div class="container topo-conteudo">
        <div>
            <span class="marca">DIVULGA<span>FATEC</span></span>
            <p>Portal de publicações e eventos</p>
        </div>
        <a class="botao botao-claro" href="#cadastro">Nova publicação</a>
    </div>
</header>

<main class="container">
    <section class="boas-vindas">
        <div>
            <span class="etiqueta">GESTÃO ACADÊMICA</span>
            <h1>Divulgue conhecimento.<br><span>Conecte pessoas.</span></h1>
            <p>Cada publicação tem um autor, um tipo e um evento de divulgação. O autor tem uma classificação e o evento tem um convidado.</p>
        </div>
        <div class="resumo">
            <small>PUBLICAÇÕES NO PORTAL</small>
            <strong><?= (int) $totalContado ?></strong>
            <span><?= escapar($textoStatus) ?></span>
            <span>Média de <?= number_format($mediaTitulo, 1, ',', '.') ?> caracteres no título</span>
            <span>Saldo (publicações − eventos): <?= (int) $saldo ?></span>
            <?php if ($legendaTipos !== ''): ?><span><?= escapar($legendaTipos) ?></span><?php endif; ?>
        </div>
    </section>

    <?php if ($mensagem): ?><div class="alerta sucesso"><?= escapar($mensagem) ?></div><?php endif; ?>
    <?php if ($erro): ?><div class="alerta erro"><?= escapar($erro) ?></div><?php endif; ?>

    <section class="secao">
        <div class="cabecalho-secao">
            <div>
                <span class="etiqueta">BIBLIOTECA DIGITAL</span>
                <h2><?= escapar($tituloFiltro) ?></h2>
            </div>
            <form method="get" class="filtro">
                <select name="tipo" aria-label="Filtrar por tipo">
                    <option value="Todos">Todos os tipos</option>
                    <?php foreach ($tipos as $tipo): ?>
                        <option value="<?= escapar($tipo['nome']) ?>" <?= $filtro === $tipo['nome'] ? 'selected' : '' ?>>
                            <?= escapar($tipo['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="botao" type="submit">Filtrar</button>
            </form>
        </div>

        <div class="grade">
        <?php if (!$semPublicacoes): ?>
            <?php foreach ($publicacoes as $pub): ?>
                <?php
                    $autorExibicao = new Autor($pub['nome_autor'], $pub['email_autor'], $pub['nome_classificacao']);
                    $publicacaoExibicao = new Publicacao($pub['titulo'], $pub['nome_tipo']);
                    $descricaoCard = ($pub['descricao'] !== null && $pub['descricao'] !== '') ? $pub['descricao'] : 'Sem descrição.';
                ?>
                <article class="cartao">
                    <div class="cartao-topo">
                        <span class="tipo"><?= escapar($pub['nome_tipo']) ?></span>
                        <span class="id">#<?= (int) $pub['id'] ?></span>
                    </div>
                    <h3><?= escapar($pub['titulo']) ?></h3>
                    <p class="resumo-pub"><?= escapar($publicacaoExibicao->resumo()) ?></p>
                    <p class="texto"><?= escapar($descricaoCard) ?></p>
                    <div class="autor">
                        <span class="avatar"><?= escapar(strtoupper(substr($autorExibicao->getNome(), 0, 1))) ?></span>
                        <div>
                            <strong><?= escapar($autorExibicao->apresentar()) ?></strong>
                            <small>Classificação: <?= escapar($autorExibicao->getClassificacao()) ?></small>
                        </div>
                    </div>
                    <p class="detalhe">
                        <?= escapar($pub['nome_evento']) ?> · <?= escapar($pub['local_evento']) ?><br>
                        <?= escapar(formatarData($pub['data_evento'], true)) ?> · Convidado: <?= escapar($pub['nome_convidado']) ?>
                    </p>
                    <div class="rodape-cartao">
                        <small>Publicado em <?= escapar(formatarData($pub['data_publicacao'])) ?></small>
                        <div class="acoes">
                            <button class="link editar" type="button"
                                data-id="<?= (int) $pub['id'] ?>"
                                data-titulo="<?= escapar($pub['titulo']) ?>"
                                data-descricao="<?= escapar($pub['descricao']) ?>"
                                data-tipo="<?= (int) $pub['tipo_publicacao_id'] ?>"
                                data-data="<?= escapar($pub['data_publicacao']) ?>"
                                data-autor="<?= (int) $pub['autor_id'] ?>"
                                data-divulgacao="<?= (int) $pub['divulgacao_id'] ?>">Editar</button>
                            <form method="post" onsubmit="return confirm('Deseja excluir esta publicação?')">
                                <input type="hidden" name="acao" value="excluir">
                                <input type="hidden" name="id" value="<?= (int) $pub['id'] ?>">
                                <button class="link perigo" type="submit">Excluir</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="vazio">Nenhuma publicação encontrada. Cadastre a primeira.</div>
        <?php endif; ?>
        </div>
    </section>

    <section class="secao formulario-secao" id="cadastro">
        <div class="cabecalho-secao">
            <div>
                <span class="etiqueta">GERENCIAMENTO</span>
                <h2 id="titulo-form">Cadastrar publicação</h2>
            </div>
        </div>
        <form method="post" class="formulario" id="form-publicacao">
            <input type="hidden" name="acao" id="acao" value="salvar">
            <input type="hidden" name="id" id="id">
            <label>Título
                <input type="text" name="titulo" id="titulo" maxlength="180" required placeholder="Ex.: Inovação e tecnologia">
            </label>
            <label>Autor
                <select name="autor_id" id="autor_id" required>
                    <option value="">Selecione um autor</option>
                    <?php foreach ($autores as $autor): ?>
                        <option value="<?= (int) $autor['id'] ?>">
                            <?= escapar($autor['nome']) ?> — <?= escapar($autor['nome_classificacao']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Tipo de publicação
                <select name="tipo_publicacao_id" id="tipo_publicacao_id" required>
                    <option value="">Selecione o tipo</option>
                    <?php foreach ($tipos as $tipo): ?>
                        <option value="<?= (int) $tipo['id'] ?>"><?= escapar($tipo['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Evento de divulgação
                <select name="divulgacao_id" id="divulgacao_id" required>
                    <option value="">Selecione o evento</option>
                    <?php foreach ($divulgacoes as $evento): ?>
                        <option value="<?= (int) $evento['id'] ?>">
                            <?= escapar($evento['nome_evento']) ?> — <?= escapar($evento['nome_convidado']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Data de publicação
                <input type="date" name="data_publicacao" id="data_publicacao" required value="<?= date('Y-m-d') ?>">
            </label>
            <label class="campo-largo">Descrição
                <textarea name="descricao" id="descricao" rows="4" placeholder="Descreva brevemente a publicação..."></textarea>
            </label>
            <div class="campo-largo botoes-form">
                <button class="botao" type="submit">Salvar publicação</button>
                <button class="botao secundario" type="reset" id="cancelar">Limpar</button>
            </div>
        </form>
    </section>

    <section class="secao grade-apoio">
        <div class="painel">
            <span class="etiqueta">DIVULGAÇÃO</span>
            <h2>Eventos</h2>
            <p class="nota">Cada evento fica ligado a um convidado e pode ser escolhido na publicação.</p>
            <?php if (count($divulgacoes) > 0): ?>
                <ul class="lista">
                    <?php foreach ($divulgacoes as $evento): ?>
                        <li>
                            <strong><?= escapar($evento['nome_evento']) ?></strong>
                            <small><?= escapar($evento['local_evento']) ?> · <?= escapar(formatarData($evento['data_evento'], true)) ?> · <?= escapar($evento['nome_convidado']) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="nota">Nenhum evento cadastrado.</p>
            <?php endif; ?>
            <form method="post" class="formulario formulario-apoio">
                <input type="hidden" name="acao" value="salvarDivulgacao">
                <label>Nome do evento
                    <input type="text" name="nome_evento" maxlength="160" required>
                </label>
                <label>Local
                    <input type="text" name="local_evento" maxlength="160" required>
                </label>
                <label>Data e hora
                    <input type="datetime-local" name="data_evento" required>
                </label>
                <label>Convidado já cadastrado
                    <select name="convidado_id">
                        <option value="">Novo convidado</option>
                        <?php foreach ($convidados as $convidado): ?>
                            <option value="<?= (int) $convidado['id'] ?>"><?= escapar($convidado['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Nome do novo convidado
                    <input type="text" name="nome_convidado" maxlength="120">
                </label>
                <label>E-mail do novo convidado
                    <input type="email" name="email_convidado" maxlength="150">
                </label>
                <label class="campo-largo">Descrição
                    <textarea name="descricao_evento" rows="3"></textarea>
                </label>
                <div class="campo-largo">
                    <button class="botao" type="submit">Salvar evento</button>
                </div>
            </form>
        </div>

        <div class="painel">
            <span class="etiqueta">AUTORES</span>
            <h2>Autores e classificação</h2>
            <p class="nota">Classificações: <?= escapar($textoClassificacoes) ?>.</p>
            <?php if (count($autores) > 0): ?>
                <ul class="lista">
                    <?php foreach ($autores as $autor): ?>
                        <?php $autorLista = new Autor($autor['nome'], $autor['email'], $autor['nome_classificacao']); ?>
                        <li>
                            <strong><?= escapar($autorLista->getNome()) ?></strong>
                            <small><?= escapar($autorLista->apresentar()) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="nota">Nenhum autor cadastrado.</p>
            <?php endif; ?>
            <form method="post" class="formulario formulario-apoio">
                <input type="hidden" name="acao" value="salvarAutor">
                <label>Nome
                    <input type="text" name="nome_autor" maxlength="120" required>
                </label>
                <label>E-mail
                    <input type="email" name="email_autor" maxlength="150" required>
                </label>
                <label class="campo-largo">Classificação
                    <select name="classificacao_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($classificacoes as $classificacao): ?>
                            <option value="<?= (int) $classificacao['id'] ?>"><?= escapar($classificacao['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <div class="campo-largo">
                    <button class="botao" type="submit">Salvar autor</button>
                </div>
            </form>
        </div>
    </section>
</main>
<footer>
    <div class="container">DivulgaFatec · Projeto acadêmico de Linguagem de Programação IV</div>
</footer>
<script src="assets/script.js"></script>
</body>
</html>
