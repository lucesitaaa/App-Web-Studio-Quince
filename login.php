<?php
include 'config.php';
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background-image: url('FONDOREGISTRO.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Estilos del Header */
    header {
      background-color: rgba(0, 0, 0, 0.7);
      padding: 15px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .logo img {
      height: 50px;
      width: auto;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 30px;
      margin: 0;
      padding: 0;
    }

    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    nav ul li a:hover {
      color: #667eea;
    }

    /* Contenedor principal para centrar el login */
    .main-content {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding-top: 80px;
    }

    .login-container {
      background-color: #fff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 360px;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 25px;
    }

    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      background-color: #0099ff;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    .login-container button:hover {
      background-color: #007acc;
    }

    .login-container p {
      margin-top: 15px;
      font-size: 0.9em;
    }

    .login-container a {
      color: #007acc;
      text-decoration: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
      header {
        padding: 15px 20px;
        flex-direction: column;
        gap: 15px;
      }

      nav ul {
        gap: 15px;
        font-size: 14px;
      }

      .logo img {
        height: 40px;
      }
    }


    
  </style>
</head>
<body>
  
  <header>
    <div class="logo">
      <a href="index.php">
        <img src="studio_quince_white.png" alt="Studio Quince Logo">
      </a>
    </div>
  </header>

  <!-- Contenedor principal -->
  <div class="main-content">
    <div class="login-container">
      <h2>Iniciar Sesión</h2>
      <form>
        <input type="text" placeholder="Nombre de Usuario" required>
        <input type="password" placeholder="Contraseña" required>
        <button type="submit">Iniciar Sesión</button>
      </form>
      <p>¿No tienes cuenta? <a href="registro.html">Regístrate aquí</a></p>
    </div>
  </div>
</body>
</html>


<!--
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background: url('FONDO REGISTRO.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

     header {
  background-color: rgba(0, 0, 0, 0.7); 
  padding: 10px 20px;
  display: flex;
  align-items: center;
  justify-content: flex-start;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 400px;
  margin-left: 20px;  
  margin-top: 5px;    
}

.logo {
  height: 40px;
  cursor: pointer;
}

.servicios-text {
  color: #f0e6e6;
  font-size: 2rem;
  font-weight: 600;
  letter-spacing: 3px;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
  margin: 0;
}
    .logo img {
      height: 40px;
      cursor: pointer;
       margin-left: 149px;
    }

    main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    .login-container {
      background-color: rgba(255, 255, 255, 0.6);
      backdrop-filter: blur(10px);
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 360px;
      text-align: center;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .login-container h2 {
      margin-bottom: 25px;
      color: #333;
      font-weight: 600;
    }

    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid rgba(204, 204, 204, 0.4);
      background-color: rgba(255, 255, 255, 0.5);
      transition: all 0.3s ease;
      color: #333;
    }

    .login-container input:focus {
      outline: none;
      border-color: rgba(0, 153, 255, 0.7);
      background-color: rgba(255, 255, 255, 0.7);
      box-shadow: 0 0 5px rgba(0, 153, 255, 0.3);
    }

    .login-container input::placeholder {
      color: rgba(102, 102, 102, 0.8);
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      background-color: #0099ff;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .login-container button:hover {
      background-color: #cc0099;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(204, 0, 153, 0.4);
    }

    .login-container p {
      margin-top: 15px;
      font-size: 0.9em;
      color: #555;
    }

    .login-container a {
      color: #007acc;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .login-container a:hover {
      color: #0099ff;
      text-decoration: underline;
    }

    .alert {
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      font-size: 0.9em;
    }

    .alert-error {
      background-color: rgba(248, 215, 218, 0.9);
      color: #721c24;
      border: 1px solid rgba(245, 198, 203, 0.9);
    }

    .alert-success {
      background-color: rgba(212, 237, 218, 0.9);
      color: #155724;
      border: 1px solid rgba(195, 230, 203, 0.9);
    }

   footer {
  background-color: rgba(0, 0, 0, 0.7); 
  color: white;
  text-align: center;
  padding: 20px;
  display: flex;
  justify-content: center;
}

.footer-content {
  display: flex;
  gap: 40px;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
}

.footer-content h4 {
  margin: 0;
  font-size: 1.1em;
}

.footer-content p {
  margin: 5px 0;
  font-size: 0.95em;
}
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <a href="index.html">
        <img src="studio_quince_white.png" alt="Logo">
      </a>
    </div>
  </header>

  <main>
    <div class="login-container">
      <h2>Iniciar Sesión</h2>
      
      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
          <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
      <?php endif; ?>
      
      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
          <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
      <?php endif; ?>
      
      <form action="login_process.php" method="POST">
        <input type="text" name="usuario" placeholder="Nombre de Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Iniciar Sesión</button>
      </form>
      <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
  </main>

 <footer>
  <div class="footer-content">
    <h4>Contáctanos</h4>
    <p>Teléfono: 899564742</p>
    <p>Instagram</p>
    <p>WhatsApp</p>
    <p>Facebook</p>
  </div>
</footer>

</body>
</html>

-->