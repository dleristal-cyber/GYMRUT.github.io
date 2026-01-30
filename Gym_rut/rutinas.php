<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gym Rut - Rutinas</title>
  <link rel="stylesheet" href="css/rutinas.css">
</head>
<body>

  <h1>Rutinas de Entrenamiento</h1>
  <p>En esta sección podrás consultar y seguir tus rutinas personalizadas según tus objetivos.</p>

  <section>
    <h2>Rutina de Fuerza</h2>
    <ul>
      <li>Pecho: 4 series de 12 repeticiones</li>
      <li>Espalda: 4 series de 12 repeticiones</li>
      <li>Bíceps y tríceps: 3 series de 12 repeticiones</li>
      <li>Hombros: 4 series de 10 repeticiones</li>
    </ul>

    <h2>Rutina de Cardio</h2>
    <ul>
      <li>Cinta de correr: 20 minutos</li>
      <li>Bicicleta estática: 15 minutos</li>
      <li>Saltos de cuerda: 5 minutos</li>
    </ul>

    <h2>Rutina de Cuerpo Completo</h2>
    <ul>
      <li>Sentadillas: 3 series de 15 repeticiones</li>
      <li>Flexiones: 3 series de 12 repeticiones</li>
      <li>Plancha: 3 series de 30 segundos</li>
    </ul>
  </section>

  <div class="center-button">
    <button onclick="regresarInicio()">Regresar al inicio</button>
  </div>

  <footer>
    &copy; 2025 Gym Rut. Todos los derechos reservados.
  </footer>

  <script>
    function regresarInicio() {
      window.location.href = "paginadeinicio.php";
    }
  </script>
</body>
</html>