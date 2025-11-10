<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="estilos.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet"/>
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

    .logo img {
      height: 40px;
      cursor: pointer;
    }

    .register-container {
      background-color: rgba(255, 255, 255, 0.6);
      backdrop-filter: blur(10px);
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 380px;
      text-align: center;
      border: 1px solid rgba(255, 255, 255, 0.2);
      margin: auto;
      margin-top: 100px;
    }

    .register-container h2 {
      margin-bottom: 25px;
      color: #333;
      font-weight: 600;
    }

    .register-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid rgba(204, 204, 204, 0.4);
      background-color: rgba(255, 255, 255, 0.5);
      transition: all 0.3s ease;
      color: #333;
    }

    .register-container input:focus {
      outline: none;
      border-color: rgba(0, 153, 255, 0.7);
      background-color: rgba(255, 255, 255, 0.7);
      box-shadow: 0 0 5px rgba(0, 153, 255, 0.3);
    }

    .register-container input::placeholder {
      color: rgba(102, 102, 102, 0.8);
    }

    .register-container button {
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

    .register-container button:hover {
      background-color: #cc0099;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(204, 0, 153, 0.4);
    }

    .register-container p {
      margin-top: 15px;
      font-size: 0.9em;
      color: #555;
    }

    .register-container a {
      color: #007acc;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .register-container a:hover {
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

    .alert-errors ul {
      margin: 0;
      padding-left: 20px;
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

  <div class="register-container">
    <h2>Registro de Usuario</h2>
    
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-error">
        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['errors'])): ?>
      <div class="alert alert-error alert-errors">
        <ul>
          <?php foreach ($_SESSION['errors'] as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>
    
    <form action="register_process.php" method="POST">
      <input type="text" name="usuario" placeholder="Nombre de Usuario" 
             value="<?php echo isset($_SESSION['form_data']['usuario']) ? htmlspecialchars($_SESSION['form_data']['usuario']) : ''; ?>" required>
      <input type="password" name="password" placeholder="Contraseña" required>
      <input type="email" name="email" placeholder="Correo Electrónico" 
             value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>" required>
      <button type="submit">Registrarse</button>
    </form>
    <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
  </div>

  <?php unset($_SESSION['form_data']); ?>

  <footer>
    <div class="footer-content">
      <h4>Contáctanos</h4>
      <p>Teléfono: 899564742</p>
      <p>Instagram</p>
      <p>WhatsApp</p>
      <p>Facebook</p>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>