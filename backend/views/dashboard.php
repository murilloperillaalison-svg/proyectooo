<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="css/Dashboard.css">

</head>

<body>

  <div class="center-wrapper">
    <div class="wrapper-box">

      <!-- LOGO + TÍTULO -->
      <div class="dashboard-header">
        <img src="img/logo.png" alt="Logo" class="dashboard-logo">
        <h1 class="dashboard-title">FERREMARÍN</h1>
      </div>

      <!-- BOTONES AGRUPADOS -->
      <div class="button-column">

        <!-- === USUARIO === -->
        <button class="btn-dashboard" data-bs-toggle="collapse" data-bs-target="#usuarioMenu">
          <i class="bi bi-person-fill"></i>
          <span>Usuario</span>
        </button>

        <div id="usuarioMenu" class="collapse">

          <form action="index.php" method="get">
            <button type="submit" name="action" value="insertuser" class="btn-dashboard sub-btn">
              <i class="bi bi-person-plus-fill"></i>
              <span>Insertar Usuario</span>
            </button>
          </form>

          <form action="index.php" method="get" style="margin-top:8px;">
            <button type="submit" name="action" value="listusuario" class="btn-dashboard sub-btn">
              <i class="bi bi-list-ul"></i>
              <span>Ver Usuarios</span>
            </button>
          </form>

          <form action="index.php" method="get" style="margin-top:8px;">
    <button type="submit" name="action" value="deleteusuario" class="btn-dashboard sub-btn">
        <i class="bi bi-trash-fill"></i>
        <span>Eliminar Usuario</span>
    </button>
</form>


        </div>


        <!-- === PRODUCTO === -->
        <button class="btn-dashboard" data-bs-toggle="collapse" data-bs-target="#productoMenu">
          <i class="bi bi-box-seam"></i>
          <span>Producto</span>
        </button>

        <div id="productoMenu" class="collapse">

          <form action="index.php" method="get">
            <button type="submit" name="action" value="insertproducto" class="btn-dashboard sub-btn">
              <i class="bi bi-box-seam"></i>
              <span>Insertar Producto</span>
            </button>
          </form>

          <form action="index.php" method="get" style="margin-top:8px;">
            <button type="submit" name="action" value="listproducto" class="btn-dashboard sub-btn">
              <i class="bi bi-list-ul"></i>
              <span>Ver Productos</span>
            </button>
          </form>

 
  
       <form action="index.php" method="get" style="margin-top:8px;"> 
       <button type="submit" name="action" value="deleteproducto" class="btn-dashboard sub-btn">
        <i class="bi bi-trash-fill"></i>
        <span>Eliminar Producto</span>
       </button>
       </form>

        </div>

      

        <button class="btn-dashboard" data-bs-toggle="collapse" data-bs-target="#cargoMenu">
    <i class="bi bi-briefcase-fill"></i>
    <span>Cargo</span>
</button>

<div id="cargoMenu" class="collapse">

    <form action="index.php" method="get">
        <button type="submit" name="action" value="insertcargo" class="btn-dashboard sub-btn">
            <i class="bi bi-plus-circle-fill"></i>
            <span>Insertar Cargo</span>
        </button>
    </form>

    <form action="index.php" method="get" style="margin-top:8px;">
        <button type="submit" name="action" value="listcargo" class="btn-dashboard sub-btn">
            <i class="bi bi-list-ul"></i>
            <span>Ver Cargos</span>
        </button>
    </form>

</div>



        <!-- === CATEGORÍA (NUEVA SECCIÓN) === -->
        <button class="btn-dashboard" data-bs-toggle="collapse" data-bs-target="#categoriaMenu">
          <i class="bi bi-tags-fill"></i>
          <span>Categoría</span>
        </button>

        <div id="categoriaMenu" class="collapse">

          <form action="index.php" method="get">
            <button type="submit" name="action" value="insertcategoria" class="btn-dashboard sub-btn">
              <i class="bi bi-plus-circle-fill"></i>
              <span>Insertar Categoría</span>
            </button>
          </form>

          <form action="index.php" method="get" style="margin-top:8px;">
            <button type="submit" name="action" value="listcategoria" class="btn-dashboard sub-btn">
              <i class="bi bi-list-ul"></i>
              <span>Ver Categorías</span>
            </button>
          </form>

        </div>

      </div>

    </div>

  
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
