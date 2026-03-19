
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservalo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
  <body  style="background-color:#98d6e8;">
<header class="p-3 mb-3 border-bottom">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
        

        <ul  class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
          <li><a href="<?=base_url('inicio')?>" class="nav-link px-2 link-body-emphasis">Inicio</a></li>
          <li><a href="<?=base_url('servicios')?>" class="nav-link px-2 link-body-emphasis">Servicios</a></li>
          <?php if(session()->get('logged_in')) : ?>
            <?php if(session()->get('admin')==1) : ?>
              <li><a href="<?=base_url('clientes')?>" class="nav-link px-2 link-body-emphasis">Clientes</a></li>
              <li><a href="<?=base_url('administradores')?>" class="nav-link px-2 link-body-emphasis">Administradores</a></li>
              <li><a href="<?=base_url('estadisticas')?>" class="nav-link px-2 link-body-emphasis">Estadisticas</a></li>
            <?php else: ?>  
              <li><a href="<?=base_url('reservas')?>" class="nav-link px-2 link-body-emphasis">Mis reservas</a></li>
            <?php endif; ?>    
            <li><a href="<?=base_url('perfil')?>" class="nav-link px-2 link-body-emphasis">MiPerfil</a></li>
            <li><a href="<?=base_url('logout')?>" class="nav-link px-2 link-body-emphasis">Cerrar Sesion</a></li>
          <?php else: ?>
            <li><a href="<?=base_url('register')?>" class="nav-link px-2 link-body-emphasis">Registrarse</a></li>
            <li><a href="<?=base_url('login')?>" class="nav-link px-2 link-body-emphasis">Iniciar Sesion</a></li>
          <?php endif; ?>
        </ul>
        
        </div>
      </div>
    </div>
    
  </header>
