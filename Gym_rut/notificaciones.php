<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Notificaciones - Gym Rut</title>
  <link rel="stylesheet" href="css/notificaciones.css">
</head>
<body>

  <h1>Notificaciones</h1>
  <p>Revisa y gestiona tus recordatorios y alertas</p>

  <section class="card">
    <h2>Recientes</h2>
    <ul id="listaNotificaciones">
      <li><strong>Hoy:</strong> Pecho y tríceps a las 4:00 PM.</li>
      <li>No olvides hidratarte después de entrenar.</li>
      <li>¡3 días seguidos entrenando!</li>
    </ul>
  </section>

  <section class="card">
    <h2>Configuración</h2>
    <div class="checkbox-group">
      <label><input type="checkbox" id="recordatorios"> Recordatorios</label>
      <label><input type="checkbox" id="progreso"> Progreso físico</label>
      <label><input type="checkbox" id="promociones"> Promociones</label>
      <label><input type="checkbox" id="nutricion"> Consejos de nutrición</label>
    </div>
    <div class="center-button">
      <button onclick="guardarConfiguracion()">Guardar</button>
    </div>
  </section>

  <section class="card">
    <h2>Nuevo Recordatorio</h2>
    <form onsubmit="return programarNotificacion()">
      <input type="text" id="mensaje" placeholder="Escribe tu mensaje..." required>
      <input type="time" id="hora" required>
      <div class="center-button">
        <button type="submit">Programar</button>
      </div>
    </form>
  </section>

  <div class="center-button">
    <button onclick="regresarInicio()">Regresar al Inicio</button>
  </div>

  <footer>
    © 2025 Gym Rut - Notificaciones
  </footer>

  <script>
    function guardarConfiguracion() {
      const config = {
        recordatorios: document.getElementById("recordatorios").checked,
        progreso: document.getElementById("progreso").checked,
        promociones: document.getElementById("promociones").checked,
        nutricion: document.getElementById("nutricion").checked,
      };
      localStorage.setItem("configNotificaciones", JSON.stringify(config));
      alert("Configuración guardada correctamente.");
    }

    function cargarConfiguracion() {
      const configGuardada = localStorage.getItem("configNotificaciones");
      if (configGuardada) {
        const config = JSON.parse(configGuardada);
        document.getElementById("recordatorios").checked = config.recordatorios;
        document.getElementById("progreso").checked = config.progreso;
        document.getElementById("promociones").checked = config.promociones;
        document.getElementById("nutricion").checked = config.nutricion;
      } else {
        
        document.getElementById("recordatorios").checked = true;
        document.getElementById("progreso").checked = true;
        document.getElementById("promociones").checked = false;
        document.getElementById("nutricion").checked = true;
      }
    }

    function programarNotificacion() {
      const msg = document.getElementById("mensaje").value.trim();
      const hora = document.getElementById("hora").value;
      if (!msg || !hora) return false;

      const nueva = `${msg} a las ${hora}`;
      agregarNotificacion(nueva);
      guardarNotificacion(nueva);

      alert(`Recordatorio programado: "${msg}" a las ${hora}`);
      document.getElementById("mensaje").value = "";
      document.getElementById("hora").value = "";
      return false;
    }

    function agregarNotificacion(texto) {
      const li = document.createElement("li");
      li.textContent = texto;
      document.getElementById("listaNotificaciones").prepend(li);
    }

    function guardarNotificacion(texto) {
      let notificaciones = JSON.parse(localStorage.getItem("notificaciones")) || [];
      notificaciones.unshift(texto);
      localStorage.setItem("notificaciones", JSON.stringify(notificaciones));
    }

    function cargarNotificaciones() {
      const guardadas = JSON.parse(localStorage.getItem("notificaciones")) || [];
      guardadas.forEach(n => agregarNotificacion(n));
    }

    function regresarInicio() {
      window.location.href = "paginadeinicio.php";
    }

    window.onload = function() {
      cargarConfiguracion();
      cargarNotificaciones();
    };
  </script>
</body>
</html>
