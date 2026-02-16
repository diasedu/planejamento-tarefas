<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url('build/assets/app-CwkA56Vn.css') ?>">

    <style>
        body {
            background-color: #f4f5f7;
        }

        .kanban-wrapper {
            min-height: 80vh;
        }

        .kanban-column {
            min-width: 300px;
            max-width: 300px;
            background: #ebecf0;
            padding: 15px;
            border-radius: 12px;
        }

        .kanban-column .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <?= view('layout/menu') ?>

    <div class="container">
        <div class="container-fluid vh-100 d-flex justify-content-center align-items-center">
            <div class="kanban-wrapper d-flex gap-3 overflow-auto">
                <!-- COLUNA -->
                <div class="kanban-column">
                    <div class="mb-3">
                        <h5 class="mb-3 d-inline text-secondary">A Fazer</h5>
                        <button 
                            class="btn btn-primary btn-sm d-inline float-end"
                            data-bs-toggle="modal" 
                            data-bs-target="#tarefaModal"
                        >
                            Novo
                        </button>
                    </div>
                        
                    <div class="card mb-3">
                        <div class="card-body">
                        Criar tela de login
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">
                        Ajustar layout
                        </div>
                    </div>
                </div>

                <!-- COLUNA -->
                <div class="kanban-column">
                <h5 class="mb-3 text-secondary">Fazendo</h5>

                <div class="card mb-3">
                    <div class="card-body">
                    Implementando CRUD
                    </div>
                </div>
                </div>

                <!-- COLUNA -->
                <div class="kanban-column">
                <h5 class="mb-3 text-secondary">Concluído</h5>

                <div class="card mb-3">
                    <div class="card-body">
                    Setup Bootstrap + Vite
                    </div>
                </div>
                </div>

            </div>
        </div>


    </div>

    <!-- Modal -->
    <div class="modal fade" id="tarefaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="tarefaModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="background-color: #ebecf0;">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 text-secondary" id="tarefaModalLabel">Tarefa</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form 
                        id="formTarefa"
                        method="POST" 
                        action="<?= base_url('/tarefas/salvar') ?>" 
                        onsubmit="salvar(event, this)"
                        class="needs-validation"
                        novalidate
                    >
                        <div class="form-floating mb-3">
                            <input 
                                type="text" 
                                class="form-control" 
                                id="titulo" 
                                name="titulo" 
                                placeholder="Título da tarefa"
                                required
                                minlength="5"
                                maxlength="150"
                            >
                            <label for="titulo">Título da tarefa</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea 
                                class="form-control" 
                                placeholder="Descrição da tarefa"
                                id="descricao" 
                                name="descricao"
                                style="height: 100px"
                                required
                                minlength="10"
                                maxlength="255"
                            ></textarea>
                            <label for="descricao">Descrição da tarefa</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Salvar
                        </button>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script type="module" src="<?= base_url('build/assets/app-ojPGNZ4w.js') ?>"></script>
    <script src="<?= base_url('js/app.js?v=' . time()) ?>"></script>
    <script src="<?= base_url('js/tarefa.js?v=' . time()) ?>"></script>
</body>
</html>