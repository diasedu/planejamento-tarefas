function exibirDuplaConfirmacao() {
    swalComBootstrapButtons('btn btn-primary', 'btn btn-secondary').fire({
        title: "Você tem certeza?",
        text: "Você não poderá reverter isso!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sim, deletar!",
        cancelButtonText: "Não, cancelar!",
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            swalComBootstrapButtons('btn btn-primary', 'btn btn-secondary').fire({
                title: "Deleted!",
                text: "Your file has been deleted.",
                icon: "success"
            });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            swalComBootstrapButtons('btn btn-primary', 'btn btn-secondary').fire({
                title: "Cancelado",
                text: "A operação foi cancelada :)",
                icon: "error"
            });
        }
    });
}

function swalComBootstrapButtons(classeBtnConfirmacao, classeBtnCancelamento) {
    return Swal.mixin({
        customClass: {
            confirmButton: classeBtnConfirmacao,
            cancelButton: classeBtnCancelamento
        },
        buttonsStyling: false
    });
}

function exibirAlertaSimples(titulo, texto, tipo) {
    Swal.fire({
        title: titulo,
        text: texto,
        icon: tipo
    });
}

function alternaCarregamento(mostrar = true) {
    if (mostrar) {
        Swal.fire({
            title: 'Processando...',
            text: 'Aguarde enquanto processamos.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            allowEnterKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    } else {
        Swal.close();
    }
}

function realizarRequisicaoFetch(url, options) {
    alternaCarregamento(true);

    return fetch(url, options)
        .then(response => {
            alternaCarregamento(false);
            return response.json();
        })
        .catch(error => {
            alternaCarregamento(false);
            throw error;
        });;
}

function fecharModal(modalId) {
    const modalElement = document.getElementById(modalId);
    const modalInstance = bootstrap.Modal.getInstance(modalElement);

    if (modalInstance) {
        modalInstance.hide();
    }
}

function limparFormulario(formId) {
    const form = document.getElementById(formId);
    
    if (form) {
        form.reset();
        form.classList.remove('was-validated');
        form.classList.add('needs-validation');
    }
}