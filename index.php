<?php
include __DIR__ . '/includes/data.php';
$page_title = $site['name'] . ' | Consultoría Administrativa y Gestión Legal';
$page_description = $site['description'];
include __DIR__ . '/includes/header.php';
?>

<main>
    <!-- HERO / INICIO -->
    <section class="hero" id="inicio">
        <div class="hero-overlay"></div>
        <div class="container hero-inner">
            <div class="hero-content">
                <p class="eyebrow hero-eyebrow"><?php echo htmlspecialchars($hero['eyebrow']); ?></p>
                <h1 class="hero-title"><?php echo $hero['title']; ?></h1>
                <p class="hero-subtitle"><?php echo htmlspecialchars($hero['subtitle']); ?></p>
                <div class="hero-actions">
                    <a class="btn" href="<?php echo htmlspecialchars($hero['cta_primary']['href']); ?>"><?php echo htmlspecialchars($hero['cta_primary']['label']); ?></a>
                    <a class="btn btn-outline-light" href="<?php echo htmlspecialchars($hero['cta_secondary']['href']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($hero['cta_secondary']['label']); ?></a>
                </div>
                <div class="hero-trust">
                    <?php foreach ($hero['trust'] as $item): ?>
                        <span class="trust-item"><span class="trust-dot" aria-hidden="true"></span><?php echo htmlspecialchars($item); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICIOS -->
    <section class="section section-cream" id="servicios">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Nuestros servicios</p>
                <h2>Soluciones para impulsar tu empresa</h2>
                <div class="heading-line"></div>
                <p class="section-lead">Asesoría profesional y acompañamiento integral para la gestión, el cumplimiento y el crecimiento de tu negocio.</p>
            </div>

            <div class="services-grid">
                <?php foreach ($services_main as $service): ?>
                    <article class="service-card">
                        <div class="service-num"><?php echo htmlspecialchars($service['num']); ?></div>
                        <h3 class="service-title"><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p class="service-desc"><?php echo htmlspecialchars($service['desc']); ?></p>
                        <ul class="service-list">
                            <?php foreach ($service['items'] as $item): ?>
                                <li><?php echo htmlspecialchars($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="complementary-block">
                <div class="complementary-header">
                    <p class="eyebrow">Servicios complementarios</p>
                    <h3>Más capacidades para acompañarte</h3>
                </div>
                <div class="complementary-grid">
                    <?php foreach ($services_complementary as $service): ?>
                        <div class="complementary-card">
                            <span class="complementary-icon" aria-hidden="true">✦</span>
                            <div>
                                <h4><?php echo htmlspecialchars($service['title']); ?></h4>
                                <p><?php echo htmlspecialchars($service['desc']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>


    <!-- NOSOTROS -->
    <section class="section section-cream" id="nosotros">
        <div class="container about-grid">
            <div class="about-media">
                <img src="<?php echo htmlspecialchars($about['image']); ?>" alt="<?php echo htmlspecialchars($about['image_alt']); ?>" class="about-img" loading="lazy">
                <div class="about-badge">
                    <span class="about-badge-top">SERRANTO</span>
                    <span class="about-badge-bottom">Aliado estratégico</span>
                </div>
            </div><div class="about-content">
<p class="eyebrow"><?php echo htmlspecialchars($about['eyebrow']); ?></p>
                <h2 class="about-title"><?php echo htmlspecialchars($about['title']); ?></h2>
                <?php foreach ($about['paragraphs'] as $paragraph): ?>
                    <p class="about-text"><?php echo $paragraph; ?></p>
                <?php endforeach; ?>
                <div class="values-grid">
                    <?php foreach ($about['values'] as $value): ?>
                        <div class="value-item">
                            <h3><?php echo htmlspecialchars($value['title']); ?></h3>
                            <p><?php echo htmlspecialchars($value['desc']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- BANNER CTA -->
    <section class="banner-cta">
        <div class="container banner-inner">
            <p class="eyebrow eyebrow-light">SERRANTO S.A. DE C.V.</p>
            <h2>Nosotros nos encargamos de la gestión. <span class="text-gold">Tú concéntrate en hacer crecer tu empresa.</span></h2>
            <p class="banner-text">Permítenos acompañarte con soluciones administrativas, corporativas y legales diseñadas para tu negocio.</p>
            <a class="btn" href="#contacto">Agendar asesoría</a>
        </div>
    </section>

    <!-- CONTACTO -->
    <section class="section section-cream" id="contacto">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Contacto</p>
                <h2>Hablemos de tu proyecto</h2>
                <div class="heading-line"></div>
                <p class="section-lead">Cuéntanos qué necesitas. Estamos listos para ayudarte con una solución a la medida.</p>
            </div>

            <div class="contact-grid">
                <div class="contact-info">
                    <h3 class="contact-info-title">Construyamos soluciones para tu empresa.</h3>
                    <p class="contact-info-text">Contáctanos para recibir información sobre nuestros servicios profesionales. Te respondemos con atención personalizada.</p>

                    <div class="contact-details">
                        <div class="contact-detail">
                            <span class="contact-detail-label">Correo electrónico</span>
                            <a class="contact-detail-value" href="mailto:<?php echo htmlspecialchars($contact['email']); ?>"><?php echo htmlspecialchars($contact['email']); ?></a>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-detail-label">Teléfono / WhatsApp</span>
                            <a class="contact-detail-value" href="https://wa.me/<?php echo htmlspecialchars($contact['whatsapp']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($contact['whatsapp_display']); ?></a>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-detail-label">Horario</span>
                            <span class="contact-detail-value"><?php echo htmlspecialchars($contact['hours']); ?></span>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-detail-label">Ubicación</span>
                            <span class="contact-detail-value"><?php echo htmlspecialchars($contact['address']); ?></span>
                        </div>
                    </div>

                    <a class="btn btn-whatsapp" href="https://wa.me/<?php echo htmlspecialchars($contact['whatsapp']); ?>?text=<?php echo rawurlencode('Hola, me gustaría cotizar un trámite / solicitar asesoría.'); ?>" target="_blank" rel="noopener">
                        <span>Escribir por WhatsApp</span>
                    </a>
                </div>

                <form class="contact-form" id="contactForm" novalidate>
                    <h3 class="form-title">Solicita información</h3>
                    <div class="form-row">
                        <div class="field">
                            <label for="nombre">Nombre <span class="req">*</span></label>
                            <input id="nombre" name="nombre" type="text" required placeholder="Tu nombre completo" autocomplete="name">
                        </div>
                        <div class="field">
                            <label for="correo">Correo <span class="req">*</span></label>
                            <input id="correo" name="correo" type="email" required placeholder="tu@correo.com" autocomplete="email">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="telefono">Teléfono <span class="req">*</span></label>
                            <input id="telefono" name="telefono" type="tel" required placeholder="+52 ..." autocomplete="tel">
                        </div>
                        <div class="field">
                            <label for="servicio">Servicio de interés <span class="req">*</span></label>
                            <select id="servicio" name="servicio" required>
                                <option value="">Selecciona un servicio</option>
                                <?php foreach ($form_services as $service): ?>
                                    <option value="<?php echo htmlspecialchars($service); ?>"><?php echo htmlspecialchars($service); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label for="mensaje">Mensaje <span class="req">*</span></label>
                        <textarea id="mensaje" name="mensaje" required placeholder="Cuéntanos brevemente qué trámite o asesoría necesitas"></textarea>
                    </div>
                    <p class="form-feedback" id="formFeedback" role="status" aria-live="polite"></p>
                    <button class="btn btn-submit" type="submit">Enviar solicitud</button>
                    <p class="form-note">Tus datos serán utilizados únicamente para atender tu solicitud. También puedes escribirnos directo por <a href="https://wa.me/<?php echo htmlspecialchars($contact['whatsapp']); ?>" target="_blank" rel="noopener">WhatsApp</a>.</p>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
