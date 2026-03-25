<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar Sesión | FERREMARIN</title>

<script src="https://kit.fontawesome.com/c5f2a2d575.js" crossorigin="anonymous"></script>

<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f0f2f8;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .login-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 48px 40px;
    width: 100%;
    max-width: 440px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
  }

  .login-card h2 {
    font-size: 1.6rem;
    font-weight: 700;
    color: #1a1a2e;
    text-align: center;
    margin-bottom: 8px;
  }

  .login-card form {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .login-card input[type="email"],
  .login-card input[type="text"] {
    width: 100%;
    padding: 14px 18px;
    border: none;
    border-radius: 12px;
    background-color: #e8eaf6;
    font-size: 0.95rem;
    color: #333;
    outline: none;
    transition: background 0.2s;
  }

  .login-card input[type="email"]:focus,
  .login-card input[type="text"]:focus { background-color: #d9dbf5; }

  .password-container {
    position: relative;
    width: 100%;
  }

  .password-container input[type="password"],
  .password-container input[type="text"] {
    width: 100%;
    padding: 14px 48px 14px 18px;
    border: none;
    border-radius: 12px;
    background-color: #e8eaf6;
    font-size: 0.95rem;
    color: #333;
    outline: none;
    transition: background 0.2s;
  }

  .password-container input:focus { background-color: #d9dbf5; }

  .toggle-password {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1rem;
    color: #888;
    cursor: pointer;
    transition: color 0.2s;
    user-select: none;
  }

  .toggle-password:hover { color: #6c63ff; }

  .btn-login {
    width: 100%;
    padding: 15px;
    background-color: #8b8fc7;
    color: white;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s, transform 0.1s;
    letter-spacing: 0.5px;
    margin-top: 4px;
  }

  .btn-login:hover { background-color: #6c63ff; transform: translateY(-1px); }
  .btn-login:active { transform: translateY(0); }

  .divisor { width: 100%; border: none; border-top: 1px solid #eee; margin: 0; }

  .link-inferior { text-align: center; font-size: 0.88rem; color: #666; }
  .link-inferior a { color: #6c63ff; font-weight: 600; text-decoration: none; }
  .link-inferior a:hover { text-decoration: underline; }

  @media (max-width: 480px) {
    .login-card { margin: 20px; padding: 36px 24px; }
  }
</style>
</head>

<body>

<div class="login-card">
  <form id="loginForm">

    <h2>¡Bienvenido de nuevo!</h2>

    <input type="email" id="usuario" placeholder="Correo electrónico" required>

    <div class="password-container">
      <input type="password" id="password" placeholder="Contraseña" required>
      <i class="fas fa-eye toggle-password" id="togglePassword"></i>
    </div>

    <button type="submit" class="btn-login">Iniciar sesión</button>

    <p class="link-inferior">
      <a href="index.php?action=recuperar">¿Olvidaste tu contraseña?</a>
    </p>

    <hr class="divisor">

    <p class="link-inferior">
      ¿No tienes una cuenta? <a href="index.php?action=registro">Crear cuenta aquí</a>
    </p>

  </form>
</div>

<script>
// ===== OJO =====
const togglePassword = document.getElementById('togglePassword');
const passwordInput  = document.getElementById('password');

togglePassword.addEventListener('click', function () {
  const isPassword = passwordInput.type === 'password';
  passwordInput.type = isPassword ? 'text' : 'password';
  this.classList.toggle('fa-eye');
  this.classList.toggle('fa-eye-slash');
});

// ===== LOGIN =====
document.getElementById("loginForm").addEventListener("submit", async function (e) {
  e.preventDefault();

  const correo   = document.getElementById("usuario").value.trim();
  const password = document.getElementById("password").value.trim();

  if (!correo || !password) {
    alert("⚠️ Completa todos los campos");
    return;
  }

  try {
    // ✅ CORRECCIÓN: este archivo está en la RAÍZ, así que apunta sin '../'
    const response = await fetch('backend/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ correo, password })
    });

    const data = await response.json();

    if (data.success) {
      alert("✅ Bienvenido " + data.usuario.nombre);

      // rol es número: 2 = admin, 1 = cliente
      if (data.usuario.rol == 2) {
        window.location.href = "index.php?action=admin";
      } else {
        window.location.href = "index.php?action=home";
      }

    } else {
      alert("❌ " + data.message);
      passwordInput.value = "";
      passwordInput.focus();
    }

  } catch (error) {
    alert("❌ Error de conexión con el servidor");
    console.error(error);
  }
});
</script>

</body>
</html>