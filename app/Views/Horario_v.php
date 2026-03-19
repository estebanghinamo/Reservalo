<?= $this->extend('adminlte/template'); ?>
<?= $this->section('content'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/css/bootstrap.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/2.3.2/css/bootstrap-responsive.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.js"></script>
<link href="<?=base_url()?>/css/horario.css" rel="stylesheet">
    <!-- Main content -->
    <section class="content">
      <div class="col-md-10 mx-auto">
        <div class="card  bg-danger">
          <div class="card-header">
            <h3 class="card-title">Seleccione un Horario</h3>
          </div>
          <div class="card-body">
            <form id="reservationForm" method="POST" action="<?=base_url('/reservar')?>" autocomplete="off">
              <div class="card-body p-3 p-sm-5">
                <?php
                  // Configuración de horarios
                  $hora_inicio = "08:00"; // Hora de inicio del servicio
                  $hora_fin = "18:00"; // Hora de fin del servicio
                  $duracion_turno = $servicio['duracion_servicio']; // Duración de cada turno en formato HH:MM:SS
                  list($hours, $minutes, $seconds) = explode(':', $duracion_turno);
                  $duracion_turno_minutos = $hours * 60 + $minutes + $seconds / 60;
                  // Convertir las horas de inicio y fin a objetos DateTime
                  $horaActual = new DateTime($hora_inicio);
                  $horaFinal = new DateTime($hora_fin);
                  // Mostrar horarios solo si hay una fecha seleccionada
                  if (!empty($fechaSeleccionada)) {
                    while ($horaActual < $horaFinal) {
                      echo '<div class="row text-center mx-0">';
                      for ($i = 0; $i < 6; $i++) { // Asumiendo que quieres 3 columnas por fila
                        if ($horaActual >= $horaFinal) break;
                          $horaStr = $horaActual->format('g:iA');
                          $horaData = $horaActual->format('H:i:s');
                          // Verificar si el horario está reservado
                          $isReserved = false;
                          foreach ($reservas as $reservaItem) { // Usar una variable temporal distinta
                            if ($horaData == $reservaItem['hora_inicio'] && $fechaSeleccionada == $reservaItem['fecha']) {
                              $isReserved = true;
                              break;
                            }
                          }
                          echo "<div class='col-md-2 col-4 my-1 px-1'>
                          <div class='cell " ;
                          if ($isReserved)
                            echo "reserved";
                            echo " py-1' data-time='$horaData'>$horaStr</div>
                            </div>";
                            // Añadir la duración del turno
                            $horaActual->modify("+{$duracion_turno_minutos} minutes");
                      }
                      echo '</div>';
                    }
                  }
                ?>
              </div>        
              <input type="hidden" name="id_servicio" id="id_servicio" value="<?=$servicio['id_servicio'];?>">
              <input type="hidden" name="selected_time" id="selected_time" value="">
              <input type="hidden" name="date" id="date" value="<?=$fechaSeleccionada;?>">
              <button type="submit" class="btn btn-light" id="reserveButton" disabled>Reservar</button>
            </form>       
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </section>
    <!-- /.content -->
<script>
  $(document).ready(function() {
    // Manejador de evento para seleccionar una hora
    $(document).on('click', '.cell', function() {
      if (!$(this).hasClass('disabled') && !$(this).hasClass('reserved')) {
        // Remover la selección anterior
        $('.cell').removeClass('select');
        // Añadir la clase select a la celda actual
        $(this).addClass('select');
        // Obtener el tiempo seleccionado
        var selectedTime = $(this).attr('data-time');
        // Asignar el tiempo seleccionado al campo oculto del formulario
        $('#selected_time').val(selectedTime);

        // Habilitar el botón de envío si hay una hora seleccionada y una fecha establecida
        if ($('#selected_time').val() !== '' && $('#date').val() !== '') {
          $('#reserveButton').prop('disabled', false);
        }
      }
    });
  });
</script>
<?php ?>
<?= $this->endSection(); ?>