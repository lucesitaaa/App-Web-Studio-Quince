<?php
include 'config.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Studio Quince - Coreografía & Chambelanes</title>
  <link rel="icon" type="image/jpg" href="favicon.png"/>
  <link rel="stylesheet" href="estilos.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link rel="stylesheet" href="styles.css">
    <script src="script.js"></script>

  <style>
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(5px);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
      z-index: 1000;
    }

    .modal-overlay.active {
      opacity: 1;
      pointer-events: all;
    }

    .modal {
      background: white;
      width: 90%;
      max-width: 500px;
      max-height: 90vh;
      border-radius: 20px;
      overflow: auto;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
      transform: scale(0.95);
      transition: transform 0.3s ease;
    }

    .modal-overlay.active .modal {
      transform: scale(1);
    }

    .modal-header {
      background: linear-gradient(#932ec3ff 100%);
      color: white;
      padding: 30px;
      text-align: center;
      position: relative;
    }

    .modal-header h3 {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .modal-header p {
      font-size: 16px;
      opacity: 0.9;
    }

    .close-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      background: rgba(255, 255, 255, 0.2);
      color: white;
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      cursor: pointer;
      font-size: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .close-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: rotate(90deg);
    }

    .modal-body {
      padding: 30px;
      max-height: 60vh;
      overflow-y: auto;
    }

    .form-group {
      margin-bottom: 25px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #333;
      font-size: 14px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 15px;
      border: 2px solid #e1e8ed;
      border-radius: 12px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: #f8f9fa;
    }

    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: #667eea;
      background: white;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-group input::placeholder {
      color: #999;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .date-input-container {
      position: relative;
    }

    .date-input-container::after {
      content: '\f073';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #667eea;
      pointer-events: none;
    }

    .select-container {
      position: relative;
    }


    .submit-btn {
      width: 100%;
      background: linear-gradient( #764ba2 100%);
      color: white;
      padding: 18px;
      border: none;
      border-radius: 12px;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 20px;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    }

    .submit-btn:active {
      transform: translateY(0);
    }

    .submit-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
      transform: none !important;
    }

    .price-info {
      font-size: 14px;
      color: #667eea;
      margin-top: 5px;
      font-weight: 500;
    }

    .time-info {
      font-size: 0.8em;
      color: #666;
      margin-top: 5px;
    }

    .loading-spinner {
      display: none;
      text-align: center;
      padding: 20px;
    }

    .spinner {
      border: 3px solid #f3f3f3;
      border-top: 3px solid #667eea;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      animation: spin 1s linear infinite;
      margin: 0 auto;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
      .modal {
        width: 95%;
      }

      .modal-header {
        padding: 25px 20px;
      }

      .modal-body {
        padding: 25px 20px;
      }

      .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
      }

      .modal-header h3 {
        font-size: 24px;
      }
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
    <img src="studio_quince_white.png" alt="Studio Quince Logo">
  </div>
  <nav>
    <ul>
      <li><a href="#inicio"> Inicio </a></li>    
      <li><a href="#acerca">Acerca</a></li>
      <li><a href="SERVICIOS.php">Servicios</a></li>
      <li><a href="login.php">Acceder</a></li>
    </ul>
  </nav>
</header>

<div class="hero" id="inicio">
  <div class="hero-text">
    <h1>Studio Quince</h1>
    <p>Coreografía & Chambelanes</p>
    <button onclick="abrirModal()" class="cta-button">
      <i class="fas fa-calendar-plus"></i> Agendar Cita
    </button>
  </div>
  <div class="hero-image">
    <div class="carousel-container">
      <div class="carousel-wrapper" id="carouselWrapper">
        <div class="carousel-slide" style="background-image: url('WhatsApp\ Image\ 2025-05-29\ at\ 18.46.35_8f46c506.jpg')"></div>
        <div class="carousel-slide" style="background-image: url('wsp 2.jpg')"></div>
        <div class="carousel-slide" style="background-image: url('wsp 3.jpg')"></div>
        <div class="carousel-slide" style="background-image: url('wsp 4.jpg')"></div>
        <div class="carousel-slide" style="background-image: url('wsp 5.jpg')"></div>
      </div>
      <button class="carousel-btn prev" onclick="changeSlide(-1)">❮</button>
      <button class="carousel-btn next" onclick="changeSlide(1)">❯</button>
      <div class="carousel-indicators">
        <span class="indicator active" onclick="goToSlide(0)"></span>
        <span class="indicator" onclick="goToSlide(1)"></span>
        <span class="indicator" onclick="goToSlide(2)"></span>
        <span class="indicator" onclick="goToSlide(3)"></span>
        <span class="indicator" onclick="goToSlide(4)"></span>
      </div>
    </div>
  </div>
</div>

<div class="Paquetes">
  <div class="Paquete paquete1">
    <h3>Paquete<br>Básico</h3>
    <a class="packet" href="SERVICIOS.html">Ver más</a>
  </div>
  <div class="Paquete paquete2">
    <h3>Paquete Intermedio</h3>
    <a class="packet" href="SERVICIOS.html">Ver más</a>
  </div>
  <div class="Paquete paquete3">
    <h3>Paquete Premium</h3>
    <a class="packet" href="SERVICIOS.html">Ver más</a>
  </div>
</div>
<div class="acerca" id="acerca"> 
  <div class="acerca-content">
    <img src="Acerca1.jpg" alt="Acerca de Nosotros">
    <div class="acerca-text">
      <h2>Acerca de Nosotros</h2>
      <p>Somos un equipo dedicado a coreografiar momentos inolvidables. Nos apasiona transformar tus ideas en espectáculos únicos para tu evento especial.</p>
      <p></p>
      <ul>
        <li>Coreografías originales y personalizadas</li>
        <li>Chambelanes con mucha experiencia</li>
        <li>Bailes Modernos, Entretenidos y con mucha Elegancia </li>
        <li>Entretenimiento completo de chambelanes</li>
      </ul>
    </div>
  </div>
</div>

<section>
  <div class="preguntas-frecuentes">
    <h2>Preguntas Frecuentes</h2>
    
    <h3>Preguntas sobre las Citas</h3>
    
    <div class="pregunta">
      <div class="pregunta-header">
        <h4>¿Qué pasa si llego tarde a mi cita?</h4>
      </div>
      <div class="pregunta-contenido">
        <p>Es importante llegar a tiempo y en la forma acordada. Si llegas tarde, es posible que tu cita sea cancelada y tengas que volver a agendar una nueva.</p>
      </div>
    </div>
    
    <div class="pregunta">
      <div class="pregunta-header">
        <h4>¿Qué sucede si no me presento a una cita?</h4>
      </div>
      <div class="pregunta-contenido">
        <p>Si no te presentas a más de tres citas, no se te atenderá en futuras sesiones.</p>
      </div>
    </div>
    
    <div class="pregunta">
      <div class="pregunta-header">
        <h4>¿Cuándo debo llegar al estudio para mi cita?</h4>
      </div>
      <div class="pregunta-contenido">
        <p>Debes llegar el día y hora establecidos al momento de agendar tu cita. La puntualidad es fundamental.</p>
      </div>
    </div>
    
    <h3>Preguntas sobre el Contrato</h3>
    
    <div class="pregunta">
      <div class="pregunta-header">
        <h4>¿Qué debo hacer cuando llegue al estudio?</h4>
      </div>
      <div class="pregunta-contenido">
        <p>Las citas son para firmar el contrato con Studio Quince y recibir los servicios. Debes llevar un adelanto del 10% del paquete o servicio requerido.</p>
      </div>
    </div>
    
    <div class="pregunta">
      <div class="pregunta-header">
        <h4>¿Qué necesito llevar a mi primera cita?</h4>
      </div>
      <div class="pregunta-contenido">
        <p>Debes llevar un adelanto del 10% del paquete o servicio que has seleccionado.</p>
      </div>
    </div>
    
    <h3>Preguntas sobre la Confirmación</h3>
    
    <div class="pregunta">
      <div class="pregunta-header">
        <h4>¿Cómo confirmo mi cita?</h4>
      </div>
      <div class="pregunta-contenido">
        <p>Después de agendar tu cita, el dueño del establecimiento se pondrá en contacto contigo para asegurarse de la fecha y hora de la cita.</p>
      </div>
    </div>
    
    <div class="pregunta">
      <div class="pregunta-header">
        <h4>¿Puedo contactarlos antes de mi cita?</h4>
      </div>
      <div class="pregunta-contenido">
        <p>Sí, puedes contactarnos a través de nuestro teléfono, Instagram, WhatsApp o Facebook para cualquier duda o consulta antes de tu cita.</p>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="seccion-comentarios">
    <h2>Deja un comentario </h2>
    

    <div class="formulario-comentario">
      <form id="formComentario">
        <div class="form-grupo">
          <textarea id="textoComentario" placeholder="Escribe tu comentario aquí..." rows="4" required></textarea>
        </div>
        <button type="submit" class="btn-enviar-comentario">Publicar Comentario</button>
      </form>
    </div>


    <div class="lista-comentarios" id="listaComentarios">
 
    </div>
  </div>
</section>

<div class="modal-overlay" id="miModal">
  <div class="modal">
    <div class="modal-header">
      <button class="close-btn" onclick="cerrarModal()">
        <i class="fas fa-times"></i>
      </button>
      <h3><i class="fas fa-calendar-alt"></i> Agendar Cita<h3>
      <p>Reserva tu momento especial con nosotros</p>
    </div>
    
    <div class="modal-body">
      <form onsubmit="enviarFormulario(event)" id="citaForm">
        <div class="form-row">
          <div class="form-group">
            <label for="fecha">
              <i class="fas fa-calendar-alt"></i> Fecha de la cita
            </label>
            <div class="date-input-container">
              <input type="text" id="fecha" name="fecha" placeholder="Selecciona una fecha" required>
            </div>
          </div>
          <div class="form-group">
            <label for="hora">
              <i class="fas fa-clock"></i> Hora de la cita
            </label>
            <div class="select-container">
              <select id="hora" name="hora" required>
                <option value="" disabled selected>Primero selecciona una fecha</option>
              </select>
            </div>
            <div class="time-info">
              Horarios disponibles según la fecha seleccionada
            </div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="nombre">
              <i class="fas fa-user"></i> Nombre completo
            </label>
            <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required>
          </div>
          <div class="form-group">
            <label for="quinceanera">
              <i class="fas fa-crown"></i> Nombre quinceañera
            </label>
            <input type="text" id="quinceanera" name="quince" placeholder="Nombre de la quinceañera" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="telefono">
              <i class="fas fa-phone"></i> Teléfono
            </label>
            <input type="tel" id="telefono" name="telefono" placeholder="Número de teléfono" required maxlength="10">
          </div>
          <div class="form-group">
            <label for="correo">
              <i class="fas fa-envelope"></i> Correo electrónico
            </label>
            <input type="email" id="correo" name="correo" placeholder="tu@email.com" required>
          </div>
        </div>

        <div class="form-group">
          <label for="paquete">
            <i class="fas fa-gift"></i> Paquete o Servicio
          </label>
          <div class="select-container">
            <select id="paquete" name="paquete" required> 
              <option value="" disabled selected>Selecciona un Paquete o Servicio</option>
              <option value="Ninguno">Ninguno</option>
              <option value="Paquete 1">Paquete 1 - Básico</option>
              <option value="Paquete 2">Paquete 2 - Intermedio</option>
              <option value="Paquete 3">Paquete 3 - Premium</option>
              <option value="Vals (5 Chambelanes)">Vals (5 Chambelanes)</option>
              <option value="Baile Moderno (5 Chambelanes)">Baile Moderno (5 Chambelanes)</option>
              <option value="Show Sorpresa (7 Vaqueros)">Show Sorpresa (7 Vaqueros)</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="servicio">
            <i class="fas fa-star"></i> Servicio Adicional
          </label>
          <div class="select-container">
            <select id="servicio" name="servicio" required>
              <option value="" disabled selected>Selecciona un servicio</option>
              <option value="Ninguno">Ninguno</option>
              <option value="Vals (5 Chambelanes)">Vals (5 Chambelanes)</option>
              <option value="Baile Moderno (5 Chambelanes)">Baile Moderno (5 Chambelanes)</option>
              <option value="Show Sorpresa (7 Vaqueros)">Show Sorpresa (7 Vaqueros)</option>
              <option value="Carrito de Shots (2 sabores)">Carrito de Shots 2 sabores <option>
              <option value="Carrito de Shots (3 sabores)">Carrito de Shots 3 sabores <option>
              <option value="Carrito de Shots (4 sabores)">Carrito de Shots 4 sabores <option>
            </select>
          </div>
          <div class="price-info" id="priceInfo" style="display: none;"></div>
        </div>

        <div class="loading-spinner" id="loadingSpinner">
          <div class="spinner"></div>
          <p>Verificando disponibilidad...</p>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
          <i class="fas fa-paper-plane"></i> Agendar Cita
        </button>
      </form>
    </div>
  </div>
</div>

<footer>
  <div class="footer-content">
    <h4><i class="fas fa-phone"></i> Contáctanos</h4>
    <p><i class="fas fa-phone-alt"></i> Teléfono: 899564742</p>
    <p><i class="fab fa-instagram"></i> Instagram: @studioquince</p>
    <p><i class="fab fa-whatsapp"></i> WhatsApp: 899564742</p>
    <p><i class="fab fa-facebook"></i> Facebook: Studio Quince</p>
    <a href="login.php">Si</a>
  </div>
</footer>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>

<script>

  document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Flatpickr con configuración española
    if (document.getElementById('fecha')) {
      flatpickr("#fecha", {
        dateFormat: "Y-m-d",
        locale: "es",
        minDate: "today",
        maxDate: new Date().fp_incr(90), // Máximo 90 días adelante
        disable: [
          // Opcional: deshabilitar días específicos
        ],
        onChange: function(selectedDates, dateStr, instance) {
          if (dateStr) {
            cargarHorariosDisponibles(dateStr);
          }
        }
      });
    }

    // Validación en tiempo real del teléfono
    const telefonoInput = document.getElementById('telefono');
    if (telefonoInput) {
      telefonoInput.addEventListener('input', function(e) {
        // Solo permitir números
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Limitar a 10 dígitos
        if (this.value.length > 10) {
          this.value = this.value.slice(0, 10);
        }
        
        // Cambiar color del borde según validez
        if (this.value.length === 10) {
          this.style.borderColor = '#28a745';
        } else {
          this.style.borderColor = '#e1e8ed';
        }
      });
    }

    // Validación del email en tiempo real
    const emailInput = document.getElementById('correo');
    if (emailInput) {
      emailInput.addEventListener('blur', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (this.value && emailRegex.test(this.value)) {
          this.style.borderColor = '#28a745';
        } else if (this.value) {
          this.style.borderColor = '#dc3545';
        }
      });
    }

    // Mostrar precios en tiempo real
    const servicioSelect = document.getElementById('servicio');
    const paqueteSelect = document.getElementById('paquete');
    
    function actualizarPrecioTotal() {
      const priceInfo = document.getElementById('priceInfo');
      const servicioSeleccionado = servicioSelect.value;
      const paqueteSeleccionado = paqueteSelect.value;
      
      let total = 0;
      let detalles = [];
      
      // Precios de paquetes
      const preciosPaquetes = {
        'Paquete 1': 7800,
        'Paquete 2': 8500,
        'Paquete 3': 9500,
        'Ninguno': 0,
        'Vals (5 Chambelanes)': 3500,
        'Baile Moderno (5 Chambelanes)': 3800,
        'Show Sorpresa (7 Vaqueros)': 2900
      };
      
      // Precios de servicios
      const preciosServicios = {
        'Ninguno': 0,
        'Vals (5 Chambelanes)': 3500,
        'Baile Moderno (5 Chambelanes)': 3800,
        'Show Sorpresa (7 Vaqueros)': 2900,
        'Carrito de Shots (2 sabores)': 3500,
        'Carrito de Shots (3 sabores)': 4200,
        'Carrito de Shots (4 sabores)': 4800
      };
      
      if (paqueteSeleccionado && preciosPaquetes[paqueteSeleccionado]) {
        total += preciosPaquetes[paqueteSeleccionado];
        detalles.push(${paqueteSeleccionado}: ${preciosPaquetes[paqueteSeleccionado].toLocaleString()});
      }
      
      if (servicioSeleccionado && preciosServicios[servicioSeleccionado]) {
        total += preciosServicios[servicioSeleccionado];
        if (preciosServicios[servicioSeleccionado] > 0) {
          detalles.push(${servicioSeleccionado}: ${preciosServicios[servicioSeleccionado].toLocaleString()});
        }
      }
      
      if (total > 0) {
        priceInfo.innerHTML = `
          <strong>Total estimado: ${total.toLocaleString()}</strong><br>
          <small>${detalles.join(' + ')}</small>
        `;
        priceInfo.style.display = 'block';
      } else {
        priceInfo.style.display = 'none';
      }
    }
    
    if (servicioSelect) {
      servicioSelect.addEventListener('change', actualizarPrecioTotal);
    }
    
    if (paqueteSelect) {
      paqueteSelect.addEventListener('change', actualizarPrecioTotal);
    }
  });


  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
