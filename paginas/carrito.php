<?php
$baseUrl = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito | FERREMARIN</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/c5f2a2d575.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="/estilos/base.css">
  <style>
    body { background: #f5f5f5; }
    .carrito-wrapper { max-width: 750px; margin: 40px auto; padding: 0 20px; }
    .carrito-titulo { font-size: 2rem; font-weight: 700; margin-bottom: 25px; color: #222; }
    .carrito-item { background: #fff; border-radius: 12px; padding: 18px; margin-bottom: 16px; display: flex; align-items: center; gap: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
    .carrito-item img { width: 85px; height: 85px; object-fit: contain; border-radius: 8px; background: #f9f9f9; padding: 5px; }
    .carrito-item-info { flex: 1; }
    .carrito-item-info h4 { margin: 0 0 5px; font-size: 1.05rem; font-weight: 600; }
    .carrito-item-info .precio { color: #1a73e8; font-weight: 700; font-size: 1.1rem; }
    .carrito-item-info .cantidad { color: #666; font-size: 0.9rem; margin-top: 3px; }
    .btn-eliminar { background: none; border: none; color: #e53935; font-size: 1.3rem; cursor: pointer; padding: 5px 10px; border-radius: 8px; transition: background 0.2s; }
    .btn-eliminar:hover { background: #fdecea; }
    .carrito-resumen { background: #fff; border-radius: 12px; padding: 22px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); margin-top: 10px; }
    .carrito-resumen .total { font-size: 1.5rem; font-weight: 700; color: #222; margin-bottom: 18px; }
    .carrito-acciones { display: flex; gap: 12px; flex-wrap: wrap; }
    .carrito-vacio { text-align: center; padding: 60px 20px; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
    .carrito-vacio i { font-size: 4rem; color: #ccc; margin-bottom: 15px; }
    .carrito-vacio h3 { color: #555; }
    .carrito-vacio p  { color: #999; }

    /* MODAL */
    dialog { border: none; border-radius: 20px; padding: 0; width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden; }
    dialog::backdrop { background: rgba(0,0,0,0.55); }
    .btn-cerrar { position: absolute; top: 14px; right: 16px; background: rgba(0,0,0,0.08); border: none; width: 32px; height: 32px; border-radius: 50%; font-size: 16px; cursor: pointer; color: #555; display: flex; align-items: center; justify-content: center; }
    .paso-nequi { padding: 28px; text-align: center; position: relative; }
    .nequi-header { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 20px; }
    .nequi-header h3 { font-size: 1.2rem; font-weight: 700; margin: 0; color: #1a1a1a; }
    .qr-box { background: white; border: 3px solid #1a1a1a; border-radius: 14px; padding: 12px; width: 200px; margin: 0 auto 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
    .qr-box img { width: 100%; border-radius: 6px; }
    .nequi-instruccion { background: #fffbeb; border: 1px solid #fcd34d; border-radius: 10px; padding: 12px 16px; font-size: 13px; color: #78350f; text-align: left; margin-bottom: 18px; }
    .nequi-instruccion strong { color: #92400e; }
    .total-nequi { font-size: 1.4rem; font-weight: 800; color: #1a1a1a; margin-bottom: 20px; }
    .btn-confirmar-nequi { width: 100%; padding: 15px; background: #FFD700; color: #1a1a1a; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .btn-confirmar-nequi:hover { background: #f5c800; }
    .btn-confirmar-nequi:disabled { opacity: 0.6; cursor: not-allowed; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .spinner { display: inline-block; width: 16px; height: 16px; border: 3px solid rgba(0,0,0,0.2); border-top-color: #1a1a1a; border-radius: 50%; animation: spin 0.8s linear infinite; }

    /* ALERTA sesión */
    .alerta-sesion { background: #fff3cd; border: 1px solid #ffc107; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; color: #856404; font-size: 0.95rem; display: none; }
    .alerta-sesion a { color: #856404; font-weight: 700; text-decoration: underline; }
  </style>
</head>
<body>

<!-- MODAL NEQUI -->
<dialog id="modalPago">
  <div class="paso-nequi">
    <button class="btn-cerrar" onclick="document.getElementById('modalPago').close()">✕</button>
    <div class="nequi-header">
      <span style="font-size:26px">📱</span>
      <h3>Pagar con Nequi</h3>
    </div>
    <div class="qr-box">
      <img src="/imag/qr-nequi.png" alt="QR Nequi - Alison Murillo">
    </div>
    <div class="total-nequi" id="qr-total"></div>
    <div class="nequi-instruccion">
      📱 Abre <strong>Nequi</strong> → <strong>Cobrar o Pagar</strong> → <strong>Código QR</strong> y apunta la cámara al código de arriba.
    </div>
    <button class="btn-confirmar-nequi" id="btnConfirmar" onclick="confirmarPago()">
      ✅ Ya pagué, confirmar pedido
    </button>
  </div>
</dialog>

<!-- CARRITO -->
<div class="carrito-wrapper">
  <h2 class="carrito-titulo">🛒 Carrito de Compras</h2>

  <!-- Alerta si no está logueado -->
  <div class="alerta-sesion" id="alertaSesion">
    ⚠️ Debes <a href="/index.php?action=login">iniciar sesión</a> antes de pagar.
  </div>

  <div id="carrito-vacio" style="display:none;">
    <div class="carrito-vacio">
      <i class="fas fa-shopping-cart"></i>
      <h3>Tu carrito está vacío</h3>
      <p>Agrega productos para comenzar</p>
      <a href="/paginas/producto.php" class="btn btn-primary mt-3">
        <i class="fas fa-arrow-left me-2"></i>Ver Productos
      </a>
    </div>
  </div>

  <div id="carrito-contenido" style="display:none;">
    <div id="lista-carrito"></div>
    <div class="carrito-resumen">
      <div class="total" id="total"></div>
      <div class="carrito-acciones">
        <a href="/paginas/producto.php" class="btn btn-outline-secondary">
          <i class="fas fa-arrow-left me-2"></i>Seguir comprando
        </a>
        <button onclick="vaciarCarrito()" class="btn btn-outline-danger">
          <i class="fas fa-trash me-2"></i>Vaciar carrito
        </button>
        <button onclick="abrirPago()" class="btn btn-primary flex-grow-1">
          <i class="fas fa-credit-card me-2"></i>Pagar ahora
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  const BASE_URL = '';

  let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
  let totalCompra = 0;

  if (carrito.length === 0) {
    document.getElementById("carrito-vacio").style.display = "block";
  } else {
    document.getElementById("carrito-contenido").style.display = "block";
    mostrarCarrito();
  }

  function mostrarCarrito() {
    const lista = document.getElementById("lista-carrito");
    lista.innerHTML = "";
    totalCompra = 0;
    carrito.forEach((item, index) => {
      const precio   = parseFloat(item.precio);
      const cantidad = parseInt(item.cantidad);
      totalCompra += precio * cantidad;
      lista.innerHTML += `
        <div class="carrito-item">
          <img src="${item.imagen}" alt="${item.producto}" onerror="this.src='https://placehold.co/85x85?text=Sin+Imagen'">
          <div class="carrito-item-info">
            <h4>${item.producto}</h4>
            <div class="precio">$${precio.toLocaleString("es-CO")}</div>
            <div class="cantidad">Cantidad: ${cantidad}</div>
            <div style="font-size:0.85rem;color:#888;">Subtotal: $${(precio*cantidad).toLocaleString("es-CO")}</div>
          </div>
          <button class="btn-eliminar" onclick="eliminar(${index})"><i class="fas fa-times-circle"></i></button>
        </div>`;
    });
    document.getElementById("total").innerText = "Total: $" + totalCompra.toLocaleString("es-CO");
  }

  function eliminar(index) {
    carrito.splice(index, 1);
    localStorage.setItem("carrito", JSON.stringify(carrito));
    location.reload();
  }

  function vaciarCarrito() {
    if (confirm("¿Seguro que quieres vaciar el carrito?")) {
      localStorage.removeItem("carrito");
      location.reload();
    }
  }

  function abrirPago() {
    if (carrito.length === 0) { alert("El carrito está vacío"); return; }
    const totalFormato = "$" + totalCompra.toLocaleString("es-CO");
    document.getElementById("qr-total").textContent = "Total a pagar: " + totalFormato;
    document.getElementById("modalPago").showModal();
  }

  async function confirmarPago() {
    const btn = document.getElementById("btnConfirmar");
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Procesando...';

    try {
      const resp = await fetch("/index.php?action=procesarCompra", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ carrito: carrito, metodoPago: "Nequi QR" })
      });

      const texto = await resp.text();
      let data;
      try {
        data = JSON.parse(texto);
      } catch(e) {
        alert("Error del servidor: " + texto.substring(0, 300));
        btn.disabled = false;
        btn.innerHTML = '✅ Ya pagué, confirmar pedido';
        return;
      }

      if (data.success) {
        localStorage.removeItem("carrito");
        window.location.href = "/index.php?action=comprobante&idFactura=" + data.idFactura + "&metodo=Nequi%20QR";
      } else {
        if (data.message === "Usuario no autenticado") {
          document.getElementById("modalPago").close();
          document.getElementById("alertaSesion").style.display = "block";
          window.scrollTo(0, 0);
        } else {
          alert("Error: " + (data.message || "No se pudo procesar"));
        }
        btn.disabled = false;
        btn.innerHTML = '✅ Ya pagué, confirmar pedido';
      }
    } catch(e) {
      alert("Error de conexión: " + e.message);
      btn.disabled = false;
      btn.innerHTML = '✅ Ya pagué, confirmar pedido';
    }
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>