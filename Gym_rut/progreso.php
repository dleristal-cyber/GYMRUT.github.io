<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gym Rut - Progreso Físico</title>
  <link rel="stylesheet" href="css/progreso.css">
</head>
<body>

  <h1>Progreso Físico</h1>
  <p>Aquí puedes registrar y consultar tu progreso físico a lo largo del tiempo.</p>

  <section>
    <h2>Registro de Progreso</h2>
    <form onsubmit="return guardarRegistro()">
      <label for="peso">Peso actual (kg):</label>
      <input type="number" id="peso" required />

      <label for="medidas">Medidas corporales (cm):</label>
      <input type="text" id="medidas" placeholder="Ej. cintura 80, pecho 95" />

      <label for="fecha">Fecha de registro:</label>
      <input type="date" id="fecha" required />

      <button type="submit">Guardar Registro</button>
    </form>
  </section>

  <section>
    <h2>Historial de Progreso</h2>
    <table id="tablaProgreso">
      <tr>
        <th>Fecha</th>
        <th>Peso (kg)</th>
        <th>Medidas</th>
      </tr>
    </table>
  </section>

  <div class="center-button">
    <button onclick="regresarInicio()">Regresar al inicio</button>
  </div>

  <footer>
    &copy; 2025 Gym Rut. Todos los derechos reservados.
  </footer>

  <script>
    function guardarRegistro() {
      const fecha = document.getElementById('fecha').value;
      const peso = document.getElementById('peso').value;
      const medidas = document.getElementById('medidas').value;

      if (!fecha || !peso) return false;

      let registros = JSON.parse(localStorage.getItem('registros')) || [];
      registros.unshift({ fecha, peso, medidas });
      localStorage.setItem('registros', JSON.stringify(registros));

      agregarFilaTabla(fecha, peso, medidas);

      document.getElementById('peso').value = '';
      document.getElementById('medidas').value = '';
      document.getElementById('fecha').value = '';
      return false;
    }

    function agregarFilaTabla(fecha, peso, medidas) {
      const tabla = document.getElementById('tablaProgreso');
      const fila = tabla.insertRow(1);
      fila.insertCell(0).textContent = fecha;
      fila.insertCell(1).textContent = peso;
      fila.insertCell(2).textContent = medidas;
    }

    function cargarRegistros() {
      const registros = JSON.parse(localStorage.getItem('registros')) || [];
      registros.forEach(r => agregarFilaTabla(r.fecha, r.peso, r.medidas));
    }

    function regresarInicio() {
      window.location.href = "paginadeinicio.php";
    }

    window.onload = cargarRegistros;
  </script>
</body>
</html>