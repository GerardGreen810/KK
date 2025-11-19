// Navegación básica entre secciones
// Selector ampliado para incluir cualquier enlace con data-section, como el de la comunidad
const navLinks = document.querySelectorAll('.nav a, [data-section]'); 
const sections = document.querySelectorAll('.section');

navLinks.forEach(link => {
  // Solo procesar enlaces que tienen un destino de sección real
  const target = link.getAttribute('data-section');
  if (!target) return;
  
  link.addEventListener('click', (e) => {
    e.preventDefault();

    // Ocultar todas las secciones
    sections.forEach(s => s.classList.remove('visible'));

    // Mostrar la sección seleccionada
    const activeSection = document.getElementById(target);
    if (activeSection) activeSection.classList.add('visible');

    // Actualizar navegación de la cabecera (solo si el enlace está en la cabecera .nav)
    const headerLinks = document.querySelectorAll('.nav a');
    headerLinks.forEach(l => l.classList.remove('active'));
    
    // Si el enlace clickeado es parte del nav principal, lo activamos
    if (link.closest('.nav')) {
      link.classList.add('active');
    } else {
      // Si el enlace clickeado NO es de la cabecera (como el de Comunidad), 
      // activamos el enlace correspondiente en la cabecera.
      const correspondingHeaderLink = document.querySelector(`.nav a[data-section="${target}"]`);
      if (correspondingHeaderLink) {
          correspondingHeaderLink.classList.add('active');
      }
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
});


// ---------------------------------------------------
// Lógica para el botón "Leer mas" en la sección LORE (NUEVO)
// ---------------------------------------------------
const toggleButtons = document.querySelectorAll('.toggle-btn');

toggleButtons.forEach(button => {
    button.addEventListener('click', function(event) {
        event.preventDefault(); // Evita que el enlace salte a otra página

        // El contenedor padre es 'character-info'
        const parentInfo = this.closest('.character-info'); 
        
        // El texto completo es el elemento con la clase .full-description
        const fullDescription = parentInfo.querySelector('.full-description');
        
        // Si el texto está visible, lo ocultamos y cambiamos el texto del botón
        if (fullDescription.classList.contains('visible')) {
            fullDescription.classList.remove('visible');
            this.textContent = 'Leer mas';
        } else {
            // Si el texto está oculto, lo mostramos
            fullDescription.classList.add('visible');
            this.textContent = 'Ocultar';
        }
    });
});


// --- LÓGICA DEL MODAL PROMPT DE INICIO DE SESIÓN (Persistencia de 1 minuto) ---
const promptModal = document.getElementById('prompt-modal');

// Solo ejecutar si el modal existe en la página (es decir, si el usuario NO está logueado)
if (promptModal) {
    const closeBtn = document.getElementById('prompt-close-btn');
    const modalLinks = promptModal.querySelectorAll('.prompt-actions a');
    
    // KEY en localStorage para saber cuándo fue la última vez que se cerró
    const CLOSE_KEY = "cf_prompt_last_close";
    const RECURRENCE_INTERVAL = 60 * 1000; // 1 minuto en milisegundos

    function shouldShowModal() {
        const lastClose = localStorage.getItem(CLOSE_KEY);
        if (!lastClose) return true;  // Nunca se ha cerrado → mostrar
        const elapsed = Date.now() - parseInt(lastClose);
        return elapsed >= RECURRENCE_INTERVAL; // 1 minuto
    }

    function showModal() {
        // Usamos la clase 'visible' del CSS para la animación
        promptModal.classList.add('visible'); 
    }

    // Función para OCULTAR el modal, guardar el timestamp de cierre y empezar el chequeo recurrente
    function hideModalAndStartTimer() {
        promptModal.classList.remove('visible');
        localStorage.setItem(CLOSE_KEY, Date.now());
        scheduleNextCheck();
    }
    
    function scheduleNextCheck() {
        // Revisar cada 10 segundos si ya pasó el minuto
        // Usamos setInterval para la verificación recurrente.
        setInterval(() => {
            if (shouldShowModal()) showModal();
        }, 10_000);
    }

    // 1. Ocultar al hacer clic en la X
    closeBtn.addEventListener('click', hideModalAndStartTimer);

    // 2. Ocultar al hacer clic en "Iniciar Sesión" o "Registrarse" (Mantiene la lógica de navegación)
    modalLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault(); 

            const targetSection = link.getAttribute('data-section');
            const mainNavLink = document.querySelector(`.nav a[data-section="${targetSection}"]`);

            if (mainNavLink) {
                // Simula el click para activar la navegación principal
                mainNavLink.click(); 
            }
            
            // Ocultar el modal, guardar en localStorage y empezar el chequeo
            hideModalAndStartTimer();
        });
    });

    // --- Disparador Inicial ---
    if (shouldShowModal()) {
        // Un pequeño retraso para que la animación sea visible al cargar
        setTimeout(showModal, 1000); 
    }
    
    // Inicia el temporizador recurrente para verificar la reaparición
    scheduleNextCheck();

    console.log('Lógica del modal de prompt inicializada con persistencia.');
}


