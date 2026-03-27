async function enviarFormularioAjax(form, endpoint, callback) {
    const formData = new FormData(form);
    const resposta = await fetch(endpoint, {
        method: 'POST',
        body: formData,
    });

    const dados = await resposta.json();
    callback(dados);
}

async function carregarConteudo(url, destinoId) {
    const resposta = await fetch(url);
    const html = await resposta.text();
    const destino = document.getElementById(destinoId);

    if (destino) {
        destino.innerHTML = html;
    }
}
