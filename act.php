<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>P.D.T | Archivos del Sitio</title>

  <!-- Estilos base -->
  <link rel="stylesheet" href="assets/css/style-starter.css">
  <style>
    /* ==== Estilos sección Archivos ==== */
    .files-section {
      padding: 60px 20px;
      background: #f9f9f9;
    }
    .files-section h2 {
      text-align: center;
      margin-bottom: 40px;
      font-weight: 700;
      color: #333;
    }
    .file-card {
      background: #fff;
      border-radius: 15px;
      padding: 25px;
      text-align: center;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s;
      min-height: 200px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .file-card:hover {
      transform: translateY(-8px);
    }
    .file-card i {
      font-size: 45px;
      color: #4a90e2;
      margin-bottom: 15px;
    }
    .file-card h5 {
      font-size: 18px;
      margin-bottom: 8px;
      word-wrap: break-word;
    }
    .file-card .file-date {
      font-size: 12px;
      color: #999;
      margin-bottom: 12px;
    }
    .file-card a {
      color: #007bff;
      text-decoration: none;
      font-size: 15px;
      font-weight: 500;
      display: inline-block;
      padding: 8px 20px;
      background: #e3f2fd;
      border-radius: 8px;
      transition: 0.3s;
    }
    .file-card a:hover {
      background: #007bff;
      color: white;
      text-decoration: none;
    }
    .no-files {
      text-align: center;
      padding: 60px 20px;
      color: #666;
      font-size: 18px;
    }
    .loading {
      text-align: center;
      padding: 40px;
      font-size: 18px;
      color: #666;
    }
  </style>
</head>
<body id="home">

  <!-- Menú -->
  <section class="w3l-header-4">
    <header id="site-header">
      <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark stroke">
          <h1><a class="navbar-brand" href="index.html">
            <span class="fa fa-book"></span> P.D.T
          </a></h1>

          <button class="navbar-toggler collapsed bg-gradient" type="button" data-toggle="collapse" data-target="#navbarMenu">
            <span class="navbar-toggler-icon fa icon-expand fa-bars"></span>
            <span class="navbar-toggler-icon fa icon-close fa-times"></span>
          </button>
  
          <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ml-auto">
              <li class="nav-item"><a class="nav-link" href="index.html">Inicio</a></li>
              <li class="nav-item"><a class="nav-link" href="about.html">Nosotros</a></li>
              <li class="nav-item active"><a class="nav-link" href="act.php">Archivos</a></li>
            </ul>
          </div>
        </nav>
      </div>
    </header>
  </section>

  <section class="files-section">
    <div class="container">
      <h2> Archivos Disponibles</h2>
      
      <div id="loading" class="loading">
        <i class="fa fa-spinner fa-spin"></i> Cargando archivos...
      </div>
      
      <div id="archivos-container" class="row" style="display: none;">
      </div>

      <div id="no-files" class="no-files" style="display: none;">
        <i class="fa fa-folder-open" style="font-size: 60px; color: #ccc; margin-bottom: 20px;"></i>
        <p>No hay archivos disponibles en este momento.</p>
      </div>
    </div>
  </section>

<section class="w3l-footer-29-main" style="background-color:#7fa7f1;">
		<div class="footer-29 py-5 ">
			<div class="container">
				<div class="grid-col-4 footer-top-29">
					<div class="footer-list-29 footer-1">
						<h2 class="footer-title-29">Sobre Nosotros </h2>
						<p class="para">Somos un equipo de educadores y diseñadores apasionados por la enseñanza y el
							aprendizaje en la infancia, en el cual nos comprometemos con la creación de contenido de
							alta calidad que sea educativo, interactivo y divertido.</p>
						<div class="main-social-footer-29">
							<a href="#facebook" class="facebook"><span class="fa fa-facebook"></span></a>
							<a href="#twitter" class="twitter"><span class="fa fa-twitter"></span></a>
							<a href="#instagram" class="instagram"><span class="fa fa-instagram"></span></a>
							<a href="#google-plus" class="google-plus"><span class="fa fa-google-plus"></span></a>
							<a href="#linkedin" class="linkedin"><span class="fa fa-linkedin"></span></a>
						</div>
					</div>
					<div class="footer-list-29 footer-2">
						<ul>
							<h6 class="footer-title-29">Educación</h6>
							<li><a href="#pages">Lenguaje de programación</a>
								<h5><a href="#pages">by Sofia Mejia</a></h5>
							</li>
							<li><a href="#pages">Comprometidos con la educación</a>
								<h5><a href="#pages">by Yamilet García</a></h5>
							</li>

						</ul>
					</div>
					<div class="footer-list-29 footer-3">
						<div class="properties">
							<h6 class="footer-title-29">Contactanos </h6>

							<ul>
								<li>
									<p><span class="fa fa-map-marker"></span>Dirección: Calle 111 No. 79 - 77 - Barrio
										Santander
										Medellín - Antioquia.</p>
								</li>
								<li><a href="tel:+7-800-999-800"><span class="fa fa-phone"></span>Tel: 604 358 95 88 -
										Cel: 300 418 0469</a></li>
								<li><a href="mailto:estate-mail@support.com" class="mail"><span
											class="fa fa-envelope-open-o"></span> ciudadelalasamericas@mail.com</a></li>
							</ul>
						</div>
					</div>
				</div>
				<div class=" bottom-copies row">
					<p class="copy-footer-29 col-lg-8"> © 2025 Todos los derechos reservados por P.D.T (Proyecto
						Didático de Transición)</p>
				</div>
			</div>
		</div>
	</section>

  <script src="assets/js/jquery-3.3.1.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>

  <script>
    function getFileIcon(tipo, nombre) {
      const ext = nombre.split('.').pop().toLowerCase();
      
      if (tipo.includes('pdf') || ext === 'pdf') {
        return 'fa-file-pdf-o';
      } else if (tipo.includes('word') || ext === 'doc' || ext === 'docx') {
        return 'fa-file-word-o';
      } else if (tipo.includes('image') || ['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
        return 'fa-file-image-o';
      } else if (tipo.includes('zip') || ext === 'zip' || ext === 'rar') {
        return 'fa-file-archive-o';
      } else {
        return 'fa-file-o';
      }
    }

    function formatDate(dateString) {
      const fecha = new Date(dateString);
      const opciones = { year: 'numeric', month: 'long', day: 'numeric' };
      return fecha.toLocaleDateString('es-ES', opciones);
    }

    function cargarArchivos() {
      fetch('db/funtions/get_archivos.php')
        .then(response => response.json())
        .then(data => {
          const loading = document.getElementById('loading');
          const container = document.getElementById('archivos-container');
          const noFiles = document.getElementById('no-files');
          
          loading.style.display = 'none';
          
          if (data.status === 'success' && data.archivos.length > 0) {
            container.style.display = 'flex';
            container.innerHTML = '';
            
            data.archivos.forEach(archivo => {
              const icon = getFileIcon(archivo.tipo, archivo.nombre_original);
              const fecha = formatDate(archivo.fecha_subida);
              
              const col = document.createElement('div');
              col.className = 'col-md-4 mb-4';
              
              col.innerHTML = `
                <div class="file-card">
                  <i class="fa ${icon}"></i>
                  <h5>${archivo.nombre_original}</h5>
                  <p class="file-date">${fecha}</p>
                  <a href="download.php?id=${archivo.id}">
                    <i class="fa fa-download"></i> Descargar
                  </a>
                </div>
              `;
              
              container.appendChild(col);
            });
          } else {
            noFiles.style.display = 'block';
          }
        })
        .catch(error => {
          console.error('Error al cargar archivos:', error);
          document.getElementById('loading').innerHTML = 
            '<p style="color: red;">Error al cargar los archivos. Intenta recargar la página.</p>';
        });
    }

    document.addEventListener('DOMContentLoaded', cargarArchivos);

    $(window).on("scroll", function () {
      if ($(window).scrollTop() >= 80) {
        $("#site-header").addClass("nav-fixed");
      } else {
        $("#site-header").removeClass("nav-fixed");
      }
    });

    $(".navbar-toggler").on("click", function () {
      $("header").toggleClass("active");
      $("body").toggleClass("noscroll");
    });
  </script>
</body>
</html>