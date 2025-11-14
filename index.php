<?php
// Incluir archivo de configuración
require_once 'includes/config.php';

// Cargar datos del CV
$cv = getCV();
$personal = $cv['personal'];
$educacion = $cv['educacion'];
$experiencia = $cv['experiencia'];
$habilidades = $cv['habilidades_tecnicas'];
$habilidadesBlandas = $cv['habilidades_blandas'];
$referencias = $cv['referencias'];
$infoAdicional = $cv['informacion_adicional'];

// Incluir header
include 'includes/header.php';
?>

<!-- Sección Hero -->
<section class="hero" id="home">
    <div class="hero-background"></div>
    <div class="hero-content">
        <div class="hero-text">
            <h1 class="hero-title">
                <span class="greeting">Hola, soy</span>
                <span class="name"><?php echo sanitize($personal['nombres'] . ' ' . $personal['apellidos']); ?></span>
            </h1>
            <p class="hero-subtitle">
                <span class="typed-text"></span>
                <span class="cursor">&nbsp;</span>
            </p>
            <p class="hero-description"><?php echo sanitize($personal['perfil']); ?></p>
            <div class="hero-buttons">
                <a href="#contact" class="btn btn-primary" aria-label="Ir a la sección de contacto">Contáctame</a>
                <a href="#about" class="btn btn-secondary" aria-label="Conocer más sobre mí">Conoce más</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="image-frame">
                <div class="profile-placeholder">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-indicator">
        <a href="#about" aria-label="Desplazarse a la sección sobre mí">
            <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </a>
    </div>
</section>

