<?php
session_start();

// Verificación de sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: inicia.php");
    exit;
}

// Manejo de sesión (compatible con formato antiguo y nuevo)
if (is_array($_SESSION['usuario'])) {
    $nombreUsuario = $_SESSION['usuario']['nombre'];
} else {
    // Formato antiguo (solo string), redirigir para actualizar sesión
    header("Location: db/funtions/logout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>P.D.T | Panel de Administración</title>
  <link rel="stylesheet" href="assets/css/style-starter.css">
  <style>
    body {
      font-family: "Roboto", sans-serif;
      background: linear-gradient(135deg, #e0f7fa, #f1f8e9);
    }
    .admin-section {
      padding: 120px 20px 50px;
    }
    .admin-section h1 {
      text-align: center;
      font-weight: 700;
      color: #007bff;
      margin-bottom: 20px;
    }
    .bienvenida {
      text-align: center;
      font-size: 18px;
      margin-bottom: 40px;
      font-weight: bold;
      color: #333;
    }
    .logout-btn {
      display: inline-block;
      margin-left: 15px;
      background: #ff4d4d;
      color: #fff;
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 14px;
      text-decoration: none;
    }
    .logout-btn:hover {
      background: #e60000;
    }
    .card {
      background-color: #fff;
      padding: 25px;
      margin-bottom: 30px;
      border-radius: 15px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }
    .card:hover { transform: translateY(-5px); }
    .card h3 {
      color: #4a90e2;
      margin-bottom: 20px;
    }
    input[type="file"] { display: block; margin-bottom: 15px; }
    button {
      background: linear-gradient(135deg, #4a90e2, #007bff);
      color: white;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
      border-radius: 8px;
    }
    button:hover {
      background: linear-gradient(135deg, #007bff, #4a90e2);
    }
    .mensaje {
      background: #e0f2f1;
      border-left: 6px solid #007bff;
      padding: 14px;
      margin-bottom: 25px;
      font-weight: bold;
      border-radius: 8px;
      display: none;
    }
    #preview {
      margin-top: 12px;
      max-width: 250px;
      display: none;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
    }
  </style>
</head>
<body id="home">

  <section class="w3l-header-4">
    <header id="site-header">
      <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark stroke">
          <h1><a class="navbar-brand" href="index.html">
            <span class="fa fa-book"></span> P.D.T
          </a></h1>
        </nav>
      </div>
    </header>
  </section>

  <!-- Panel Administrativo -->
  <section class="admin-section">
    <div class="container">
      <h1>📋 Panel de Administración</h1>
      <p class="bienvenida">
        Bienvenido, <strong><?php echo htmlspecialchars($nombreUsuario); ?></strong> 🎉 
        <a href="db/funtions/logout.php" class="logout-btn">Cerrar sesión</a>
      </p>

      <div id="mensaje" class="mensaje"></div>

      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <h3><i class="fa fa-upload"></i> Subir Información</h3>
            <form id="infoForm" enctype="multipart/form-data">
              <input type="file" name="archivo" required>
              <button type="submit">Guardar información</button>
            </form>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card">
            <h3><i class="fa fa-image"></i> Subir Imágenes</h3>
            <form id="imageForm" enctype="multipart/form-data">
              <input type="file" name="archivo" accept="image/*" required>
              <button type="submit">Guardar imagen</button>
              <img id="preview" src="#" alt="Vista previa">
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="w3l-footer-29-main">
    <div class="footer-29 py-4 text-center">
      <p>© 2025 Todos los derechos reservados | P.D.T</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="assets/js/jquery-3.3.1.min.js"></script>
  <script>
    const mensaje = document.getElementById("mensaje");

    // Subir archivo genérico
    function subirArchivo(form) {
      const formData = new FormData(form);
      fetch("upload.php", { method: "POST", body: formData })
        .then(res => res.text())
        .then(text => {
          try {
            const data = JSON.parse(text);
            mensaje.style.display = "block";
            mensaje.textContent = data.msg;
            if (data.status === "error") {
              mensaje.style.color = "red";
            } else {
              mensaje.style.color = "green";
            }
          } catch (e) {
            console.error("Respuesta no es JSON:", text);
            mensaje.style.display = "block";
            mensaje.textContent = "Error inesperado en el servidor.";
            mensaje.style.color = "red";
          }
        })
        .catch(err => {
          console.error("Error en fetch:", err);
          mensaje.style.display = "block";
          mensaje.textContent = "No se pudo conectar con el servidor.";
          mensaje.style.color = "red";
        });
    }

    // Formularios
    document.getElementById("infoForm").addEventListener("submit", function(e) {
      e.preventDefault();
      subirArchivo(this);
    });

    document.getElementById("imageForm").addEventListener("submit", function(e) {
      e.preventDefault();
      subirArchivo(this);
    });

    // Preview de imagen
    document.querySelector("#imageForm input[name='archivo']").addEventListener("change", function() {
      if (this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
          const preview = document.getElementById("preview");
          preview.src = e.target.result;
          preview.style.display = "block";
        };
        reader.readAsDataURL(this.files[0]);
      }
    });
  </script>
</body>
</html>