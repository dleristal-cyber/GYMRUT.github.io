<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil del Usuario</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>Perfil del Usuario</h1>
  <img id="fotoPerfil" src="imagenes/img2.webp" alt="Foto de perfil del usuario" class="responsive">
  <input type="file" accept="image/*" onchange="cambiarFoto(event)" />

  <section>
    <h2>Información Personal</h2>
    <form>
      <label for="nombre">Nombre completo:</label>
      <input type="text" id="nombre" name="nombre" value="Usuario Gym Rut" />
      <label for="edad">Edad:</label>
      <input type="number" id="edad" name="edad" value="25" />
      <label for="peso">Peso (kg):</label>
      <input type="number" id="peso" name="peso" value="70" />
      <label for="altura">Altura (cm):</label>
      <input type="number" id="altura" name="altura" value="170" />
      <label for="objetivo">Objetivo físico:</label>
      <select id="objetivo" name="objetivo">
        <option>Perder peso</option>
        <option selected>Ganar masa muscular</option>
        <option>Mantener forma física</option>
      </select>
      <button type="button" onclick="guardarDatos()">Guardar Cambios</button>
    </form>
  </section>

  <section>
    <h2>Resumen del Progreso</h2>
    <p><strong>Rutinas completadas:</strong> 24</p>
    <p><strong>Días activos este mes:</strong> 12</p>
    <p><strong>Progreso físico:</strong> 35% del objetivo alcanzado</p>
  </section>

  <section>
    <h2>Preferencias</h2>
    <div class="checkbox-group">
      <label><input type="checkbox" checked> Notificaciones activadas</label>
      <label><input type="checkbox"> Sincronización automática en la nube</label>
      <label><input type="checkbox"> Tema oscuro</label>
    </div>
  </section>

  <div class="center-button">
    <button onclick="regresarInicio()">Regresar al inicio</button>
  </div>

  <footer>
    © 2025 Gym Rut - Perfil de Usuario
  </footer>

  <script>
    function cambiarFoto(event) {
      const archivo = event.target.files[0];
      if (archivo) {
        const lector = new FileReader();
        lector.onload = e => {
          document.getElementById('fotoPerfil').src = e.target.result;
          localStorage.setItem('fotoPerfil', e.target.result);
        };
        lector.readAsDataURL(archivo);
      }
    }

    function guardarDatos() {
      localStorage.setItem('nombre', document.getElementById('nombre').value);
      localStorage.setItem('edad', document.getElementById('edad').value);
      localStorage.setItem('peso', document.getElementById('peso').value);
      localStorage.setItem('altura', document.getElementById('altura').value);
      localStorage.setItem('objetivo', document.getElementById('objetivo').value);
      alert("Datos guardados correctamente");
    }

    window.onload = () => {
      if (localStorage.getItem('fotoPerfil')) document.getElementById('fotoPerfil').src = localStorage.getItem('fotoPerfil');
      if (localStorage.getItem('nombre')) document.getElementById('nombre').value = localStorage.getItem('nombre');
      if (localStorage.getItem('edad')) document.getElementById('edad').value = localStorage.getItem('edad');
      if (localStorage.getItem('peso')) document.getElementById('peso').value = localStorage.getItem('peso');
      if (localStorage.getItem('altura')) document.getElementById('altura').value = localStorage.getItem('altura');
      if (localStorage.getItem('objetivo')) document.getElementById('objetivo').value = localStorage.getItem('objetivo');
    };

    function regresarInicio() {
      window.location.href = "paginadeinicio.php";
    }
  </script>
</body>
</html>