</script>

</body>
</html>



<!--
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Studio Quince - Coreografía & Chambelanes</title>
  <link rel="icon" type="image/jpg" href="favicon.png"/>
  <link rel="stylesheet" href="estilos.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <style>
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0; jdjshja
      width: 100vw;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(5px);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
      z-index: 1000;
    }

    .modal-overlay.active {
      opacity: 1;
      pointer-events: all;
    }

    .modal {
      background: white;
      width: 90%;
      max-width: 500px;
      max-height: 90vh;
      border-radius: 20px;
      overflow: auto;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
      transform: scale(0.95);
      transition: transform 0.3s ease;
    }

    .modal-overlay.active .modal {
      transform: scale(1);
    }

    .modal-header {
      background: linear-gradient(  #8029a9ff 100%);
      color: white;
      padding: 30px;
      text-align: center;
      position: relative;
    }

    .modal-header h3 {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .modal-header p {
      font-size: 16px;
      opacity: 0.9;
    }

    .close-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      background: rgba(255, 255, 255, 0.2);
      color: white;
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      cursor: pointer;
      font-size: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .close-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: rotate(90deg);
    }

    .modal-body {
      padding: 30px;
      max-height: 60vh;
      overflow-y: auto;
    }

    .form-group {
      margin-bottom: 25px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #333;
      font-size: 14px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 15px;
      border: 2px solid #e1e8ed;
      border-radius: 12px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: #f8f9fa;
    }

    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: #667eea;
      background: white;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-group input::placeholder {
      color: #999;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .date-input-container {
      position: relative;
    }

    .date-input-container::after {
      content: '\f073';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #667eea;
      pointer-events: none;
    }

    .select-container {
      position: relative;
    }



    .submit-btn {
      width: 100%;
      background: linear-gradient(  #764ba2 100%);
      color: white;
      padding: 18px;
      border: none;
      border-radius: 12px;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 20px;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    }

    .submit-btn:active {
      transform: translateY(0);
    }

    .submit-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
      transform: none !important;
    }

    .price-info {
      font-size: 14px;
      color: #667eea;
      margin-top: 5px;
      font-weight: 500;
    }

    .time-info {
      font-size: 0.8em;
      color: #666;
      margin-top: 5px;
    }

    .loading-spinner {
      display: none;
      text-align: center;
      padding: 20px;
    }

    .spinner {
      border: 3px solid #f3f3f3;
      border-top: 3px solid #667eea;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      animation: spin 1s linear infinite;
      margin: 0 auto;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
      .modal {
        width: 95%;
      }

      .modal-header {
        padding: 25px 20px;
      }

      .modal-body {
        padding: 25px 20px;
      }

      .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
      }

      .modal-header h3 {
        font-size: 24px;
      }
    }
