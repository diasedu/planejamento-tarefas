<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Inicio::index');
$routes->get('/inicio', 'Inicio::index');
$routes->get('/tarefas', 'Tarefa::index');
$routes->post('/tarefas/salvar', 'Tarefa::salvar');