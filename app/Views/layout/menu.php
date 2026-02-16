<?php 
    $path = str_replace('index.php', '', service('uri')->getPath());
?>

<nav class="navbar navbar-expand-lg bg-dark navbar-dark mb-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar w/ text</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= $path === '/inicio' ? 'active' : '' ?>" <?= $path === '/inicio' ? 'aria-current="page"' : '' ?> href="<?= base_url('/inicio') ?>">Início</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $path === '/tarefas' ? 'active' : '' ?>" <?= $path === '/tarefas' ? 'aria-current="page"' : '' ?> href="<?= base_url('/tarefas') ?>">Tarefas</a>
        </li>
      </ul>
      <span class="navbar-text">
        Navbar text with an inline element
      </span>
    </div>
  </div>
</nav>