/*_________________________________________________*/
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
    <img src="studio_quince_white.png" alt="Studio Quince Logo">
  </div>
  <nav>
    <ul>
      <li><a href="#inicio">Inicio</a></li>    
      <li><a href="#acerca">Acerca</a></li>
      <li><a href="SERVICIOS.html">Servicios</a></li>
      <li><a href="Informacion.html">Informacion</a></li>
    </ul>
  </nav>
</header>

<div class="hero" id="inicio">
  <div class="hero-text">
    <h1>Studio Quince</h1>
    <p>Coreografía & Chambelanes</p>
    <button onclick="abrirModal()" class="cta-button">
      <i class="fas fa-calendar-plus"></i> Agendar Cita
    </button>
  </div>
  <div class="hero-image">
    <div class="carousel-container">
      <div class="carousel-wrapper" id="carouselWrapper">
        <div class="carousel-slide" style="background-image: url('WhatsApp\ Image\ 2025-05-29\ at\ 18.46.35_8f46c506.jpg')"></div>
        <div class="carousel-slide" style="background-image: url('wsp\ 2.jpg.jpg')"></div>
        <div class="carousel-slide" style="background-image: url('wsp\ 3.jpg')"></div>
        <div class="carousel-slide" style="background-image: url('wsp\ 4.jpg')"></div>
        <div class="carousel-slide" style="background-image: url('wsp\ 5.jpg')"></div>
      </div>
      <button class="carousel-btn prev" onclick="changeSlide(-1)">❮</button>
      <button class="carousel-btn next" onclick="changeSlide(1)">❯</button>
      <div class="carousel-indicators">
        <span class="indicator active" onclick="goToSlide(0)"></span>
        <span class="indicator" onclick="goToSlide(1)"></span>
        <span class="indicator" onclick="goToSlide(2)"></span>
        <span class="indicator" onclick="goToSlide(3)"></span>
        <span class="indicator" onclick="goToSlide(4)"></span>
      </div>
    </div>
  </div>
