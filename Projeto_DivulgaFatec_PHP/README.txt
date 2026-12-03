PROJETO: DIVULGAFATEC — PORTAL DE DIVULGAÇÃO DE PUBLICAÇÕES

Tema da prova: divulgar publicações (livro, artigo, revista, TCC).
Cada publicação tem um autor, um tipo e um evento.
O autor tem uma classificação. O evento tem um convidado.

Escreva na ordem abaixo. Cada aula termina com a página abrindo sem erro.
Nomes de variáveis e funções em camelCase. Comente o que cada bloco faz.

REQUISITOS
- PHP 8.0 ou superior
- MySQL/MariaDB
- Apache (XAMPP, WAMP ou similar)

COMO ABRIR
1. Copie a pasta Projeto_DivulgaFatec_PHP para htdocs.
2. No phpMyAdmin, importe database.sql.
3. Confira usuário e senha em config.php (no XAMPP padrão: root e senha vazia).
4. Inicie Apache e MySQL.
5. Acesse http://localhost/Projeto_DivulgaFatec_PHP/


AULA 1 — BANCO, CONEXÃO, CLASSES E FUNÇÕES

1. database.sql
   Crie as tabelas nesta ordem, porque a de baixo usa o id da de cima:
   1. classificacoes (id, nome)
   2. tipos_publicacao (id, nome)
   3. convidados (id, nome, email)
   4. divulgacoes (id, nome_evento, local_evento, data_evento, descricao, convidado_id)
   5. autores (id, nome, email, classificacao_id)
   6. publicacoes (id, titulo, descricao, data_publicacao, autor_id, tipo_publicacao_id, divulgacao_id)
   Depois grave os INSERT de exemplo: classificações Autor, Coautor e Revisor;
   tipos Livro, Artigo, Revista e TCC; dois convidados; dois eventos;
   dois autores; duas publicações.
   Importe no phpMyAdmin e confira se as 6 tabelas aparecem.

2. config.php
   Constantes DB_HOST, DB_NAME, DB_USER e DB_PASS.
   Função conectarBanco() com PDO, charset utf8mb4 e comando preparado
   (ERRMODE_EXCEPTION e FETCH_ASSOC).
   A string de conexão usa concatenação com ponto.

3. classes.php
   Escreva nesta ordem:
   1. Classe Pessoa: atributos nome e email, construtor, getNome() e apresentar().
   2. Classe Autor extends Pessoa: atributo classificacao, construtor chama
      parent::__construct, getClassificacao() e apresentar() usando o da mãe.
   3. Classe Publicacao: atributos titulo e tipo, construtor e resumo().
   apresentar() e resumo() montam o texto com o ponto.

4. funcoes.php
   Escreva nesta ordem:
   1. formatarData($data, $comHora) — data brasileira, com ou sem hora.
   2. adicionarContador(&$contador) — parâmetro por referência e ++.
   3. limparEspacos($texto) — do...while tira espaços repetidos.
   4. escapar($valor) — htmlspecialchars antes de mostrar no HTML.

No fim da aula 1 o banco importa e os três arquivos PHP não têm erro de sintaxe.


AULA 2 — LEITURA E TELA

5. index.php, só a parte de ler e mostrar
   No topo, nesta ordem: declare, require config.php, classes.php e funcoes.php,
   $pdo = conectarBanco(), $mensagem e $erro vazios.
   SELECT, nesta ordem:
   1. tipos_publicacao
   2. classificacoes
   3. convidados com while ($linha = $consulta->fetch())
   4. autores com JOIN em classificacoes
   5. divulgacoes com JOIN em convidados
   6. publicacoes com JOIN em autores, classificacoes, tipos, divulgacoes e convidados
   HTML, nesta ordem:
   1. Cabeçalho DivulgaFatec
   2. Resumo com a quantidade de publicações
   3. Cards: título, tipo, autor (new Autor e apresentar()), evento e convidado
   4. Formulário vazio de publicação, com os selects de autor, tipo e evento
   5. Lista de eventos e formulário de evento
   6. Lista de autores e formulário de autor
   Os campos na tela passam por escapar(). A data do card usa formatarData().

6. assets/style.css
   Escreva nesta ordem: variáveis de cor, página, topo, botão, boas-vindas,
   cards, formulário, listas de apoio e o @media do celular.

No fim da aula 2 a lista abre e mostra as duas publicações de exemplo,
com autor, classificação, tipo, evento e convidado.


AULA 3 — GRAVAR, FILTRAR E JAVASCRIPT

7. index.php, bloco do POST, antes dos SELECT
   if do POST e switch ($acao), nesta ordem:
   1. excluir — DELETE da publicação, com if/else se o id for inválido
   2. salvar e editar — limparEspacos no título, valida com && e ||,
      INSERT se for nova e UPDATE se a ação for editar
   3. salvarDivulgacao — INSERT do convidado novo, se precisar, e INSERT do evento
   4. salvarAutor — INSERT do autor com a classificação
   Mensagens de sucesso usam concatenação com ponto.
   Envolva o switch em try/catch para erro de e-mail repetido.

8. index.php, filtro e números do resumo, depois dos SELECT
   1. Array $nomesTipo com foreach
   2. switch ($filtro) para o título da seção (Livros, Artigos, Revistas, TCCs)
   3. for contando publicações por tipo, com += e adicionarContador()
   4. array_filter quando o tipo não for Todos
   5. Média com divisão ($somaCaracteres / $totalContado) e saldo com subtração
   6. Ternário em $textoStatus e no título padrão do filtro
   O formulário de filtro é method="get", com o select de tipos.

9. assets/script.js
   1. Clique em Editar preenche o formulário e muda a ação para editar
   2. Limpar volta o título do formulário para cadastrar
   3. No submit, se o título tiver menos de 3 caracteres, cancela o envio
   Inclua o script no final do index.php.
   O botão Excluir pede confirmação no onsubmit do formulário.

No fim da aula 3 teste nesta ordem:
1. Filtrar por Livro e voltar para Todos.
2. Cadastrar um autor Coautor.
3. Cadastrar um evento escolhendo um convidado que já existe.
4. Cadastrar uma publicação ligada a esse autor, a um tipo e a esse evento.
5. Editar o título dessa publicação.
6. Excluir essa publicação.


O QUE A PROVA PEDE, NA HORA EM QUE VOCÊ ESCREVE
1. Comentários — em cada arquivo, no bloco que acabou de escrever.
2. camelCase — desde a primeira variável.
3. Operadores — aula 1 (ponto e ++), aula 3 (soma, subtração, divisão, =, +=, comparação, && e ||).
4. Arrays — aula 2, nas listas do banco; aula 3, em $totaisPorTipo e $nomesTipo.
5. Laços — while na aula 2; foreach na tela; for e do...while fechados na aula 3 e na função limparEspacos.
6. if/else na validação; switch da ação e do filtro; ternário no status.
7. Classes, herança e objetos — aula 1 cria, aula 2 mostra na tela com new Autor e new Publicacao.
8. Funções com parâmetro — aula 1; a tela chama formatarData, escapar, limparEspacos e adicionarContador.
9. PDO — aula 1 conecta; aula 2 faz SELECT; aula 3 faz INSERT, UPDATE e DELETE.
