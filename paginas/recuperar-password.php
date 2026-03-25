<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recuperar contraseña | FERREMARIN</title>
<script src="https://kit.fontawesome.com/c5f2a2d575.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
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
  .login-card p.subtitulo { font-size: 0.9rem; color: #777; text-align: center; margin-top: -8px; }
  .login-card form { width: 100%; display: flex; flex-direction: column; gap: 16px; }
  #mensajeEstado {
    width: 100%; font-size: 0.88rem; font-weight: 500; padding: 10px 14px;
    border-radius: 10px; text-align: center; display: none;
  }
  #mensajeEstado.success { display: block; background-color: #d4f5e2; color: #155724; border: 1px solid #b2dfcc; }
  #mensajeEstado.error   { display: block; background-color: #fde8e8; color: #721c24; border: 1px solid #f5c6cb; }
  .login-card input[type="email"] {
    width: 100%; padding: 14px 18px; border: none; border-radius: 12px;
    background-color: #e8eaf6; font-size: 0.95rem; color: #333; outline: none; transition: background 0.2s;
  }
  .login-card input:focus { background-color: #d9dbf5; }
  .btn-login {
    width: 100%; padding: 15px; background-color: #8b8fc7; color: white; border: none;
    border-radius: 50px; font-size: 1rem; font-weight: 600; cursor: pointer;
    transition: background 0.3s, transform 0.1s; letter-spacing: 0.5px;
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
  <form id="recuperarForm">
    <h2>Recuperar contraseña</h2>
    <p class="subtitulo">Te enviaremos un enlace para restablecer tu contraseña.</p>

    <div id="mensajeEstado"></div>

    <input type="email" id="correo" placeholder="Ingresa tu correo electrónico" required>

    <button type="submit" class="btn-login">Enviar enlace</button>

    <hr class="divisor">

    <p class="link-inferior">
      <a href="index.php?action=login">← Volver al inicio de sesión</a>
    </p>
  </form>
</div>

<script>
// ✅ Inicializar EmailJS
emailjs.init("Fsf8YOqvSDELOpKLP");

const mensaje = document.getElementById("mensajeEstado");

document.getElementById("recuperarForm").addEventListener("submit", async function (e) {
  e.preventDefault();

  const correo = document.getElementById("correo").value.trim();
  const btn    = e.target.querySelector('.btn-login');

  if (!correo) return alert("⚠️ Ingresa tu correo electrónico");

  const textoOriginal   = btn.textContent;
  btn.textContent       = 'Enviando...';
  btn.disabled          = true;
  mensaje.className     = '';
  mensaje.style.display = 'none';

  try {
    // 1. Verificar correo en BD y obtener token
    const response = await fetch('backend/recuperar_password.php', {
      method:  'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify({ correo })
    });

    const data = await response.json();

    if (!data.success) {
      mensaje.className   = 'error';
      mensaje.textContent = '❌ ' + (data.message || 'No se encontró ese correo.');
      return;
    }

    // 2. Construir enlace con el token
    const enlace = `https://ferremarin.adso.fun/index.php?action=restablecer&token=${data.token}`;

    // 3. Enviar correo con EmailJS usando {{email}} y {{link}} del template
    await emailjs.send("service_b1pj0fv", "template_xb9zl7s", {
      email: correo,
      link:  enlace
    });

    mensaje.className   = 'success';
    mensaje.textContent = '✅ Correo enviado. Revisa tu bandeja de entrada.';

  } catch (error) {
    console.error("Error:", error);
    mensaje.className   = 'error';
    mensaje.textContent = '❌ Error al enviar el correo. Intenta de nuevo.';
  } finally {
    btn.textContent = textoOriginal;
    btn.disabled    = false;
  }
});
</script>

</body>
</html>