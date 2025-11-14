// JavaScript Principal - Portafolio Sergio Valbuena

(function() {
    'use strict';

    // ===========================
    // Utilidades
    // ===========================
    const utils = {
        throttle: function(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },

        debounce: function(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },

        isMobile: function() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        }
    };

    // ===========================
    // Inicialización
    // ===========================
    document.addEventListener('DOMContentLoaded', function() {
        initNavigation();
        initTypedEffect();
        initBackToTop();
        initAnimations();
        initContactForm();
        initSmoothScroll();
        initParallax();
        initLazyLoading();
        initMobileOptimizations();
        initConsoleMessage();
    });

    // ===========================
    // Navegación
    // ===========================
    function initNavigation() {
        const navbar = document.getElementById('navbar');
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');
        const navLinks = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('section');
        
        if (!navbar || !navToggle || !navMenu) return;

        // Efecto de scroll en navbar (throttled para mejor rendimiento)
        const handleScroll = utils.throttle(function() {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }, 10);

        window.addEventListener('scroll', handleScroll, { passive: true });
        
        // Alternar menú móvil
        navToggle.addEventListener('click', function() {
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        
        // Cerrar menú al hacer click en un enlace
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navToggle.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
        
        // Activar enlace según sección visible (throttled)
        const handleSectionScroll = utils.throttle(function() {
            let current = '';
            const scrollPosition = window.pageYOffset + 100;
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                const isActive = href.substring(1) === current;
                link.classList.toggle('active', isActive);
            });
        }, 100);

        window.addEventListener('scroll', handleSectionScroll, { passive: true });
    }
    
    // ===========================
    // Efecto Typed en Hero
    // ===========================
    function initTypedEffect() {
        const typedTextSpan = document.querySelector('.typed-text');
        const cursorSpan = document.querySelector('.cursor');
        
        if (!typedTextSpan || !cursorSpan) return;
        
        const textArray = [
            'Técnico en Sistemas',
            'Estudiante de Ingeniería',
            'Desarrollador Web',
            'Especialista en Reparación',
            'Profesional en TI'
        ];
        
        const typingDelay = 100;
        const erasingDelay = 50;
        const newTextDelay = 2000;
        let textArrayIndex = 0;
        let charIndex = 0;
        let timeoutId = null;
        
        function type() {
            if (charIndex < textArray[textArrayIndex].length) {
                cursorSpan.classList.add('typing');
                typedTextSpan.textContent += textArray[textArrayIndex].charAt(charIndex);
                charIndex++;
                timeoutId = setTimeout(type, typingDelay);
            } else {
                cursorSpan.classList.remove('typing');
                timeoutId = setTimeout(erase, newTextDelay);
            }
        }
        
        function erase() {
            if (charIndex > 0) {
                cursorSpan.classList.add('typing');
                typedTextSpan.textContent = textArray[textArrayIndex].substring(0, charIndex - 1);
                charIndex--;
                timeoutId = setTimeout(erase, erasingDelay);
            } else {
                cursorSpan.classList.remove('typing');
                textArrayIndex = (textArrayIndex + 1) % textArray.length;
                timeoutId = setTimeout(type, typingDelay + 1100);
            }
        }
        
        // Iniciar el efecto typed después de un retraso
        timeoutId = setTimeout(type, newTextDelay + 250);
        
        // Limpiar timeout si el componente se desmonta
        return function cleanup() {
            if (timeoutId) clearTimeout(timeoutId);
        };
    }
    
    // ===========================
    // Botón Volver Arriba
    // ===========================
    function initBackToTop() {
        const backToTop = document.getElementById('backToTop');
        if (!backToTop) return;
        
        const handleScroll = utils.throttle(function() {
            backToTop.classList.toggle('visible', window.scrollY > 300);
        }, 100);

        window.addEventListener('scroll', handleScroll, { passive: true });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // ===========================
    // Animación de entrada de elementos
    // ===========================
    function initAnimations() {
        if (!('IntersectionObserver' in window)) {
            // Fallback para navegadores sin soporte
            document.querySelectorAll('.info-card, .timeline-item, .experience-card, .skill-category, .soft-skill-item, .contact-card').forEach(element => {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            });
            return;
        }

        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observar elementos para animación
        const animatedElements = document.querySelectorAll(
            '.info-card, .timeline-item, .experience-card, .skill-category, .soft-skill-item, .contact-card'
        );
        
        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }
    
    // ===========================
    // Formulario de Contacto
    // ===========================
    function initContactForm() {
        const contactForm = document.getElementById('contactForm');
        if (!contactForm) return;
        
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Obtener valores del formulario
            const formData = {
                name: document.getElementById('name').value.trim(),
                email: document.getElementById('email').value.trim(),
                subject: document.getElementById('subject').value.trim(),
                message: document.getElementById('message').value.trim()
            };
            
            // Validación básica
            if (!formData.name || !formData.email || !formData.subject || !formData.message) {
                showNotification('Por favor, completa todos los campos', 'error');
                return;
            }
            
            // Validar email
            if (!validateEmail(formData.email)) {
                showNotification('Por favor, ingresa un email válido', 'error');
                return;
            }
            
            // Crear enlace mailto
            const emailBody = `Nombre: ${formData.name}\nEmail: ${formData.email}\n\nMensaje:\n${formData.message}`;
            const mailtoLink = `mailto:l.se@hotmail.com?subject=${encodeURIComponent(formData.subject)}&body=${encodeURIComponent(emailBody)}`;
            
            // Abrir cliente de correo
            window.location.href = mailtoLink;
            
            // Mostrar notificación de éxito
            showNotification('Abriendo cliente de correo...', 'success');
            
            // Limpiar formulario
            setTimeout(() => {
                contactForm.reset();
            }, 1000);
        });
    }
    
    // Función para validar email
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(String(email).toLowerCase());
    }
    
    // ===========================
    // Sistema de Notificaciones
    // ===========================
    function showNotification(message, type = 'info') {
        // Crear elemento de notificación
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        `;
        
        // Agregar estilos si no existen
        if (!document.getElementById('notification-styles')) {
            const style = document.createElement('style');
            style.id = 'notification-styles';
            style.textContent = `
                .notification {
                    position: fixed;
                    top: 100px;
                    right: 20px;
                    background: white;
                    padding: 1rem 1.5rem;
                    border-radius: 0.5rem;
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                    z-index: 9999;
                    animation: slideInRight 0.3s ease;
                    max-width: 350px;
                }
                
                .notification-success {
                    border-left: 4px solid #10b981;
                }
                
                .notification-success i {
                    color: #10b981;
                }
                
                .notification-error {
                    border-left: 4px solid #ef4444;
                }
                
                .notification-error i {
                    color: #ef4444;
                }
                
                .notification-info {
                    border-left: 4px solid #3b82f6;
                }
                
                .notification-info i {
                    color: #3b82f6;
                }
                
                @keyframes slideInRight {
                    from {
                        transform: translateX(400px);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                
                @keyframes slideOutRight {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(400px);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
        
        // Agregar al body
        document.body.appendChild(notification);
        
        // Remover después de 4 segundos
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 4000);
    }
    
    // ===========================
    // Smooth Scroll para todos los enlaces internos
    // ===========================
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#' || href === '#!') {
                    e.preventDefault();
                    return;
                }
                
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: Math.max(0, offsetTop),
                        behavior: 'smooth'
                    });
                }
            });
        });
    }
    
    // ===========================
    // Efecto parallax en hero (sutil)
    // ===========================
    function initParallax() {
        const heroBackground = document.querySelector('.hero-background');
        if (!heroBackground) return;
        
        const handleParallax = utils.throttle(function() {
            const scrolled = window.pageYOffset;
            if (scrolled < window.innerHeight) {
                const rate = scrolled * 0.5;
                heroBackground.style.transform = `translateY(${rate}px)`;
            }
        }, 10);

        window.addEventListener('scroll', handleParallax, { passive: true });
    }
    
    // ===========================
    // Carga diferida de imágenes
    // ===========================
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        if (images.length === 0) return;
        
        if (!('IntersectionObserver' in window)) {
            // Fallback para navegadores sin soporte
            images.forEach(img => {
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
            });
            return;
        }
        
        const imageObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.getAttribute('data-src');
                    img.removeAttribute('data-src');
                    imageObserver.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px'
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
    
    // ===========================
    // Optimizaciones móviles
    // ===========================
    function initMobileOptimizations() {
        if (utils.isMobile()) {
            document.body.classList.add('mobile-device');
        }
        
        // Prevenir zoom en inputs (iOS) - solo si es necesario
        if (utils.isMobile()) {
            const viewport = document.querySelector('meta[name=viewport]');
            if (viewport) {
                const inputs = document.querySelectorAll('input, textarea');
                inputs.forEach(element => {
                    element.addEventListener('focus', function() {
                        if (window.innerWidth < 768) {
                            viewport.setAttribute('content', 'width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no');
                        }
                    });
                    
                    element.addEventListener('blur', function() {
                        viewport.setAttribute('content', 'width=device-width, initial-scale=1.0');
                    });
                });
            }
        }
    }
    
    // ===========================
    // Mensaje en consola
    // ===========================
    function initConsoleMessage() {
        console.log('%cHola', 'font-size: 20px; color: #2563eb; font-weight: bold;');
        console.log('%cGracias por visitar mi portafolio. Este sitio fue desarrollado con PHP, HTML, CSS y JavaScript.', 'font-size: 14px; color: #64748b;');
        console.log('%c¿Interesado en colaborar? Contáctame: l.se@hotmail.com', 'font-size: 14px; color: #10b981;');
    }
    
})();

// ===========================
// Funciones de utilidad global
// ===========================

// Función para copiar texto al portapapeles
function copyToClipboard(text) {
    if (!navigator.clipboard) {
        // Fallback para navegadores antiguos
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.opacity = '0';
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            showNotification('Copiado al portapapeles', 'success');
        } catch (err) {
            showNotification('Error al copiar', 'error');
        }
        document.body.removeChild(textArea);
        return;
    }
    
    navigator.clipboard.writeText(text).then(function() {
        showNotification('Copiado al portapapeles', 'success');
    }, function() {
        showNotification('Error al copiar', 'error');
    });
}

// Función para descargar CV (cuando esté disponible)
function downloadCV() {
    showNotification('La descarga del CV estará disponible próximamente', 'info');
}
