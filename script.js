let currentSlide = 0;
const totalSlides = 5;
const wrapper = document.getElementById('carouselWrapper');
const indicators = document.querySelectorAll('.indicator');

function updateCarousel() {
  const translateX = -currentSlide * 20;
  wrapper.style.transform = `translateX(${translateX}%)`;

  indicators.forEach((indicator, index) => {
    indicator.classList.toggle('active', index === currentSlide);
  });
}

function changeSlide(direction) {
  currentSlide += direction;

  if (currentSlide >= totalSlides) {
    currentSlide = 0;
  } else if (currentSlide < 0) {
    currentSlide = totalSlides - 1;
  }

  updateCarousel();
}

function goToSlide(slideIndex) {
  currentSlide = slideIndex;
  updateCarousel();
}

setInterval(() => {
  changeSlide(1);
}, 5000); 

// Configuración del Modal y Calendario
function abrirModal() {
  const modal = document.getElementById('miModal');
  if (modal) {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
}

function cerrarModal() {
  const modal = document.getElementById('miModal');
  if (modal) {
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
  }
}

// Función para cargar horarios disponibles
async function cargarHorariosDisponibles(fecha) {
  const horaSelect = document.getElementById('hora');
  const timeInfo = document.querySelector('.time-info');
  
  if (!horaSelect) return;
  
  horaSelect.innerHTML = '<option value="" disabled selected>Cargando horarios...</option>';
  
  if (!fecha) {
    horaSelect.innerHTML = '<option value="" disabled selected>Selecciona una fecha primero</option>';
    return;
  }

  try {
    const response = await fetch(`get_available_times.php?fecha=${encodeURIComponent(fecha)}`);
    const data = await response.json();
    
    if (data.success) {
      horaSelect.innerHTML = '<option value="" disabled selected>Selecciona una hora</option>';
      
      if (data.horarios.length === 0) {
        horaSelect.innerHTML = '<option value="" disabled selected>No hay horarios disponibles</option>';
        if (timeInfo) {
          timeInfo.textContent = 'No hay horarios disponibles para esta fecha';
          timeInfo.style.color = '#e74c3c';
        }
        return;
      }
      
      data.horarios.forEach(horario => {
        const option = document.createElement('option');
        option.value = horario.value;
        option.textContent = horario.text;
        horaSelect.appendChild(option);
      });
      
      // Actualizar información de horarios
      if (timeInfo) {
        timeInfo.textContent = data.info;
        timeInfo.style.color = data.is_weekend ? '#f39c12' : '#27ae60';
      }
    } else {
      horaSelect.innerHTML = '<option value="" disabled selected>Error cargando horarios</option>';
      if (timeInfo) {
        timeInfo.textContent = 'Error al cargar horarios disponibles';
        timeInfo.style.color = '#e74c3c';
      }
    }
  } catch (error) {
    console.error('Error cargando horarios:', error);
    horaSelect.innerHTML = '<option value="" disabled selected>Error de conexión</option>';
    if (timeInfo) {
      timeInfo.textContent = 'Error de conexión al servidor';
      timeInfo.style.color = '#e74c3c';
    }
  }
}

document.addEventListener('DOMContentLoaded', function() {
  // Inicializar Flatpickr
  if (document.getElementById('fecha')) {
    flatpickr("#fecha", {
      dateFormat: "Y-m-d",
      locale: "es",
      minDate: "today",
      onChange: function(selectedDates, dateStr, instance) {
        cargarHorariosDisponibles(dateStr);
      }
    });
  }


  // Event listeners para el modal
  const modal = document.getElementById('miModal');
  if (modal) {
    modal.addEventListener('click', function(e) {
      if (e.target === this) {
        cerrarModal();
      }
    });
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      cerrarModal();
    }
  });

  // Animaciones de formulario
  const formGroups = document.querySelectorAll('.form-group');
  formGroups.forEach((group, index) => {
    group.style.animationDelay = `${(index + 1) * 0.1}s`;
  });
});

// Función para enviar el formulario
async function enviarFormulario(event) {
  event.preventDefault();
  
  const submitBtn = document.querySelector('.submit-btn');
  const originalText = submitBtn.innerHTML;
  
  // Validar campos requeridos
  const requiredFields = ['fecha', 'hora', 'nombre', 'quinceanera', 'telefono', 'correo'];
  let isValid = true;
  
  for (const fieldName of requiredFields) {
    const field = document.getElementById(fieldName);
    if (!field || !field.value.trim()) {
      alert(`Por favor completa el campo: ${fieldName}`);
      if (field) field.focus();
      isValid = false;
      break;
    }
  }
  
  if (!isValid) return;
  
  // Validar email
  const email = document.getElementById('correo').value;
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    alert('Por favor ingresa un email válido');
    document.getElementById('correo').focus();
    return;
  }
  
  // Validar teléfono
  const telefono = document.getElementById('telefono').value;
  const telefonoRegex = /^[0-9]{10}$/;
  if (!telefonoRegex.test(telefono.replace(/\s/g, ''))) {
    alert('Por favor ingresa un teléfono válido de 10 dígitos');
    document.getElementById('telefono').focus();
    return;
  }
  
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
  submitBtn.disabled = true;
  
  try {
    const formData = new FormData(event.target);
    
    const response = await fetch('ticket.php', {
      method: 'POST',
      body: formData
    });
    
    const result = await response.json();
    
    if (result.success) {
      alert('¡Cita agendada exitosamente!');
      cerrarModal();
      event.target.reset();
      const priceInfo = document.getElementById('priceInfo');
      if (priceInfo) {
        priceInfo.style.display = 'none';
      }
      // Limpiar el select de horas
      const horaSelect = document.getElementById('hora');
      if (horaSelect) {
        horaSelect.innerHTML = '<option value="" disabled selected>Selecciona una fecha primero</option>';
      }
    } else {
      alert('Error al agendar la cita: ' + result.message);
    }
  } catch (error) {
    console.error('Error:', error);
    alert('Error de conexión. Por favor, intenta de nuevo.');
  } finally {
    submitBtn.innerHTML = originalText;
    submitBtn.disabled = false;
  }
}