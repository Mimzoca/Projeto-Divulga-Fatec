// Preenche o formulário quando o usuário escolhe Editar.
document.querySelectorAll('.editar').forEach((botao) => {
    botao.addEventListener('click', () => {
        document.getElementById('titulo-form').textContent = 'Editar publicação';
        document.getElementById('acao').value = 'editar';
        document.getElementById('id').value = botao.dataset.id;
        document.getElementById('titulo').value = botao.dataset.titulo;
        document.getElementById('descricao').value = botao.dataset.descricao;
        document.getElementById('tipo_publicacao_id').value = botao.dataset.tipo;
        document.getElementById('data_publicacao').value = botao.dataset.data;
        document.getElementById('autor_id').value = botao.dataset.autor;
        document.getElementById('divulgacao_id').value = botao.dataset.divulgacao;
        document.getElementById('cadastro').scrollIntoView({ behavior: 'smooth' });
    });
});

// Restaura o título do formulário. O reset devolve os campos ao valor inicial.
document.getElementById('cancelar').addEventListener('click', () => {
    document.getElementById('titulo-form').textContent = 'Cadastrar publicação';
    document.getElementById('acao').value = 'salvar';
    document.getElementById('id').value = '';
});

// Confirma o título antes de enviar o formulário da publicação.
document.getElementById('form-publicacao').addEventListener('submit', (evento) => {
    const titulo = document.getElementById('titulo').value.trim();
    if (titulo.length < 3) {
        evento.preventDefault();
        alert('O título deve possuir pelo menos 3 caracteres.');
    }
});
