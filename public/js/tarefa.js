function salvar(evento, form) {
    evento.preventDefault();

    const validacaoOk = form.checkValidity();
    if (!validacaoOk) {
        form.classList.add('was-validated');
        return;
    }

    form.classList.add('was-validated');

    const dados = new FormData(form);

    const url = form.action;
    const opcoes = {
        method: form.method,
        body: dados
    }

    realizarRequisicaoFetch(url, opcoes).then(resposta => {
        const titulo = resposta.sucesso ? 'Sucesso' : 'Erro';
        const tipo   = resposta.sucesso ? 'success' : 'error';

        exibirAlertaSimples(titulo, resposta.mensagem, tipo);

        if (resposta.sucesso) {
            fecharModal('tarefaModal');
            limparFormulario('tarefaForm');
        }
    });
    
}