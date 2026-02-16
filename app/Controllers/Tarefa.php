<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Tarefa extends BaseController
{
    public function index(): string
    {
        return view('tarefa/principal');
    }

    public function salvar(): ResponseInterface
    {
        $dados = $this->request->getPost();

        return response()->setJSON([
            'sucesso'  => true,
            'mensagem' => 'Tarefa salva com sucesso!',
        ]);
    }
}
