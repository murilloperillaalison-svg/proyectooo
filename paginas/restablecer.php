<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Restablecer contraseña | FERREMARIN</title>
<script src="https://kit.fontawesome.com/c5f2a2d575.js" crossorigin="anonymous"></script>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    min-height: 100vh; display: flex; align-items: center; justify-content: center;
    background-color: #f0f2f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px 16px;
  }
  .login-card {
    background: #ffffff; border-radius: 24px; padding: 48px 40px; width: 100%; max-width: 440px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.08); display: flex; flex-direction: column; align-items: center; gap: 20px;
  }
  .login-card h2 { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; text-align: center; }
  .login-card form { width: 100%; display: flex; flex-direction: column; gap: 16px; }
  #mensajeEstado {
    width: 100%; font-size: 0.88rem; font-weight: 500; padding: 10px 14px;
    border-radius: 10px; text-align: center; display: none;
  }
  #mensajeEstado.success { display: block; background-color: #d4f5e2; color: #155724; border: 1px solid #b2dfcc; }
  #mensajeEstado.error   { display: block; background-color: #fde8e8; color: #721c24; border: 1px solid #f5c6cb; }
  .password-container { position: relative; width: 100%; }
  .password-container input {
    width: 100%; padding: 14px 48px 14px 18px; border: none; border-radius: 12px;
    background-color: #e8eaf6; font-size: 0.95rem; color: #333; outline: none; transition: background 0.2s;
  }
  .password-container input:focus { background-color: #d9dbf5; }
  .password-container input.match    { border: 2px solid #28a745; }
  .password-container input.no-match { border: 2px solid #dc3545; }
  .toggle-password {
    position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
    font-size: 1rem; color: #888; cursor: pointer; transition: color 0.2s; user-select: none;
  }
  .toggle-password:hover { color: #6c63ff; }
  .btn-login {
    width: 100%; padding: 15px; background-color: #8b8fc7; color: white; border: none;
    border-radius: 50px; font-size: 1rem; font-weight: 600; cursor: pointer;
    transition: background 0.3s, transform 0.1s; letter-spacing: 0.5px; margin-top: 4px;
  }
  .btn-login:hover    { background-color: #6c63ff; transform: translateY(-1px); }
  .btn-login:disabled { background-color: #b0b3d9; cursor: not-allowed; transform: none; }
  .divisor { width: 100%; border: none; border-top: 1px solid #eee; margin: 0; }
  .link-inferior { text-align: center; font-size: 0.88rem; color: #666; }
  .link-inferior a { color: #6c63ff; font-weight: 600; text-decoration: none; }
  .link-inferior a:hover { text-decoration: underline; }
  @media (max-width: 480px) { .login-card { padding: 36px 24px; } }
</style>
</head>
<body>
<div class="login-card">
  <form id="restablecerForm">
    <h2>Restablecer contraseña</h2>
    <div id="mensajeEstado"></div>
    <div id="formularioContrasena" style="display:none; flex-direction:column; gap:16px;">
      <div class="password-container">
        <input type="password" id="nuevaContrasena" placeholder="Nueva contraseña" required>
        <i class="fas fa-eye toggle-password" id="toggleNueva"></i>
      </div>
      <div class="password-container">
        <input type="password" id="confirmarContrasena" placeholder="Confirmar contraseña" required>
        <i class="fas fa-eye toggle-password" id="toggleConfirmar"></i>
      </div>
      <button type="submit" class="btn-login">Cambiar contraseña</button>
    </div>
    <hr class="divisor">
    <p class="link-inferior">
      <a href="index.php?action=login">← Volver al inicio de sesión</a>
    </p>
  </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", async () => {
  const form               = document.getElementById("restablecerForm");
  const mensaje            = document.getElementById("mensajeEstado");
  const contenedorPassword = document.getElementById("formularioContrasena");
  const inputPassword      = document.getElementById("nuevaContrasena");
  const inputConfirmar     = document.getElementById("confirmarContrasena");

  document.getElementById("toggleNueva").addEventListener('click', function () {
    inputPassword.type = inputPassword.type === 'password' ? 'text' : 'password';
    this.classList.toggle('fa-eye'); this.classList.toggle('fa-eye-slash');
  });

  document.getElementById("toggleConfirmar").addEventListener('click', function () {
    inputConfirmar.type = inputConfirmar.type === 'password' ? 'text' : 'password';
    this.classList.toggle('fa-eye'); this.classList.toggle('fa-eye-slash');
  });

  inputConfirmar.addEventListener('input', function () {
    this.classList.remove('match', 'no-match');
    if (this.value.length > 0)
      this.classList.add(this.value === inputPassword.value ? 'match' : 'no-match');
  });

  const params = new URLSearchParams(window.location.search);
  const token  = params.get("token");

  if (!token) {
    mensaje.className   = "error";
    mensaje.textContent = "❌ Enlace inválido. Solicita un nuevo enlace.";
    mensaje.style.display = "block";
    return;
  }

  try {
    const res  = await fetch('/backend/verificar_token.php?token=' + token);
    const data = await res.json();

    if (!data.success) {
      mensaje.className   = "error";
      mensaje.textContent = "❌ El enlace es inválido o ha expirado.";
      mensaje.style.display = "block";
      return;
    }

    mensaje.className   = "success";
    mensaje.textContent = "✅ Enlace válido. Ingresa tu nueva contraseña.";
    mensaje.style.display = "block";
    contenedorPassword.style.display = "flex";

  } catch (err) {
    mensaje.className   = "error";
    mensaje.textContent = "❌ Error al validar el enlace.";
    mensaje.style.display = "block";
    console.error(err);
    return;
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const pass    = inputPassword.value.trim();
    const confirm = inputConfirmar.value.trim();
    const btn     = e.target.querySelector('.btn-login');

    if (pass !== confirm) { alert("❌ Las contraseñas no coinciden"); return; }
    if (pass.length < 6)  { alert("❌ Mínimo 6 caracteres"); return; }

    const textoOriginal = btn.textContent;
    btn.textContent = 'Cambiando...';
    btn.disabled    = true;

    try {
      const r      = await fetch('/backend/cambiar_password.php', {
        method:  "POST",
        headers: { "Content-Type": "application/json" },
        body:    JSON.stringify({ token, password: pass })
      });
      const result = await r.json();

      if (result.success) {
        alert("✅ Contraseña cambiada. Inicia sesión.");
        window.location.href = "index.php?action=login";
      } else {
        alert("❌ " + (result.message || "Error al cambiar la contraseña"));
      }
    } catch (error) {
      alert("❌ Error al conectar con el servidor");
    } finally {
      btn.textContent = textoOriginal;
      btn.disabled    = false;
    }
  });
});
</script>
</body>
</html>