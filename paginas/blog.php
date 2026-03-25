<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog - Ferremarin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/c5f2a2d575.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="/estilos/base.css">
  <link rel="stylesheet" href="/estilos/blog.css">
</head>
<body class="blog-page">

  <header>
    <nav>
      <div class="logo">
        <img src="/imag/imagen.logo.jpeg" alt="Logo Ferremarin" class="logo-img">
        <h1>FERREMARIN</h1>
      </div>
      <button class="nav-toggle" aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>
      <ul class="nav-links">
        <li><a href="/index.php">Inicio</a></li>
        <li><a href="/paginas/producto.php">Producto</a></li>
        <li><a href="/paginas/nosotros.php">Nosotros</a></li>
        <li><a href="/paginas/blog.php" class="active">Blog</a></li>
        <li><a href="/index.php#Contacto">Contacto</a></li>
        <li><a href="/index.php?action=login">Iniciar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <section class="blog-search-section">
    <div class="container">
      <div class="search-container">
        <i class="fas fa-search"></i>
        <input type="text" id="blog-search" placeholder="Buscar elementos" class="search-input">
      </div>
    </div>
  </section>

  <section class="blog-content">
    <div class="container">
      <div class="blog-grid">

        <article class="blog-card" data-categoria="pegantes">
          <a href="/paginas/pegacorCeramico.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600" alt="Pegacor">
            </div>
            <div class="blog-card-content">
              <span class="categoria pegantes">Pegantes</span>
              <h3>Optimización de Proyectos con PEGACOR® Cerámico Gris</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> julio 2, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

        <article class="blog-card" data-categoria="pinturas">
          <a href="/paginas/pinturasImpermeabilizante.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=600" alt="Pintura Impermeabilizante">
            </div>
            <div class="blog-card-content">
              <span class="categoria pinturas">Pinturas</span>
              <h3>Descubre la Pintura Impermeabilizante Blanco de Corona</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> julio 2, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

        <article class="blog-card" data-categoria="pinturas">
          <a href="/paginas/pinturasImportancia.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=600" alt="Pinturas Impermeabilizantes">
            </div>
            <div class="blog-card-content">
              <span class="categoria pinturas">Pinturas</span>
              <h3>La Importancia de Usar Pinturas Impermeabilizantes</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> julio 2, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

        <article class="blog-card" data-categoria="herramientas">
          <a href="/paginas/herramientasProyecto.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://images.sodimac.com/v3/assets/blt2f8082df109cfbfb/blta94af53eb80508b2/67c60a935108fba89335fcc4/LND-GC-1112-PC-herraminetas-manuales.png" alt="Herramientas">
            </div>
            <div class="blog-card-content">
              <span class="categoria herramientas">Herramientas</span>
              <h3>Las Mejores Herramientas para tu Proyecto de Construcción</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> julio 1, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

        <article class="blog-card" data-categoria="consejos">
          <a href="/paginas/elegirPinturaAmbiente.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://pinturasdoal.com/wp-content/uploads/FEB-S2-B4-Colores-recomendados-para-cada-area-de-la-casa.jpg" alt="Consejos">
            </div>
            <div class="blog-card-content">
              <span class="categoria consejos">Consejos</span>
              <h3>Cómo Elegir la Pintura Adecuada para Cada Ambiente</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> junio 30, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

        <article class="blog-card" data-categoria="construccion">
          <a href="/paginas/materialesConstruccion.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://cdn-3.expansion.mx/dims4/default/14952f8/2147483647/strip/true/crop/4000x2663+0+0/resize/1200x799!/format/webp/quality/60/?url=https%3A%2F%2Fcherry-brightspot.s3.amazonaws.com%2Fda%2F52%2F09d729c045f2bf1b910cb7332e57%2Fshutterstock-464353631.jpg" alt="Construcción">
            </div>
            <div class="blog-card-content">
              <span class="categoria construccion">Construcción</span>
              <h3>Materiales Esenciales para Proyectos de Construcción</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> junio 29, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

        <article class="blog-card" data-categoria="herramientas">
          <a href="/paginas/herramientasElectricas.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://blog.blinkergroup.com/es-es/wp-content/uploads/sites/2/2019/07/BODEGON-FINAL.jpg" alt="Herramientas eléctricas">
            </div>
            <div class="blog-card-content">
              <span class="categoria herramientas">Herramientas</span>
              <h3>Guía Completa de Herramientas Eléctricas para Profesionales</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> junio 28, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

        <article class="blog-card" data-categoria="consejos">
          <a href="/paginas/mantenimientoPreventivo.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://images.sodimac.com/v3/assets/blt2f8082df109cfbfb/blt4348eafa03f7a5d7/6536e1b3de6c444e34970865/LND-GC-873-SHOW-mantenimiento-hogar-mb.jpg" alt="Mantenimiento del hogar">
            </div>
            <div class="blog-card-content">
              <span class="categoria consejos">Consejos</span>
              <h3>Mantenimiento Preventivo: Clave para la Durabilidad de tu Hogar</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> junio 27, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

        <article class="blog-card" data-categoria="pinturas">
          <a href="/paginas/tendenciasColores.php" class="blog-link">
            <div class="blog-image-container">
              <img src="https://proarcave.com/wp-content/uploads/2022/03/Colores-Tendencia-en-la-Decoracion-de-Interiores.jpg" alt="Tendencias de colores interiores">
            </div>
            <div class="blog-card-content">
              <span class="categoria pinturas">Pinturas</span>
              <h3>Tendencias en Colores para Interiores</h3>
              <p class="blog-date"><i class="far fa-calendar"></i> junio 26, 2025 <span class="blog-author">FERRETERIA FERREMARIN</span></p>
            </div>
          </a>
        </article>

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

    const searchInput = document.getElementById('blog-search');
    const blogCards = document.querySelectorAll('.blog-card');

    searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase().trim();
      blogCards.forEach(card => {
        const title = card.querySelector('h3').textContent.toLowerCase();
        const categoria = card.getAttribute('data-categoria').toLowerCase();
        if (title.includes(searchTerm) || categoria.includes(searchTerm)) {
          card.style.display = 'block';
          setTimeout(() => { card.style.opacity = '1'; card.style.transform = 'translateY(0)'; }, 10);
        } else {
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          setTimeout(() => { card.style.display = 'none'; }, 300);
        }
      });

      const visibleCards = Array.from(blogCards).filter(card => card.style.display !== 'none');
      let noResultsMsg = document.querySelector('.no-results-message');
      if (visibleCards.length === 0 && searchTerm !== '') {
        if (!noResultsMsg) {
          noResultsMsg = document.createElement('div');
          noResultsMsg.className = 'no-results-message';
          noResultsMsg.innerHTML = `<div style="text-align:center;padding:3rem;grid-column:1/-1;"><i class="fas fa-search fa-3x" style="color:#6c757d;margin-bottom:1rem;"></i><h3 style="color:#6c757d;">No se encontraron artículos</h3><p style="color:#adb5bd;">Intenta con otros términos de búsqueda</p></div>`;
          document.querySelector('.blog-grid').appendChild(noResultsMsg);
        }
        noResultsMsg.style.display = 'block';
      } else if (noResultsMsg) {
        noResultsMsg.style.display = 'none';
      }
    });

    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -100px 0px' });

    blogCards.forEach(card => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(30px)';
      card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      observer.observe(card);
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>