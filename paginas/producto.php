<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Productos - Ferremarin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/c5f2a2d575.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="/estilos/base.css">
  <link rel="stylesheet" href="/estilos/styleProductos.css">
</head>
<body>

  <!-- ========== HEADER ========== -->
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
        <li><a href="/index.php?action=home">Inicio</a></li>
        <li><a href="/index.php?action=producto" class="active">Productos</a></li>
        <li><a href="/index.php?action=nosotros">Nosotros</a></li>
        <li><a href="/index.php?action=blog">Blog</a></li>
        <li><a href="/index.php#Contacto">Contacto</a></li>
        <li><a href="/index.php?action=carrito">Carrito 🛒</a></li>
        <li id="loginLink"><a href="/index.php?action=login">Iniciar Sesión</a></li>
        <li id="logoutLink" style="display:none;"><a href="#" id="cerrarSesion">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <!-- ========== BREADCRUMB ========== -->
  <div class="container mt-5 pt-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/index.php?action=home">Inicio</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tienda</li>
      </ol>
    </nav>
  </div>

  <!-- ========== CONTENEDOR PRINCIPAL ========== -->
  <div class="container productos-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="sidebar-categories">
        <h3>Por Categorías</h3>
        <ul>
          <li><a href="#todas" class="filtro-categoria active">TODAS</a></li>
          <li><a href="#herramientas_pesadas" class="filtro-categoria">HERRAMIENTAS PESADAS</a></li>
          <li><a href="#herramientas_manuales" class="filtro-categoria">HERRAMIENTAS MANUALES</a></li>
          <li><a href="#fijaciones" class="filtro-categoria">FIJACIONES</a></li>
          <li><a href="#pinturas" class="filtro-categoria">PINTURAS</a></li>
          <li><a href="#plomeria" class="filtro-categoria">PLOMERÍA</a></li>
        </ul>
      </div>

      <div class="search-box">
        <input type="text" class="form-control" placeholder="Buscar elementos">
      </div>

      <div class="sidebar-marcas">
        <h3>Por Marcas</h3>
        <ul>
          <li><a href="#todas" class="filtro-marca active">TODAS</a></li>
          <li><a href="#stanley" class="filtro-marca">STANLEY</a></li>
          <li><a href="#bosch" class="filtro-marca">BOSCH</a></li>
          <li><a href="#fischer" class="filtro-marca">FISCHER</a></li>
          <li><a href="#hilti" class="filtro-marca">HILTI</a></li>
          <li><a href="#pintuco" class="filtro-marca">PINTUCO</a></li>
        </ul>
      </div>
    </aside>

    <!-- ÁREA DE PRODUCTOS -->
    <main class="productos-main">
      <section class="Tienda-section">
        <h2>Nuestros Productos</h2>

        <div id="cargando" style="text-align:center; padding:2rem;">
          <div class="spinner-border text-primary" role="status"></div>
          <p>Cargando productos...</p>
        </div>

        <div class="Tienda-grid" id="grid-productos"></div>
      </section>
    </main>
  </div>

  <!-- ========== FOOTER ========== -->
  <footer>
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <h5>Sobre Nosotros</h5>
          <p>Ferremarin es tu ferretería de confianza en Ibagué.</p>
          <div class="footer-social">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-whatsapp"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
          </div>
        </div>
        <div class="col-lg-2 col-md-6">
          <h5>Enlaces</h5>
          <p><a href="/index.php?action=home">Inicio</a></p>
          <p><a href="/index.php?action=producto">Productos</a></p>
          <p><a href="/index.php?action=blog">Blog</a></p>
          <a href="/index.php?action=home#Contacto">Contacto</a>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5>Contáctanos</h5>
          <div class="footer-contact-item">
            <i class="fas fa-map-marker-alt"></i>
            <p>Calle Principal 123, Restrepo, Tolima</p>
          </div>
          <div class="footer-contact-item">
            <i class="fas fa-phone"></i>
            <p>324 789 0034 / 320 397 4015</p>
          </div>
          <div class="footer-contact-item">
            <i class="fas fa-envelope"></i>
            <p>ferremarin990@gmail.com</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5>Horarios</h5>
          <p><strong>Lunes a Viernes:</strong> 8:00 AM - 6:00 PM</p>
          <p><strong>Sábados:</strong> 8:00 AM - 4:00 PM</p>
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
        <p>&copy; 2025 Ferremarin. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <script>
    // =============================================
    // RUTA BASE - corregida para Hostinger
    // =============================================
    const BASE = "";

    // =============================================
    // MAPEO SEGÚN BD ferrremarin
    // =============================================
    const CATEGORIAS_MAP = {
      1:  "herramientas_pesadas",
      2:  "herramientas_manuales",
      3:  "fijaciones",
      4:  "pinturas",
      5:  "plomeria",
      12: "construccion",
      15: "herramientas_manuales"
    };

    const MARCAS_MAP = {
      1:  "stanley",
      2:  "stanley",
      4:  "bosch",
      5:  "fischer",
      6:  "redhead",
      7:  "hilti",
      8:  "pintuco",
      9:  "corona",
      10: "grival",
      11: "pintamax",
      12: "kohler"
    };

    const BADGE_COLORES = {
      1: "bg-danger",
      2: "bg-success",
      3: "bg-warning",
      4: "bg-info",
      5: "bg-primary",
      12: "bg-secondary",
      15: "bg-dark"
    };

    const IMAGENES_PRODUCTO = {
      "martillos":           "https://constructiva.co.cr/wp-content/uploads/2024/04/Blog-historia-del-martillo.png",
      "destornilladores":    "https://ferrelux.com.co/wp-content/uploads/2023/05/21378.jpg",
      "taladros percutores": "https://media.falabella.com/sodimacCO/337440_1/public",
      "pulidoras":           "https://interelectricos.com.co/1392/pulidora-angular-11000-rpm-discover.jpg",
      "pernos de expasion":  "https://www.sumipernos.com/wp-content/uploads/2018/06/Sumipernos-perno-de-expansion.jpg",
      "varillas roscadas":   "https://www.gestiondecompras.com/wp-content/uploads/2021/05/trapezoidal_threaded_large.jpg",
      "esmaltes sinteticos": "https://www.pintuco.com.co/wp-content/uploads/2019/10/esmalte-domestico-colores-metalizados-1GL-COL-2024-web.webp",
      "inodoros":            "https://corona.co/medias/O29211031-sanitario-smart-redondo-bone.jpg?context=bWFzdGVyfGltYWdlc3wxOTQ4M3xpbWFnZS9qcGVnfGFHTTFMMmd3Tmk4NU5UazFOams1TnpJME16RTRMMDh5T1RJeE1UQXpNUzF6WVc1cGRHRnlhVzh0YzIxaGNuUXRjbVZrYjI1a2J5MWliMjVsTG1wd1p3fDE4YjRkZmUyOWUzNzNlZjcwYmIwYTYzNWU5NDg0NGRmNzY2NjMxYzIxMzhmZjE5NGYzYzA4NzA3YjViMjc2NWM"
    };

    let todosLosProductos = [];
    let filtroActual = { categoria: "todas", marca: "todas", busqueda: "" };

    // =============================================
    // CARGAR PRODUCTOS
    // =============================================
    async function cargarProductos() {
      try {
        const response = await fetch("/backend/obtener_producto.php");
        const data = await response.json();

        document.getElementById("cargando").style.display = "none";

        if (!data.success || !data.productos || data.productos.length === 0) {
          document.getElementById("grid-productos").innerHTML = `
            <div style="text-align:center; padding:3rem; grid-column:1/-1;">
              <p style="color:red;">⚠️ ${data.error || "No hay productos disponibles."}</p>
            </div>`;
          return;
        }

        todosLosProductos = data.productos;
        renderizarProductos(todosLosProductos);
        inicializarFiltros();

      } catch (error) {
        document.getElementById("cargando").innerHTML =
          `<p style="color:red; text-align:center;">❌ Error: ${error.message}</p>`;
      }
    }

    // =============================================
    // RENDERIZAR TARJETAS
    // =============================================
    function renderizarProductos(productos) {
      const grid = document.getElementById("grid-productos");
      grid.innerHTML = "";

      if (productos.length === 0) {
        grid.innerHTML = `
          <div style="text-align:center; padding:3rem; grid-column:1/-1;">
            <i class="fas fa-search fa-3x" style="color:#6c757d;"></i>
            <h3 style="color:#6c757d;">No se encontraron productos</h3>
            <button class="btn btn-primary mt-2" onclick="limpiarFiltros()">Limpiar Filtros</button>
          </div>`;
        actualizarContador(0);
        return;
      }

      productos.forEach(p => {
        const catSlug    = CATEGORIAS_MAP[p.idCategoria] || "otras";
        const marcSlug   = MARCAS_MAP[p.idMarca] || "otras";
        const badgeColor = BADGE_COLORES[p.idCategoria] || "bg-secondary";
        const precio     = parseFloat(p.PrecioUni);
        const nombreKey  = p.nombre.toLowerCase().trim();

        const imgSrc = (p.foto && p.foto.startsWith("http"))
          ? p.foto
          : (p.foto && p.foto.includes("/"))
              ? "/" + p.foto
              : (IMAGENES_PRODUCTO[nombreKey] || `https://placehold.co/200x150?text=${encodeURIComponent(p.nombre)}`);

        const card = document.createElement("div");
        card.className = "Tienda-item";
        card.setAttribute("data-categoria", catSlug);
        card.setAttribute("data-marca", marcSlug);
        card.setAttribute("data-nombre", p.nombre.toLowerCase());
        card.style.transition = "opacity 0.3s ease, transform 0.3s ease";

        card.innerHTML = `
          <span class="badge ${badgeColor}">${(p.categoria || p.nombre).toUpperCase()}</span>
          <img src="${imgSrc}" class="Tienda-img" alt="${p.nombre}"
               onerror="this.src='https://placehold.co/200x150?text=Sin+Imagen'">
          <h3>${p.nombre}</h3>
          <p>${p.descripcion || ""}</p>
          <span class="precio">$${precio.toLocaleString("es-CO")}</span>
          <small class="text-muted d-block mb-1">Stock: ${p.stock || 0} unidades</small>
          <button class="btn btn-primary mt-2 w-100"
            onclick="agregarCarrito(${p.idProducto}, '${p.nombre.replace(/'/g,"\\'")}', ${precio}, '${imgSrc}')">
            Agregar al carrito
          </button>`;

        grid.appendChild(card);
      });

      actualizarContador(productos.length);
    }

    // =============================================
    // FILTROS
    // =============================================
    function inicializarFiltros() {
      const searchInput     = document.querySelector(".search-box input");
      const categoriasLinks = document.querySelectorAll(".filtro-categoria");
      const marcasLinks     = document.querySelectorAll(".filtro-marca");

      searchInput.addEventListener("input", function () {
        filtroActual.busqueda = this.value.toLowerCase().trim();
        aplicarFiltros();
      });

      categoriasLinks.forEach(link => {
        link.addEventListener("click", function (e) {
          e.preventDefault();
          categoriasLinks.forEach(l => l.classList.remove("active"));
          this.classList.add("active");
          filtroActual.categoria = this.getAttribute("href").substring(1);
          aplicarFiltros();
        });
      });

      marcasLinks.forEach(link => {
        link.addEventListener("click", function (e) {
          e.preventDefault();
          marcasLinks.forEach(l => l.classList.remove("active"));
          this.classList.add("active");
          filtroActual.marca = this.getAttribute("href").substring(1);
          aplicarFiltros();
        });
      });
    }

    function aplicarFiltros() {
      const filtrados = todosLosProductos.filter(p => {
        const catSlug  = CATEGORIAS_MAP[p.idCategoria] || "otras";
        const marcSlug = MARCAS_MAP[p.idMarca] || "otras";
        const nombre   = p.nombre.toLowerCase();

        const okCat    = filtroActual.categoria === "todas" || catSlug === filtroActual.categoria;
        const okMarca  = filtroActual.marca === "todas"     || marcSlug === filtroActual.marca;
        const okSearch = filtroActual.busqueda === ""       || nombre.includes(filtroActual.busqueda);

        return okCat && okMarca && okSearch;
      });
      renderizarProductos(filtrados);
    }

    function limpiarFiltros() {
      filtroActual = { categoria: "todas", marca: "todas", busqueda: "" };
      document.querySelector(".search-box input").value = "";
      document.querySelectorAll(".filtro-categoria").forEach(l => l.classList.remove("active"));
      document.querySelectorAll(".filtro-marca").forEach(l => l.classList.remove("active"));
      document.querySelector('.filtro-categoria[href="#todas"]').classList.add("active");
      document.querySelector('.filtro-marca[href="#todas"]').classList.add("active");
      renderizarProductos(todosLosProductos);
    }
    window.limpiarFiltros = limpiarFiltros;

    function actualizarContador(visibles) {
      let contador = document.querySelector(".productos-contador");
      if (!contador) {
        contador = document.createElement("div");
        contador.className = "productos-contador";
        document.querySelector(".Tienda-section h2").insertAdjacentElement("afterend", contador);
      }
      contador.textContent = `Mostrando ${visibles} de ${todosLosProductos.length} productos`;
    }

    // =============================================
    // AGREGAR AL CARRITO
    // =============================================
    async function agregarCarrito(idProducto, nombre, precio, imagen) {
      idProducto = Number(idProducto);

      try {
        const response = await fetch("/backend/verificar_sesion.php");
        const data = await response.json();

        if (!data.sesion_activa) {
          alert("⚠️ Debes iniciar sesión para agregar productos al carrito");
          window.location.href = "/index.php?action=login";
          return;
        }

        let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
        const idx = carrito.findIndex(item => Number(item.idProducto) === idProducto);

        if (idx !== -1) {
          carrito[idx].cantidad = (carrito[idx].cantidad || 1) + 1;
        } else {
          carrito.push({
            idProducto: idProducto,
            producto: nombre,
            precio: parseFloat(precio),
            imagen: imagen,
            cantidad: 1
          });
        }

        localStorage.setItem("carrito", JSON.stringify(carrito));
        alert("✅ Producto agregado al carrito 🛒");

      } catch (error) {
        console.error(error);
        alert("❌ Error al procesar la solicitud.");
      }
    }
    window.agregarCarrito = agregarCarrito;

    // Menú móvil
    document.querySelector(".nav-toggle").addEventListener("click", function () {
      this.classList.toggle("active");
      document.querySelector(".nav-links").classList.toggle("active");
    });

    // Sesión en nav
    const loginLink  = document.getElementById("loginLink");
    const logoutLink = document.getElementById("logoutLink");
    fetch("/backend/verificar_sesion.php")
      .then(r => r.json())
      .then(data => {
        if (data.sesion_activa) {
          if (loginLink)  loginLink.style.display  = "none";
          if (logoutLink) logoutLink.style.display = "block";
        }
      });

    document.getElementById("cerrarSesion")?.addEventListener("click", function(e) {
      e.preventDefault();
      window.location.href = "/index.php?action=logout";
    });

    // Iniciar carga
    cargarProductos();
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>