</div>

<div class="acerca" id="acerca"> 
  <div class="acerca-content">
    <img src="Acerca1.jpg" alt="Acerca de Nosotros">
    <div class="acerca-text">
      <h2>Acerca de Nosotros</h2>
      <p>Somos un equipo dedicado a coreografiar momentos inolvidables. Nos apasiona transformar tus ideas en espectáculos únicos para tu evento especial.</p>
      <p></p>
      <ul>
        <li>Coreografías originales y personalizadas</li>
        <li>Chambelanes con mucha experiencia</li>
        <li>Bailes Modernos, Entretenidos y con mucha Elegancia </li>
        <li>Entretenimiento completo de chambelanes</li>
      </ul>
    </div>
  </div>
</div>

<div class="Paquetes">
  <div class="Paquete paquete1">
    <h3>Paquete<br>Básico</h3>
    <a class="packet" href="SERVICIOS.html">Ver más</a>
  </div>
  <div class="Paquete paquete2">
    <h3>Paquete Intermedio</h3>
    <a class="packet" href="SERVICIOS.html">Ver más</a>
  </div>
  <div class="Paquete paquete3">
    <h3>Paquete Premium</h3>
    <a class="packet" href="SERVICIOS.html">Ver más</a>
  </div>
</div>

// Modal de Agendar Cita 
<div class="modal-overlay" id="miModal">
  <div class="modal">
    <div class="modal-header">
      <button class="close-btn" onclick="cerrarModal()">
        <i class="fas fa-times"></i>
      </button>
      <h3><i class="fas fa-calendar-alt"></i> Agendar Cita</h3>
      <p>Reserva tu momento especial con nosotros</p>
    </div>
    
    <div class="modal-body">
      <form onsubmit="enviarFormulario(event)" id="citaForm">
        <div class="form-row">
          <div class="form-group">
            <label for="fecha">
              <i class="fas fa-calendar-alt"></i> Fecha de la cita
            </label>
            <div class="date-input-container">
              <input type="text" id="fecha" name="fecha" placeholder="Selecciona una fecha" required>
            </div>
          </div>
          <div class="form-group">
            <label for="hora">
              <i class="fas fa-clock"></i> Hora de la cita
            </label>
            <div class="select-container">
              <select id="hora" name="hora" required>
                <option value="" disabled selected>Primero selecciona una fecha</option>
              </select>
            </div>
            <div class="time-info">
              Horarios disponibles según la fecha seleccionada
            </div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="nombre">
              <i class="fas fa-user"></i> Nombre completo
            </label>
            <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required>
          </div>
          <div class="form-group">
            <label for="quinceanera">
              <i class="fas fa-crown"></i> Nombre quinceañera
            </label>
            <input type="text" id="quinceanera" name="quince" placeholder="Nombre de la quinceañera" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="telefono">
              <i class="fas fa-phone"></i> Teléfono
            </label>
            <input type="tel" id="telefono" name="telefono" placeholder="Número de teléfono" required maxlength="10">
          </div>
          <div class="form-group">
            <label for="correo">
              <i class="fas fa-envelope"></i> Correo electrónico
            </label>
            <input type="email" id="correo" name="correo" placeholder="tu@email.com" required>
          </div>
        </div>

        <div class="form-group">
          <label for="paquete">
            <i class="fas fa-gift"></i> Paquete o Servicio
          </label>
          <div class="select-container">
            <select id="paquete" name="paquete" required> 
              <option value="" disabled selected>Selecciona un Paquete o Servicio</option>
              <option value="Ninguno">Ninguno</option>
              <option value="Paquete 1">Paquete 1 - Básico</option>
              <option value="Paquete 2">Paquete 2 - Intermedio</option>
              <option value="Paquete 3">Paquete 3 - Premium</option>
              <option value="Vals (5 Chambelanes)">Vals (5 Chambelanes)</option>
              <option value="Baile Moderno (5 Chambelanes)">Baile Moderno (5 Chambelanes)</option>
              <option value="Show Sorpresa (7 Vaqueros)">Show Sorpresa (7 Vaqueros)</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="servicio">
            <i class="fas fa-star"></i> Servicio Adicional
          </label>
          <div class="select-container">
            <select id="servicio" name="servicio" required>
              <option value="" disabled selected>Selecciona un servicio</option>
              <option value="Ninguno">Ninguno</option>
              <option value="Vals (5 Chambelanes)">Vals (5 Chambelanes)</option>
              <option value="Baile Moderno (5 Chambelanes)">Baile Moderno (5 Chambelanes)</option>
              <option value="Show Sorpresa (7 Vaqueros)">Show Sorpresa (7 Vaqueros)</option>
              <option value="Carrito de Shots (2 sabores)">Carrito de Shots 2 sabores <option>
              <option value="Carrito de Shots (3 sabores)">Carrito de Shots 3 sabores <option>
              <option value="Carrito de Shots (4 sabores)">Carrito de Shots 4 sabores <option>
            </select>
          </div>
          <div class="price-info" id="priceInfo" style="display: none;"></div>
        </div>

        <div class="loading-spinner" id="loadingSpinner">
          <div class="spinner"></div>
          <p>Verificando disponibilidad...</p>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
          <i class="fas fa-paper-plane"></i> Agendar Cita
        </button>
      </form>
    </div>
  </div>