<!-- Sección Sobre Mí -->
<section class="about section" id="about">
    <div class="container">
        <h2 class="section-title">Sobre Mí</h2>
        <div class="section-divider"></div>
        
        <div class="about-content">
            <div class="about-info">
                <div class="info-card">
                    <div class="card-header">
                        <h3>Información Personal</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-row">
                            <span class="info-label">Nombre Completo:</span>
                            <span class="info-value"><?php echo sanitize($personal['nombres'] . ' ' . $personal['apellidos']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Fecha de Nacimiento:</span>
                            <span class="info-value"><?php echo sanitize($personal['fecha_nacimiento']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Ubicación:</span>
                            <span class="info-value"><?php echo sanitize($personal['ciudad']); ?></span>
                        </div>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span class="info-value">
                            <a href="mailto:<?php echo sanitize($personal['email']); ?>" aria-label="Enviar correo electrónico">
                                <?php echo sanitize($personal['email']); ?>
                            </a>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Teléfono:</span>
                        <span class="info-value">
                            <a href="tel:<?php echo sanitize($personal['telefono_movil']); ?>" aria-label="Llamar por teléfono">
                                <?php echo sanitize($personal['telefono_movil']); ?>
                            </a>
                        </span>
                    </div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="card-header">
                        <h3>Perfil Profesional</h3>
                    </div>
                    <div class="card-body">
                        <p class="profile-text"><?php echo sanitize($personal['perfil']); ?></p>
                        <div class="quick-facts">
                            <div class="fact-item">
                                <i class="fas fa-graduation-cap"></i>
                                <div>
                                    <h4>Educación</h4>
                                    <p>7° Semestre Ing. Sistemas</p>
                                </div>
                            </div>
                            <div class="fact-item">
                                <i class="fas fa-laptop-code"></i>
                                <div>
                                    <h4>Especialización</h4>
                                    <p>Desarrollo Web y Sistemas</p>
                                </div>
                            </div>
                            <div class="fact-item">
                                <i class="fas fa-tools"></i>
                                <div>
                                    <h4>Experiencia</h4>
                                    <p>7+ años en TI</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección Educación -->
<section class="education section section-alt" id="education">
    <div class="container">
        <h2 class="section-title">Formación Académica</h2>
        <div class="section-divider"></div>
        
        <div class="timeline">
            <?php foreach($educacion as $index => $edu): ?>
            <div class="timeline-item <?php echo $index % 2 == 0 ? 'timeline-left' : 'timeline-right'; ?>">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <div class="timeline-card">
                        <div class="timeline-header">
                            <h3><?php echo sanitize($edu['titulo']); ?></h3>
                            <span class="timeline-badge <?php echo $edu['estado'] == 'En curso' ? 'badge-active' : 'badge-completed'; ?>">
                                <?php echo sanitize($edu['estado']); ?>
                            </span>
                        </div>
                        <h4 class="timeline-institution">
                            <i class="fas fa-university" aria-hidden="true"></i>
                            <?php echo sanitize($edu['institucion']); ?>
                        </h4>
                        <p class="timeline-level"><?php echo sanitize($edu['nivel']); ?></p>
                        <?php if(isset($edu['semestre'])): ?>
                        <p class="timeline-semester">
                            <i class="fas fa-book" aria-hidden="true"></i>
                            <?php echo sanitize($edu['semestre']); ?>
                        </p>
                        <?php endif; ?>
                        <p class="timeline-period">
                            <i class="fas fa-calendar" aria-hidden="true"></i>
                            <?php echo sanitize($edu['periodo']); ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Sección Experiencia -->
<section class="experience section" id="experience">
    <div class="container">
        <h2 class="section-title">Experiencia Laboral</h2>
        <div class="section-divider"></div>
        
        <div class="experience-grid">
            <?php foreach($experiencia as $exp): ?>
            <div class="experience-card">
                <div class="experience-header">
                    <div class="experience-icon" aria-hidden="true">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="experience-title">
                        <h3><?php echo sanitize($exp['cargo']); ?></h3>
                        <h4><?php echo sanitize($exp['empresa']); ?></h4>
                    </div>
                </div>
                
                <div class="experience-meta">
                    <span class="meta-item">
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                        <?php echo sanitize($exp['periodo']); ?>
                    </span>
                    <span class="meta-item">
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        <?php echo sanitize($exp['ciudad']); ?>
                    </span>
                </div>
                
                <?php if(isset($exp['jefe'])): ?>
                <div class="experience-reference">
                    <p>
                        <strong>Supervisor:</strong> <?php echo sanitize($exp['jefe']); ?>
                        (<?php echo sanitize($exp['cargo_jefe']); ?>)
                    </p>
                </div>
                <?php endif; ?>
                
                <div class="experience-functions">
                    <h5>Funciones:</h5>
                    <ul>
                        <?php foreach($exp['funciones'] as $funcion): ?>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <?php echo sanitize($funcion); ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <?php if(isset($exp['logros']) && count($exp['logros']) > 0): ?>
                <div class="experience-achievements">
                    <h5>Logros:</h5>
                    <ul>
                        <?php foreach($exp['logros'] as $logro): ?>
                        <li>
                            <i class="bi bi-star-fill" aria-hidden="true"></i>
                            <?php echo sanitize($logro); ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Sección Habilidades -->
<section class="skills section section-alt" id="skills">
    <div class="container">
        <h2 class="section-title">Habilidades y Competencias</h2>
        <div class="section-divider"></div>
        
        <div class="skills-wrapper">
            <div class="technical-skills">
                <h3 class="skills-subtitle">
                    <i class="fas fa-code" aria-hidden="true"></i>
                    Habilidades Técnicas
                </h3>
                <div class="skills-grid">
                    <?php foreach($habilidades as $categoria => $items): ?>
                    <div class="skill-category">
                        <h4><?php echo sanitize($categoria); ?></h4>
                        <div class="skill-tags">
                            <?php foreach($items as $item): ?>
                            <span class="skill-tag"><?php echo sanitize($item); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="soft-skills">
                <h3 class="skills-subtitle">
                    <i class="fas fa-users" aria-hidden="true"></i>
                    Habilidades Blandas
                </h3>
                <div class="soft-skills-grid">
                    <?php foreach($habilidadesBlandas as $habilidad): ?>
                    <div class="soft-skill-item">
                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                        <span><?php echo sanitize($habilidad); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección Contacto -->
<section class="contact section" id="contact">
    <div class="container">
        <h2 class="section-title">Contacto</h2>
        <div class="section-divider"></div>
        
        <div class="contact-wrapper">
            <div class="contact-info">
                <div class="contact-card">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <h3>Email</h3>
                    <p><a href="mailto:<?php echo sanitize($personal['email']); ?>" aria-label="Enviar correo electrónico"><?php echo sanitize($personal['email']); ?></a></p>
                </div>
                
                <div class="contact-card">
                    <i class="fas fa-phone" aria-hidden="true"></i>
                    <h3>Teléfono</h3>
                    <p><a href="tel:<?php echo sanitize($personal['telefono_movil']); ?>" aria-label="Llamar por teléfono"><?php echo sanitize($personal['telefono_movil']); ?></a></p>
                </div>
                
                <div class="contact-card">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                    <h3>Ubicación</h3>
                    <p><?php echo sanitize($personal['ciudad']); ?></p>
                </div>
                
                <div class="contact-card">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                    <h3>Disponibilidad</h3>
                    <p><?php echo sanitize($infoAdicional['disponibilidad']); ?></p>
                </div>
            </div>
            
            <div class="contact-form-container">
                <form class="contact-form" id="contactForm">
                    <div class="form-group">
                        <label for="name">Nombre</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Asunto</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Mensaje</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block" aria-label="Enviar mensaje de contacto">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        Enviar Mensaje
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
// Incluir footer
include 'includes/footer.php';
?>
