<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro | FERREMARIN</title>
<script src="https://kit.fontawesome.com/c5f2a2d575.js" crossorigin="anonymous"></script>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    min-height: 100vh; display: flex; align-items: center; justify-content: center;
    background-color: #f0f2f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 30px 16px;
  }
  .login-card {
    background: #ffffff; border-radius: 24px; padding: 40px; width: 100%; max-width: 480px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.08); display: flex; flex-direction: column; gap: 14px;
  }
  .login-card h2 { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; text-align: center; margin-bottom: 4px; }
  label { font-size: 0.82rem; font-weight: 600; color: #555; display: block; margin-bottom: 4px; }
  input[type="text"], input[type="email"], input[type="tel"], input[type="password"], select {
    width: 100%; padding: 13px 18px; border: none; border-radius: 12px; background-color: #e8eaf6;
    font-size: 0.92rem; color: #333; outline: none; transition: background 0.2s; appearance: none; -webkit-appearance: none;
  }
  input:focus, select:focus { background-color: #d9dbf5; }
  select {
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23888' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 16px center; padding-right: 40px;
  }
  .password-container { position: relative; width: 100%; }
  .password-container input { padding-right: 48px !important; }
  .toggle-password {
    position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
    font-size: 1rem; color: #888; cursor: pointer; transition: color 0.2s; user-select: none;
  }
  .toggle-password:hover { color: #6c63ff; }
  .password-strength { height: 4px; border-radius: 2px; background-color: #e0e0e0; transition: all 0.3s ease; }
  .password-strength.weak   { background-color: #dc3545; width: 33%; }
  .password-strength.medium { background-color: #ffc107; width: 66%; }
  .password-strength.strong { background-color: #28a745; width: 100%; }
  .strength-text { font-size: 11px; font-weight: 500; min-height: 14px; }
  .small-hint    { font-size: 11px; color: #999; }
  .btn-login {
    width: 100%; padding: 15px; background-color: #8b8fc7; color: white; border: none;
    border-radius: 50px; font-size: 1rem; font-weight: 600; cursor: pointer;
    transition: background 0.3s, transform 0.1s; letter-spacing: 0.5px; margin-top: 6px;
  }
  .btn-login:hover    { background-color: #6c63ff; transform: translateY(-1px); }
  .btn-login:disabled { background-color: #b0b3d9; cursor: not-allowed; transform: none; }
  .divisor { width: 100%; border: none; border-top: 1px solid #eee; margin: 0; }
  .link-inferior { text-align: center; font-size: 0.88rem; color: #666; }
  .link-inferior a { color: #6c63ff; font-weight: 600; text-decoration: none; }
  .link-inferior a:hover { text-decoration: underline; }
  @media (max-width: 480px) { .login-card { padding: 32px 20px; } }
</style>
</head>
<body>
<div class="login-card">
  <h2>Registro de Usuario</h2>
  <form id="registerForm" style="display:flex; flex-direction:column; gap:12px;">
    <div>
      <label for="tipo_doc">Tipo de documento</label>
      <select id="tipo_doc" name="tipo_doc" required>
        <option value="">Seleccione...</option>
        <option value="CC">Cédula de ciudadanía</option>
        <option value="TI">Tarjeta de identidad</option>
        <option value="CE">Cédula de extranjería</option>
        <option value="PAS">Pasaporte</option>
      </select>
    </div>
    <div>
      <label for="num_doc">Número de documento</label>
      <input type="text" id="num_doc" name="num_doc" placeholder="Ingrese su número de documento" required>
    </div>
    <div>
      <label for="nombre">Nombre completo</label>
      <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre completo" required>
    </div>
    <div>
      <label for="telefono">Teléfono</label>
      <input type="tel" id="telefono" name="telefono" placeholder="Ingrese su teléfono" required>
    </div>
    <div>
      <label for="direccion">Dirección</label>
      <input type="text" id="direccion" name="direccion" placeholder="Ingrese su dirección" required>
    </div>
    <div>
      <label for="correo">Correo electrónico</label>
      <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
    </div>
    <div>
      <label for="password">Contraseña</label>
      <div class="password-container">
        <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres" minlength="6" required>
        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
      </div>
    </div>
    <div class="password-strength" id="passwordStrength"></div>
    <p class="strength-text" id="strengthText"></p>
    <p class="small-hint">La contraseña debe tener al menos 6 caracteres.</p>
    <button type="submit" class="btn-login">Registrarse</button>
    <hr class="divisor">
    <p class="link-inferior">
      ¿Ya tienes una cuenta? <a href="index.php?action=login">Inicia sesión</a>
    </p>
  </form>
</div>

<script>
const togglePassword   = document.getElementById('togglePassword');
const passwordInput    = document.getElementById('password');
const passwordStrength = document.getElementById('passwordStrength');
const strengthText     = document.getElementById('strengthText');

togglePassword.addEventListener('click', function () {
  const isPass = passwordInput.type === 'password';
  passwordInput.type = isPass ? 'text' : 'password';
  this.classList.toggle('fa-eye');
  this.classList.toggle('fa-eye-slash');
});

passwordInput.addEventListener('input', function () {
  const val = this.value;
  passwordStrength.classList.remove('weak', 'medium', 'strong');
  if (!val) { strengthText.textContent = ''; return; }
  let score = 0;
  if (val.length >= 6) score++;
  if (val.length >= 8) score++;
  if (/\d/.test(val))  score++;
  if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
  if (/[!@#$%^&*(),.?":{}|<>]/.test(val)) score++;
  if (score <= 2) {
    passwordStrength.classList.add('weak');
    strengthText.textContent = '⚠️ Contraseña débil';
    strengthText.style.color = '#dc3545';
  } else if (score <= 4) {
    passwordStrength.classList.add('medium');
    strengthText.textContent = '✓ Contraseña media';
    strengthText.style.color = '#ffc107';
  } else {
    passwordStrength.classList.add('strong');
    strengthText.textContent = '✅ Contraseña fuerte';
    strengthText.style.color = '#28a745';
  }
});

document.getElementById('num_doc').addEventListener('input', function () {
  this.value = this.value.replace(/[^0-9]/g, '');
});
document.getElementById('telefono').addEventListener('input', function () {
  this.value = this.value.replace(/[^0-9]/g, '');
});

document.getElementById("registerForm").addEventListener("submit", async function (e) {
  e.preventDefault();
  const tipoDoc   = document.getElementById("tipo_doc").value;
  const numDoc    = document.getElementById("num_doc").value.trim();
  const nombre    = document.getElementById("nombre").value.trim();
  const telefono  = document.getElementById("telefono").value.trim();
  const direccion = document.getElementById("direccion").value.trim();
  const correo    = document.getElementById("correo").value.trim();
  const password  = document.getElementById("password").value.trim();
  const btn       = e.target.querySelector('button[type="submit"]');

  if (!tipoDoc)            return alert("⚠️ Selecciona un tipo de documento");
  if (numDoc.length < 5)   return alert("⚠️ El número de documento debe tener al menos 5 caracteres");
  if (nombre.length < 3)   return alert("⚠️ El nombre debe tener al menos 3 caracteres");
  if (telefono.length < 7) return alert("⚠️ El teléfono debe tener al menos 7 dígitos");
  if (password.length < 6) return alert("⚠️ La contraseña debe tener al menos 6 caracteres");
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) return alert("⚠️ Ingresa un correo válido");

  const textoOriginal = btn.textContent;
  btn.textContent = 'Registrando...';
  btn.disabled = true;

  try {
    const response = await fetch('/backend/registro.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ tipo_doc: tipoDoc, num_doc: numDoc, nombre, telefono, direccion, correo, password })
    });

    const data = await response.json();

    if (data.success) {
      alert("✅ Registro exitoso. Ahora puedes iniciar sesión.");
      document.getElementById("registerForm").reset();
      passwordStrength.className = 'password-strength';
      strengthText.textContent   = '';
      window.location.href = "index.php?action=login";
    } else {
      if (data.message && data.message.includes("Duplicate entry")) {
        alert("❌ Este número de documento ya está registrado. Intenta iniciar sesión.");
      } else {
        alert("❌ " + (data.message || "Error al registrar. Intenta de nuevo."));
      }
    }
  } catch (error) {
    console.error(error);
    alert("❌ Error al conectar con el servidor.");
  } finally {
    btn.textContent = textoOriginal;
    btn.disabled    = false;
  }
});

window.addEventListener('load', () => document.getElementById('tipo_doc').focus());
</script>
</body>
</html>