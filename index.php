<?php 
// 1. CONFIGURACIÓN ROBUSTA DE SESIÓN (La clave de la solución)
// Esto asegura que la sesión sea compatible con indexvid.php y login.php
session_set_cookie_params(['path' => '/', 'samesite' => 'Lax']);
session_start(); 

include("conexion.php"); 

// Obtener los datos del usuario logueado
$current_nickname = '';
$user_logged_in = false;
$username_id = ''; // Será el 'username' (ID de texto)

if (isset($_SESSION['usuario'])) {
    $user_logged_in = true;
    $username_id = $_SESSION['usuario'];
    
    // Consultar la base de datos para obtener el nickname actual
    // USANDO PDO (Manteniendo tu código actualizado)
    try {
        $stmt_user = $pdo->prepare("SELECT nickname FROM users WHERE username = ? LIMIT 1");
        $stmt_user->execute([$username_id]);
        $user_data = $stmt_user->fetch();

        if ($user_data) {
            $current_nickname = $user_data['nickname'];
        }
    } catch (PDOException $e) {
        // Manejar error si la consulta falla, pero no detener la página
        error_log("Error al buscar nickname: " . $e->getMessage());
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Coathli's Faith — Portal oficial</title>
  <meta name="description" content="Noticias, lore y comunidad del juego Coathli's Faith." />
  <link rel="preconnect" href="https://fonts.gstatic.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="portal_styles.css" />
</head>
<body>
  <header class="site-header">
    <div class="brand">
      <img src="../img/Logo.png" alt="Coathli's Faith" class="logo" />
      <h1>Coathli's Faith</h1>
    </div>
    <nav class="nav">
      <a href="#" data-section="home" class="active">Inicio</a>
      <a href="#" data-section="lore">Lore</a>
      <a href="#" data-section="media">Multimedia</a>
      <a href="#" data-section="community">Comunidad</a>
      
      <?php if (!isset($_SESSION['usuario'])): ?>
        <a href="#" data-section="login">Iniciar sesión</a>
        <a href="#" data-section="register">Registrarse</a>
      <?php else: ?>
        <a href="#" data-section="account">Mi Cuenta</a>
        <form action="logout.php" method="POST" style="display:inline;">
          <button type="submit" class="btn logout-btn">Cerrar sesión</button>
        </form>
      <?php endif; ?>
    </nav>
  </header>

  <main id="content">
    <?php 
    // --- MANEJO DE MENSAJES DE ALERTA ---
    
    // 1. INICIALIZACIÓN
    $modal_message = '';
    $modal_type = ''; // 'success' o 'error'

    // 2. Verificar si hay mensajes en la sesión (Modal)
    if (isset($_SESSION['success_modal']) && $_SESSION['success_modal'] !== '') {
        $modal_message = $_SESSION['success_modal'];
        $modal_type = 'success';
        unset($_SESSION['success_modal']);
    } elseif (isset($_SESSION['error_modal']) && $_SESSION['error_modal'] !== '') {
        $modal_message = $_SESSION['error_modal'];
        $modal_type = 'error';
        unset($_SESSION['error_modal']);
    }
    
    // 3. Mensajes estáticos (Ahora vacío, ya que todos usan el modal)
    $static_messages = [];
    
    foreach ($static_messages as $key => $type) {
        if (isset($_SESSION[$key]) && $_SESSION[$key] !== '') {
            echo '<div class="alert ' . $type . '" style="margin-top: 10px;">' . $_SESSION[$key] . '</div>';
            unset($_SESSION[$key]);
        }
    }
    ?>
    
    <div 
        id="modal-trigger" 
        data-message="<?php echo htmlspecialchars($modal_message); ?>" 
        data-type="<?php echo htmlspecialchars($modal_type); ?>"
        style="display: none;">
    </div>
    
    <section id="home" class="section visible">
      <div class="hero">
        <div class="hero-text">
          <h2>No hay odio como el amor cristiano</h2>
          <p>Acompaña a Coatli en su travesía, descubriendo misterios de décadas, horrores que se pasean libremente entre los pasillos y la manera de continuar aun en las situaciones más difíciles </p>
          <a class="btn primary" href="#news">Ver novedades</a>
        </div>
        <div class="hero-media">
            <video src="../videos/trailerPRUEBA.mp4" controls loop poster="../img/miniaturaTrailerPRUEBA.webp" title="Trailer oficial de Coathli's Faith" style="width: 100%;" ></video>
        </div>
      </div>
      <?php if ($user_logged_in) : ?>
        <div class="game-access">
          <h3>Bienvenido, <?php echo htmlspecialchars($current_nickname ? $current_nickname : $username_id); ?></h3>
          <a href="../HTML/index.html" class="btn secondary">Acceder al juego</a>
        </div>
      <?php endif; ?>
      <div id="news" class="news-inline">
       
        <div class="news-grid">
          <article class="news-item">
            
          </article>
          <article class="news-item">
            <h3>Detalles de las novedades</h3>
            <p>Implementamos diálogos con audios de voz y mejoramos la UX. Logramos la fusión de bases de datos y corregimos fallos críticos de guardado. Se completaron fondos detallados y se optimizaron las animaciones de personajes clave, como Coatli y la Madre Superiora. Retos Superados: Se resolvió la compleja integración de datos (fusión de bases) y un bug de flasheo en cinemáticas.</p>
          </article>
        </div>
      </div>
    </section>

<section id="lore" class="section">
    <h2>Lore: Coatli's Faith</h2>
    
    <div class="lore-intro-card animate-fadeUp">
        <h3>El Peso de la Fe</h3>
        <p>
            En un México atrapado en la década de los 70, donde la tradición y el misticismo se entrelazan, 
            los muros de un antiguo convento guardan secretos que jamás debieron ser perturbados. 
            Lo que comienza como una búsqueda de redención pronto se convierte en una lucha por la supervivencia 
            contra horrores que desafían toda lógica divina. Entre rezos y sombras, la línea entre la santidad 
            y la locura se desvanece. ¿Podrá la fe mantenerse firme cuando el mismo cielo parece haber callado?
        </p>
    </div>
    <div class="lore-container">

        <article class="lore-character animate-fadeUp">
            <img src="coatli-parada.png" alt="Coatli" class="character-image"/>
            <div class="character-info">
                <h3>Coatli - Desafiante y problemática</h3>
                <p class="character-description"> Pese a que las pérdidas han manchado la vida de Coatli, ella continua tercamente. </p>
                
                <p class="full-description hidden">
                    Despues de la muerte de su padre, Coatli se enfrenta al rechazo de la sociedad de un Mexico ambientado en los años 70, ¿Su espiritu indomable bastara para continuar?
                </p>
                <a class="btn outline small toggle-btn" href="#">Leer mas</a>
            </div>
        </article>

        <article class="lore-character animate-fadeUp">
            <img src="evaActo2_1.png" alt="Eva" class="character-image"/> 
            <div class="character-info">
                <h3>Eva - Una joven devota y determinada</h3>
                <p class="character-description"> La fiel devocion de esta joven esconde grandes inseguridades</p>
                
                <p class="full-description hidden">
                    Criada para ser una muchacha de bien, Eva aspira a ser todo lo que su familia espera de ella, pero tambien hay algo que la llama, un poder en su interior. ¿Escuchara este llamado o continuara con su destino autoimpuesto?
                </p>
                <a class="btn outline small toggle-btn" href="#">Leer mas</a>
            </div>
        </article>
        
    </div>
</section>

    <section id="media" class="section">
    <h2>Multimedia 🎬</h2>
    <div class="media-grid">
        <video src="cinematica-inicio.mp4" controls loop poster="../img/miniaturaVideoPRUEBA.webp" title="Gameplay preview" style="width: 100%; grid-column: span 2;"></video>
        
        <audio controls title="Música o Efecto de Sonido" style="width: 100%; grid-column: span 2; margin-top: 15px;">
            <source src="Tema_inicio.mp3" type="audio/mpeg">
            Tu navegador no soporta el elemento de audio.
        </audio>
        
        <img src="coatli-parada.png" alt="Artwork 1" />
        <img src="evaActo2_1.png" alt="Artwork 2" />
    </div>
</section>

    <section id="community" class="section">
      <h2>Comunidad 🤝</h2>
      
      <div class="community-container">
        <p style="text-align: center; margin-bottom: 30px;">
          Únete a la conversación, sigue nuestras redes sociales y gestiona tu perfil.
        </p>
        
        <?php if ($user_logged_in): ?>
          <div class="login-box animate-fadeIn" style="margin-bottom: 30px;">
            <h3>Actualizar Nickname</h3>
            <p style="color: var(--muted); font-size: 14px;">Tu Nickname actual es: <strong><?php echo htmlspecialchars($current_nickname ? $current_nickname : $username_id); ?></strong></p>
            <form action="edit_nickname.php" method="POST">
              <input type="text" name="new_nickname" placeholder="Nuevo Nick name" value="<?php echo htmlspecialchars($current_nickname); ?>" required >
              <button type="submit" class="btn primary">Guardar Nickname</button>
            </form>
          </div>
          
          <div class="login-box animate-fadeIn" style="margin-top: 24px; border-color: var(--accent);">
            <h3>Eliminar Cuenta</h3>
            <p style="color: var(--muted); font-size: 14px;">Esta acción es permanente y no se puede deshacer. Por seguridad, te pediremos la contraseña en la ventana de confirmación.</p>
            <button type="button" class="btn primary" id="show-delete-modal-btn" style="background: #a33; border-color: #a33;">Eliminar cuenta</button>
          </div>
        <?php else: ?>
          <div class="login-box animate-fadeIn">
            <p style="text-align: center;">Inicia sesión o regístrate para gestionar tu cuenta y unirte a nuestra comunidad.</p>
            <a href="#" data-section="login" class="btn primary" style="margin-top: 15px;">Iniciar sesión</a>
          </div>
        <?php endif; ?>
        
        </div>
    </section>

    <section id="login" class="section">
      <h2>Iniciar sesión</h2>
      <div class="login-box animate-fadeIn">
        <form action="login.php" method="POST">
          <input type="text" name="username" placeholder="ID de usuario (Username)" required>
          <input type="password" name="password" placeholder="Contraseña" required>
          <button type="submit" class="btn primary">Entrar</button>
        </form>
        <p class="form-footer">¿Aún no tienes cuenta? <a href="#" data-section="register">Regístrate aquí</a></p>
      </div>
    </section>

    <section id="register" class="section">
      <h2>Registrarse</h2>
      <div class="login-box animate-fadeIn">
        <form action="register.php" method="POST">
          <input type="text" name="username" placeholder="ID de usuario (Único)" required>
          <input type="text" name="nickname" placeholder="Nickname (Nombre en el juego)" required>
          <input type="password" name="password" placeholder="Contraseña" required>
          <input type="password" name="password_confirm" placeholder="Confirmar Contraseña" required>
          <button type="submit" class="btn primary">Crear cuenta</button>
        </form>
        <p class="form-footer">¿Ya tienes cuenta? <a href="#" data-section="login">Inicia sesión</a></p>
      </div>
    </section>

    <section id="account" class="section">
      <h2>Mi Cuenta (Perfil de Juego)</h2>
      <?php if ($user_logged_in): ?>
        <div class="login-box animate-fadeIn">
          <p>Esta sección estará disponible próximamente para mostrar estadísticas, logros y más detalles de tu progreso en Coathli's Faith.</p>
          <p style="margin-top: 15px; color: var(--accent-2);">Para cambiar tu Nickname o eliminar tu cuenta, por favor visita la sección **Comunidad**.</p>
        </div>
      <?php else: ?>
        <p>Debes iniciar sesión para ver los detalles de tu cuenta.</p>
      <?php endif; ?>
    </section>

  </main>

  <footer class="site-footer">
    <div class="footer-grid">
      <div class="footer-brand">
        <h4>Coathli's Faith</h4>
        <p style="color: var(--muted);">Creado por Evil glare studios.</p>
      </div>
      <div>
        <h5>Legal</h5>
        <ul>
          <li><a href="#">Términos</a></li>
          <li><a href="#">Privacidad</a></li>
          <li><a href="#">Contacto</a></li>
          <li><a href="creditos.html">Créditos</a></li> 
        </ul>
      </div>
      <div>
        <h5>Síguenos</h5>
        <ul class="social">
          <li><a href="#">YouTube</a></li>
          <li><a href="#">X / Twitter</a></li>
          <li><a href="#">Instagram</a></li>
        </ul>
      </div>
    </div>
    <small>© 2025 Coathli's Faith</small>
  </footer>

  <?php if (!$user_logged_in): ?>
    <div id="prompt-modal">
        <p style="margin: 0; flex-grow: 1;">
            <strong>¿Aún no eres de nuestra comunidad?</strong><br>
            Inicia sesión o regístrate para unirte. ¡Tendrás acceso al juego!
        </p>
        <div class="prompt-actions">
            <a href="#" data-section="login" class="btn outline small" id="prompt-login-btn">Iniciar sesión</a>
            <a href="#" data-section="register" class="btn primary small" id="prompt-register-btn">Registrarse</a>
        </div>
        <button id="prompt-close-btn" title="Cerrar modal">&times;</button>
    </div>
  <?php endif; ?>
  
  <div id="community-modal-overlay">
      <div id="community-modal">
          <button id="community-close-btn" class="modal-close-btn">&times;</button>
          <h3 class="modal-title"> ¡ALERTA DE ELIMINACIÓN DE CUENTA!</h3>
          <p class="modal-message">
              Esta acción es permanente e irreversible. Si continúas, perderás todo tu progreso y acceso al juego.
          </p>
          <form id="confirmation-form" action="delete_account.php" method="POST">
              <label for="modal-password" style="display: block; margin-bottom: 5px; color: var(--muted);">Ingresa tu contraseña para confirmar:</label>
              <input type="password" id="modal-password" name="password" placeholder="Contraseña" required>
              <div class="modal-actions" style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                  <button type="button" class="btn outline" id="cancel-delete">Cancelar</button>
                  <button type="submit" class="btn primary delete-btn" style="background: #a33; border-color: #a33;">Sí, eliminar permanentemente</button>
              </div>
          </form>
      </div>
  </div>

<script src="portal_script.js"></script>

</body>
</html>