// Animaciones al hacer scroll (Tu código existente)
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('in-view'); 
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 }); // Ajustado a 0.1 para que se active un poco antes

document.querySelectorAll('.animate-fadeUp, .hero, .newsletter, .login-box, .lore-intro-card').forEach(el => {
  observer.observe(el);
});

// --- LÓGICA CLAVE: MODAL DE MENSAJES (Éxito y Error de Login/Registro) ---

// 1. Obtener el contenedor invisible y sus datos (ahora busca 'success_modal' y 'error_modal')
const modalTrigger = document.getElementById('modal-trigger');

// Si el elemento no existe, o no tiene mensaje, no se ejecuta
if (modalTrigger) {
    const message = modalTrigger.getAttribute('data-message');
    const type = modalTrigger.getAttribute('data-type');
    
    if (message && type) {
        // 2. Crear la estructura del modal dinámicamente
        // Nota: El contenido del mensaje de error debe ser cargado desde PHP
        const modalHTML = `
            <div id="message-modal" class="${type}">
                <span class="icon">${type === 'success' ? '✅' : '❌'}</span>
                <p>${message}</p>
                <button class="close-btn" title="Cerrar">&times;</button>
            </div>
        `;

        // 3. Insertar el modal al final del body
        document.body.insertAdjacentHTML('beforeend', modalHTML);

        // 4. Obtener la referencia al nuevo modal
        const messageModal = document.getElementById('message-modal');
        const closeBtn = messageModal.querySelector('.close-btn');

        // 5. Función para mostrar y ocultar
        const showMessageModal = () => {
            // Mostrar el modal
            setTimeout(() => {
                messageModal.classList.add('visible');
            }, 10); // Pequeño delay para asegurar que se cargó
            
            // Ocultar automáticamente después de 6 segundos
            setTimeout(() => {
                messageModal.classList.remove('visible');
                // Remover el elemento del DOM después de la transición
                setTimeout(() => {
                    messageModal.remove();
                }, 700);
            }, 6000);
        };

        // 6. Listener para el botón de cerrar
        closeBtn.addEventListener('click', () => {
            messageModal.classList.remove('visible');
            setTimeout(() => {
                messageModal.remove();
            }, 700);
        });

        // 7. Disparar la visualización
        showMessageModal();
        
        // 8. LÓGICA DE REDIRECCIÓN A LA PESTAÑA CORRECTA EN CASO DE ERROR
        if (type === 'error') {
            let targetSection = ''; // Por defecto, no redirigir si no estamos seguros
            
            // Si el mensaje es el de usuario/contraseña incorrectos
            if (message.includes('Usuario o contraseña incorrectos')) {
                targetSection = 'login';
            } 
            // Si el mensaje es relacionado con el registro (contraseñas, usuario existente, etc.)
            else if (message.includes('Faltan campos') || 
                     message.includes('contraseñas no coinciden') || 
                     message.includes('ID de usuario') ||
                     message.includes('Error al crear la cuenta')) {
                targetSection = 'register';
            }

            if (targetSection) {
                const targetLink = document.querySelector(`.nav a[data-section="${targetSection}"]`);
                
                if (targetLink) {
                    // Dispara la lógica de navegación principal
                    setTimeout(() => {
                        targetLink.click();
                    }, 10); 
                }
            }
        }
    }
}


// ---------------------------------------------------
// LÓGICA DEL MODAL DE CONFIRMACIÓN DE ELIMINACIÓN
// (Usando el #community-modal revivido)
// ---------------------------------------------------

const showDeleteModalBtn = document.getElementById('show-delete-modal-btn');
const deleteModalOverlay = document.getElementById('community-modal-overlay');
const cancelDeleteBtn = document.getElementById('cancel-delete');
const modalCloseBtn = document.getElementById('community-close-btn');

if (showDeleteModalBtn && deleteModalOverlay) {
    
    // 1. Mostrar el modal al hacer clic en el botón de la comunidad
    showDeleteModalBtn.addEventListener('click', () => {
        deleteModalOverlay.classList.add('visible');
        
        // Enfocar el campo de contraseña dentro del modal para mejor UX
        const passwordInput = document.getElementById('modal-password');
        if(passwordInput) passwordInput.focus();
    });

    // 2. Función para Ocultar el modal
    const hideDeleteModal = () => {
        deleteModalOverlay.classList.remove('visible');
        // Limpiar el campo de contraseña por seguridad al cerrar
        const passwordInput = document.getElementById('modal-password');
        if(passwordInput) passwordInput.value = '';
    }

    // 3. Ocultar modal con el botón Cancelar
    cancelDeleteBtn.addEventListener('click', hideDeleteModal);

    // 4. Ocultar modal con el botón de cerrar (X)
    modalCloseBtn.addEventListener('click', hideDeleteModal);

    // 5. Ocultar modal al hacer clic fuera del contenido
    deleteModalOverlay.addEventListener('click', (e) => {
        // Si el click es directamente en el overlay (el fondo)
        if (e.target === deleteModalOverlay) {
            hideDeleteModal();
        }
    });
}