</div>

<footer>
  <div class="footer-content">
    <h4><i class="fas fa-phone"></i> Contáctanos</h4>
    <p><i class="fas fa-phone-alt"></i> Teléfono: 899564742</p>
    <p><i class="fab fa-instagram"></i> Instagram: @studioquince</p>
    <p><i class="fab fa-whatsapp"></i> WhatsApp: 899564742</p>
    <p><i class="fab fa-facebook"></i> Facebook: Studio Quince</p>
    <a href="login.php">Si</a>
  </div>
</footer>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>

<script>
  // Configuración específica para esta página
  document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Flatpickr con configuración española
    if (document.getElementById('fecha')) {
      flatpickr("#fecha", {
        dateFormat: "Y-m-d",
        locale: "es",
        minDate: "today",
        maxDate: new Date().fp_incr(90), // Máximo 90 días adelante
        disable: [
          // Opcional: deshabilitar días específicos
        ],
        onChange: function(selectedDates, dateStr, instance) {
          if (dateStr) {
            cargarHorariosDisponibles(dateStr);
          }
        }
      });
    }

    // Validación en tiempo real del teléfono
    const telefonoInput = document.getElementById('telefono');
    if (telefonoInput) {
      telefonoInput.addEventListener('input', function(e) {
        // Solo permitir números
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Limitar a 10 dígitos
        if (this.value.length > 10) {
          this.value = this.value.slice(0, 10);
        }
        
        // Cambiar color del borde según validez
        if (this.value.length === 10) {
          this.style.borderColor = '#28a745';
        } else {
          this.style.borderColor = '#e1e8ed';
        }
      });
    }

    // Validación del email en tiempo real
    const emailInput = document.getElementById('correo');
    if (emailInput) {
      emailInput.addEventListener('blur', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (this.value && emailRegex.test(this.value)) {
          this.style.borderColor = '#28a745';
        } else if (this.value) {
          this.style.borderColor = '#dc3545';
        }
      });
    }

    // Mostrar precios en tiempo real
    const servicioSelect = document.getElementById('servicio');
    const paqueteSelect = document.getElementById('paquete');
    
    function actualizarPrecioTotal() {
      const priceInfo = document.getElementById('priceInfo');
      const servicioSeleccionado = servicioSelect.value;
      const paqueteSeleccionado = paqueteSelect.value;
      
      let total = 0;
      let detalles = [];
      
      // Precios de paquetes
      const preciosPaquetes = {
        'Paquete 1': 7800,
        'Paquete 2': 8500,
        'Paquete 3': 9500,
        'Ninguno': 0,
        'Vals (5 Chambelanes)': 3500,
        'Baile Moderno (5 Chambelanes)': 3800,
        'Show Sorpresa (7 Vaqueros)': 2900
      };
      
      // Precios de servicios
      const preciosServicios = {
        'Ninguno': 0,
        'Vals (5 Chambelanes)': 3500,
        'Baile Moderno (5 Chambelanes)': 3800,
        'Show Sorpresa (7 Vaqueros)': 2900,
        'Carrito de Shots (2 sabores)': 3500,
        'Carrito de Shots (3 sabores)': 4200,
        'Carrito de Shots (4 sabores)': 4800
      };
      
      if (paqueteSeleccionado && preciosPaquetes[paqueteSeleccionado]) {
        total += preciosPaquetes[paqueteSeleccionado];
        detalles.push(`${paqueteSeleccionado}: ${preciosPaquetes[paqueteSeleccionado].toLocaleString()}`);
      }
      
      if (servicioSeleccionado && preciosServicios[servicioSeleccionado]) {
        total += preciosServicios[servicioSeleccionado];
        if (preciosServicios[servicioSeleccionado] > 0) {
          detalles.push(`${servicioSeleccionado}: ${preciosServicios[servicioSeleccionado].toLocaleString()}`);
        }
      }
      
      if (total > 0) {
        priceInfo.innerHTML = `
          <strong>Total estimado: ${total.toLocaleString()}</strong><br>
          <small>${detalles.join(' + ')}</small>
        `;
        priceInfo.style.display = 'block';
      } else {
        priceInfo.style.display = 'none';
      }
    }
    
    if (servicioSelect) {
      servicioSelect.addEventListener('change', actualizarPrecioTotal);
    }
    
    if (paqueteSelect) {
      paqueteSelect.addEventListener('change', actualizarPrecioTotal);
    }
  });

  // Función mejorada para scroll suave
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
</script>

</body>
</html>
-->