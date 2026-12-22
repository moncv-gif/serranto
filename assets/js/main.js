/**
 * SERRANTO - Landing page interactions
 * - Mobile nav
 * - Active nav link on scroll
 * - Reveal on scroll
 * - Contact form -> WhatsApp message
 */
(() => {
    const header = document.getElementById('site-header');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const navLinks = Array.from(document.querySelectorAll('.nav-link'));

    // ---------- Mobile nav ----------
    function openNav() {
        navMenu.classList.add('is-open');
        navToggle.classList.add('is-open');
        navToggle.setAttribute('aria-expanded', 'true');
        navToggle.setAttribute('aria-label', 'Cerrar menú');
    }
    function closeNav() {
        navMenu.classList.remove('is-open');
        navToggle.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Abrir menú');
    }

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.contains('is-open');
            isOpen ? closeNav() : openNav();
        });

        navLinks.forEach(link => link.addEventListener('click', closeNav));

        document.addEventListener('click', (e) => {
            if (!navMenu.classList.contains('is-open')) return;
            if (header.contains(e.target)) return;
            closeNav();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeNav();
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 960) closeNav();
        });
    }

    // ---------- Header shadow ----------
    function syncHeader() {
        if (!header) return;
        header.style.boxShadow = window.scrollY > 10 ? '0 6px 20px rgba(0,0,0,0.06)' : 'none';
    }
    window.addEventListener('scroll', syncHeader, { passive: true });
    syncHeader();

    // ---------- Active nav link ----------
    const sections = Array.from(document.querySelectorAll('section[id]'));
    function syncActiveLink() {
        const offset = 140;
        let currentId = '';
        sections.forEach(section => {
            const top = section.offsetTop - offset;
            const bottom = top + section.offsetHeight;
            if (window.scrollY >= top && window.scrollY < bottom) {
                currentId = section.getAttribute('id');
            }
        });
        navLinks.forEach(link => {
            const href = link.getAttribute('href') || '';
            const matches = href === '#' + currentId;
            link.classList.toggle('active', matches);
        });
    }
    window.addEventListener('scroll', syncActiveLink, { passive: true });
    syncActiveLink();

    // ---------- Reveal on scroll ----------
    const revealTargets = [
        '.service-card',
        '.complementary-card',
        '.process-card',
        '.about-media',
        '.about-content',
        '.contact-info',
        '.contact-form',
        '.banner-inner'
    ];
    const revealEls = Array.from(document.querySelectorAll(revealTargets.join(',')));
    revealEls.forEach(el => el.classList.add('reveal'));

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(el => observer.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('is-visible'));
    }

    // ---------- Contact form ----------
    const form = document.getElementById('contactForm');
    const feedback = document.getElementById('formFeedback');

    function getField(name) {
        return form ? form.querySelector('[name="' + name + '"]') : null;
    }
    function showError(name, message) {
        const field = getField(name);
        if (!field) return;
        const wrap = field.closest('.field');
        if (wrap) wrap.classList.add('has-error');
        let err = wrap ? wrap.querySelector('.field-error') : null;
        if (!err && wrap) {
            err = document.createElement('span');
            err.className = 'field-error';
            wrap.appendChild(err);
        }
        if (err) err.textContent = message;
    }
    function clearErrors() {
        if (!form) return;
        form.querySelectorAll('.has-error').forEach(el => el.classList.remove('has-error'));
        form.querySelectorAll('.field-error').forEach(el => el.textContent = '');
        if (feedback) { feedback.textContent = ''; feedback.className = 'form-feedback'; }
    }
    function isEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            clearErrors();

            const nombre = (getField('nombre').value || '').trim();
            const correo = (getField('correo').value || '').trim();
            const telefono = (getField('telefono').value || '').trim();
            const servicio = (getField('servicio').value || '').trim();
            const mensaje = (getField('mensaje').value || '').trim();

            let ok = true;
            if (!nombre) { showError('nombre', 'Ingresa tu nombre.'); ok = false; }
            if (!correo) { showError('correo', 'Ingresa tu correo.'); ok = false; }
            else if (!isEmail(correo)) { showError('correo', 'Ingresa un correo válido.'); ok = false; }
            if (!telefono) { showError('telefono', 'Ingresa tu teléfono.'); ok = false; }
            if (!servicio) { showError('servicio', 'Selecciona un servicio.'); ok = false; }
            if (!mensaje) { showError('mensaje', 'Cuéntanos cómo podemos ayudarte.'); ok = false; }

            if (!ok) {
                if (feedback) {
                    feedback.textContent = 'Por favor completa los campos marcados.';
                    feedback.classList.add('is-error');
                }
                return;
            }

            const text = [
                'Hola, me gustaría solicitar información.',
                '',
                'Nombre: ' + nombre,
                'Correo: ' + correo,
                'Teléfono: ' + telefono,
                'Servicio de interés: ' + servicio,
                'Mensaje: ' + mensaje
            ].join('\n');

            // Número de WhatsApp tomado del enlace del botón flotante / contacto.
            const waLink = document.querySelector('.whatsapp-float');
            const href = waLink ? waLink.getAttribute('href') : '';
            const match = href.match(/wa\.me\/(\d+)/);
            const phone = match ? match[1] : '520000000000';

            const url = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(text);
            window.open(url, '_blank', 'noopener');

            if (feedback) {
                feedback.textContent = 'Listo. Se abrió WhatsApp con tu mensaje para enviarlo.';
                feedback.classList.add('is-success');
            }
            form.reset();
        });
    }
})();
