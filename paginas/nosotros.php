<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nosotros | Ferremarin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="/estilos/base.css">
  <link rel="stylesheet" href="/estilos/paginaprincipal.css">
</head>
<body>

<header>
  <nav>
    <div class="logo">
      <img src="/imag/imagen.logo.jpeg" alt="Logo Ferremarin" class="logo-img">
      <h1>FERREMARIN</h1>
    </div>

    <button class="nav-toggle">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <ul class="nav-links">
      <li><a href="/index.php">Inicio</a></li>
      <li><a href="/paginas/producto.php">Producto</a></li>
      <li><a href="/paginas/nosotros.php" class="active">Nosotros</a></li>
      <li><a href="/paginas/blog.php">Blog</a></li>
      <li><a href="/index.php#Contacto">Contacto</a></li>
      <li><a href="/index.php?action=login">Iniciar Sesión</a></li>
    </ul>
  </nav>
</header>

<section id="Nosotros" class="container">
  <div class="text-center mb-5">
    <h2 class="section-title">¿QUIÉNES SOMOS?</h2>
    <p class="lead">
      En Ferremarin somos más que una ferretería: somos tu aliado en cada proyecto
      de construcción, reparación y mejoramiento del hogar. Hemos crecido junto a
      nuestra comunidad, brindando productos de calidad, asesoría experta y un
      servicio cercano y confiable.
    </p>
    <hr class="w-25 mx-auto border-primary" style="border-width: 3px;">
  </div>

  <div class="row text-center mb-5 g-4">
    <div class="col-md-6">
      <div class="mision-vision-card">
        <i class="fas fa-bullseye fa-3x mb-3"></i>
        <h4 class="text-primary fw-bold">Nuestra Misión</h4>
        <p class="lead">
          Brindar soluciones integrales en ferretería, ofreciendo productos duraderos,
          precios justos y atención personalizada que ayuden a nuestros clientes a
          lograr sus objetivos, desde los más pequeños arreglos hasta las grandes obras.
        </p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="mision-vision-card">
        <i class="fas fa-eye fa-3x mb-3"></i>
        <h4 class="text-primary fw-bold">Nuestra Visión</h4>
        <p class="lead">
          Ser reconocidos como la ferretería de confianza en Ibagué, destacándonos por
          la innovación, el compromiso con nuestros clientes y una atención al cliente
          excepcional.
        </p>
      </div>
    </div>
  </div>

  <div class="text-center bg-primary text-white p-5 rounded-3">
    <h4 class="mb-4 fw-bold">Nuestros Valores</h4>
    <div class="row">
      <div class="col-md">
        <i class="fas fa-handshake fa-2x mb-2"></i>
        <p class="fw-bold">Compromiso</p>
      </div>
      <div class="col-md">
        <i class="fas fa-shield-alt fa-2x mb-2"></i>
        <p class="fw-bold">Responsabilidad</p>
      </div>
      <div class="col-md">
        <i class="fas fa-award fa-2x mb-2"></i>
        <p class="fw-bold">Calidad</p>
      </div>
      <div class="col-md">
        <i class="fas fa-users fa-2x mb-2"></i>
        <p class="fw-bold">Servicio al Cliente</p>
      </div>
      <div class="col-md">
        <i class="fas fa-heart fa-2x mb-2"></i>
        <p class="fw-bold">Honestidad</p>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <div class="row g-4">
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
      <div class="col-lg-2 col-md-6">
        <h5>Enlaces</h5>
        <p><a href="/index.php">Inicio</a></p>
        <p><a href="/paginas/producto.php">Productos</a></p>
        <p><a href="/paginas/nosotros.php">Nosotros</a></p>
        <p><a href="/paginas/blog.php">Blog</a></p>
        <p><a href="/index.php#Contacto">Contacto</a></p>
      </div>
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
      <div class="col-lg-3 col-md-6">
        <h5>Horarios</h5>
        <p><strong>Lunes a Viernes:</strong><br>8:00 AM - 6:00 PM</p>
        <p><strong>Sábados:</strong><br>8:00 AM - 4:00 PM</p>
        <p><strong>Domingos:</strong> Cerrado</p>
        <div class="mt-3">
        <h5>Métodos de Pago</h5>
           <div class="footer-payments">
           <!-- NUEVA LÍNEA - LOGO OFICIAL DE NEQUI -->
           <img src="../imag/logo nequi.jpg" alt="Nequi" style="height:45px; border-radius:8px;">
          </div>
        </div>
      </div>
    </div>
    <div class="text-center">
      <p>&copy; 2025 Ferremarin. Todos los derechos reservados. | Diseñado con ❤️ en Colombia</p>
    </div>
  </div>
</footer>

<script>
  document.querySelector('.nav-toggle').addEventListener('click', function() {
    this.classList.toggle('active');
    document.querySelector('.nav-links').classList.toggle('active');
  });

  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', function() {
      document.querySelector('.nav-toggle').classList.remove('active');
      document.querySelector('.nav-links').classList.remove('active');
    });
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>