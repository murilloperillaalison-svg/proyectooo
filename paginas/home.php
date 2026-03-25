<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ferremarin - Tu Ferretería de Confianza</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/c5f2a2d575.js" crossorigin="anonymous"></script>
  
  <!-- CSS Modular -->
  <link rel="stylesheet" href="estilos/base.css">
  <link rel="stylesheet" href="estilos/paginaprincipal.css">
</head>
<body>

  <!-- ========== HEADER / NAVEGACIÓN ========== -->
  <header>
    <nav>
      <div class="logo">
      <img src="imag/imagen.logo.jpeg" alt="Logo Ferremarin" class="logo-img">
        <h1>FERREMARIN</h1>
      </div>
      
      <button class="nav-toggle" aria-label="Toggle navigation">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <ul class="nav-links">
        <li><a href="#Inicio" class="active">Inicio</a></li>
        <li><a href="paginas/producto.php">Producto</a></li>
        <li><a href="paginas/nosotros.php">Nosotros</a></li>
        <li><a href="paginas/blog.php">Blog</a></li>
        <li><a href="#Contacto">Contacto</a></li>
        <li id="loginLink"><a href="index.php?action=login">Iniciar Sesión</a></li>
        <li id="logoutLink" style="display:none;">
        <a href="#" id="cerrarSesion">Cerrar Sesión</a>
        
        </li>
      </ul>
    </nav>
  </header>

  <!-- ========== SECCIÓN HERO / CAROUSEL ========== -->
  <section id="Inicio">
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://www.revista.ferrepat.com/wp-content/uploads/2015/10/Software_punto_de_venta_ferreteria.jpg" 
               class="d-block w-100" alt="Ferretería">
        </div>
        <div class="carousel-item">
          <img src="https://muchosnegociosrentables.com/wp-content/uploads/2017/09/como-poner-una-ferreteria-guia.jpg" 
               class="d-block w-100" alt="Herramientas">
        </div>
        <div class="carousel-item">
          <img src="https://www.fierros.com.co/uploads/news-pictures/pphoto-1924.png" 
               class="d-block w-100" alt="Construcción">
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>

    <!-- Texto Hero -->
    <div class="container text-center mt-4 mb-5">
      <h1>BIENVENIDOS A FERREMARIN</h1>
      <p class="lead">Construye lo que quieras a tiempo récord</p>
      <a href="paginas/producto.php" class="btn btn-primary btn-lg">Ver Productos</a>
    </div>
  </section>

  <!-- ========== SECCIÓN LIFESTYLE IMAGES ========== -->
  <section class="container my-5">
    <div class="row g-4">

      <!-- TARJETA 1 -->
      <div class="col-md-6">
        <a href="paginas/producto.php" class="text-decoration-none">
          <div class="lifestyle-card">
            <img src="https://images.unsplash.com/photo-1581783898377-1c85bf937427?w=800" 
                 alt="Familia construyendo">
            <div class="lifestyle-overlay">
              <h3>Para Tu Hogar</h3>
              <p>Todo lo que necesitas para tus proyectos</p>
            </div>
          </div>
        </a>
      </div>

      <!-- TARJETA 2 -->
      <div class="col-md-6">
        <a href="paginas/blog.php" class="text-decoration-none">
          <div class="lifestyle-card">
            <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=800" 
                 alt="Profesionales trabajando">
            <div class="lifestyle-overlay">
              <h3>Para Profesionales</h3>
              <p>Herramientas de alta calidad</p>
            </div>
          </div>
        </a>
      </div>

    </div>
  </section>

  <!-- ========== CALL TO ACTION ========== -->
  <section class="container">
    <div class="cta-section">
      <h2>Construye lo que quieras a tiempo récord</h2>
      <p class="lead">Con nuestras herramientas y materiales de primera calidad</p>
      <a href="paginas/producto.php" class="btn btn-light btn-lg">COMPRA AHORA</a>
    </div>
  </section>

  <!-- ========== PRODUCTOS DESTACADOS ========== -->
  <section class="container productos-destacados">
    <h2 class="text-center">Productos Destacados</h2>
    <div class="row g-4">
      
      <div class="col-md-3 col-sm-6">
        <div class="card">
          <img src="https://olimpica.vtexassets.com/arquivos/ids/1480896-800-450?v=638924258698500000&width=800&height=450&aspect=true" 
               class="card-img-top" alt="Taladro">
          <div class="card-body text-center">
            <h5 class="card-title">Taladro Inalámbrico</h5>
            <p class="card-text text-muted">Batería de litio incluida</p>
            <span class="text-success fw-bold fs-4">$280.000</span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card">
          <img src="https://markemstore.com/cdn/shop/files/pulidora-angular-5-60hz-900w-12000rpm-ingco-uag90028-markemstore-310201014-630195_1024x.png?v=1747272554" 
               class="card-img-top" alt="Pulidora">
          <div class="card-body text-center">
            <h5 class="card-title">Pulidora Angular</h5>
            <p class="card-text text-muted">900W de potencia</p>
            <span class="text-success fw-bold fs-4">$180.000</span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card">
          <img src="https://belltec.com.co/11753-large_default/clavadora-neumatica-makia-medclavo-2-af506.jpg" 
               class="card-img-top" alt="Clavadora">
          <div class="card-body text-center">
            <h5 class="card-title">Clavadora Neumática</h5>
            <p class="card-text text-muted">Para trabajos de precisión</p>
            <span class="text-success fw-bold fs-4">$220.000</span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="card">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQbYKbLUF9imovuS9KDNZ8uKIPYrbeM3iLkw&s" 
               class="card-img-top" alt="Kit">
          <div class="card-body text-center">
            <h5 class="card-title">Kit de Herramientas</h5>
            <p class="card-text text-muted">92 piezas completas</p>
            <span class="text-success fw-bold fs-4">$150.000</span>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ========== SECCIÓN CONTACTO ========== -->
  <section id="Contacto" class="Contacto-section">
    <div class="container">
      <h2 class="section-title">Contacto</h2>
      <div class="contacto-info">
        <div class="text-center">
          <i class="fas fa-map-marker-alt"></i>
          <p>Calle Principal 123, Restrepo</p>
        </div>
        <div class="text-center">
          <i class="fas fa-phone"></i>
          <p>324 789 0034</p>
        </div>
        <div class="text-center">
          <i class="fas fa-envelope"></i>
          <p>ferremarin990@gmail.com</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
  <footer>
    <div class="container">
      <div class="row g-4">
        <!-- Columna 1: Sobre Nosotros -->
        <div class="col-lg-4 col-md-6">
          <h5>Sobre Nosotros</h5>
          <p>Ferremarin es tu ferretería de confianza en Ibagué. Ofrecemos productos de calidad, precios justos y atención personalizada para todos tus proyectos.</p>
          <div class="footer-social">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          </div>
        </div>

        <!-- Columna 2: Enlaces Rápidos -->
        <div class="col-lg-2 col-md-6">
          <h5>Enlaces</h5>
          <p><a href="#Inicio">Inicio</a></p>
          <p><a href="paginas/producto.php">Producto</a></p>
          <p><a href="#Nosotros">Nosotros</a></p>
          <p><a href="paginas/blog.php">Blog</a></p>
          <p><a href="#Contacto">Contacto</a></p>
        </div>

        <!-- Columna 3: Contacto -->
        <div class="col-lg-3 col-md-6">
          <h5>Contáctanos</h5>
          <div class="footer-contact-item">
            <i class="fas fa-map-marker-alt"></i>
            <p>Calle Principal 123, Restrepo, Tolima</p>
          </div>
          <div class="footer-contact-item">
            <i class="fas fa-phone"></i>
            <p>324 789 0034<br>320 397 4015</p>
          </div>
          <div class="footer-contact-item">
            <i class="fas fa-envelope"></i>
            <p>ferremarin990@gmail.com</p>
          </div>
        </div>

        <!-- Columna 4: Horarios y Pagos -->
        <div class="col-lg-3 col-md-6">
          <h5>Horarios</h5>
          <p><strong>Lunes a Viernes:</strong><br>8:00 AM - 6:00 PM</p>
          <p><strong>Sábados:</strong><br>8:00 AM - 4:00 PM</p>
          <p><strong>Domingos:</strong> Cerrado</p>
          <div class="mt-3">
           <div class="mt-3">
           <h5>Métodos de Pago</h5>
           <div class="footer-payments">
           <!-- NUEVA LÍNEA - LOGO OFICIAL DE NEQUI -->
           <img src="../imag/logo nequi.jpg" alt="Nequi" style="height:45px; border-radius:8px;">
          </div>
           </div>
        </div>
      </div>

      <!-- Copyright -->
      <div class="text-center">
        <p>&copy; 2025 Ferremarin. Todos los derechos reservados. | Diseñado con ❤️ en Colombia</p>
      </div>
    </div>
  </footer>

  <!-- JavaScript para menú hamburguesa -->
  <script>
    // Toggle menú móvil
    document.querySelector('.nav-toggle').addEventListener('click', function() {
      this.classList.toggle('active');
      document.querySelector('.nav-links').classList.toggle('active');
    });

    // Cerrar menú al hacer clic en un enlace
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', function() {
        document.querySelector('.nav-toggle').classList.remove('active');
        document.querySelector('.nav-links').classList.remove('active');
      });
    });

    // Destacar enlace activo según scroll
    window.addEventListener('scroll', function() {
      let scrollPosition = window.scrollY;
      
      document.querySelectorAll('section[id]').forEach(section => {
        let sectionTop = section.offsetTop - 100;
        let sectionHeight = section.offsetHeight;
        let sectionId = section.getAttribute('id');
        
        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
          document.querySelectorAll('.nav-links a').forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + sectionId) {
              link.classList.add('active');
            }
          });
        }
      });
    });
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  
<!-- ===============================
     SCRIPT DE SESIÓN CORREGIDO
     =============================== -->
<script>
const loginLink  = document.getElementById("loginLink");
const logoutLink = document.getElementById("logoutLink");
const cerrarBtn  = document.getElementById("cerrarSesion");

// Consultar sesión real en PHP
fetch("backend/verificar_sesion.php")
  .then(r => r.json())
  .then(data => {

    if (data.sesion_activa) {
      if (loginLink)  loginLink.style.display  = "none";
      if (logoutLink) logoutLink.style.display = "block";
    } else {
      if (loginLink)  loginLink.style.display  = "block";
      if (logoutLink) logoutLink.style.display = "none";
    }

  })
  .catch(err => console.error(err));

// Cerrar sesión
if (cerrarBtn) {
  cerrarBtn.addEventListener("click", function(e){
    e.preventDefault();
    window.location.href = "index.php?action=logout";
  });
}
</script>

</body>
</html>