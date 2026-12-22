<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <div class="logo footer-logo">
                <span class="logo-main">SERRANTO</span>
                <span class="logo-sub">S.A. DE C.V.</span>
            </div>
            <p class="footer-text">Consultoría administrativa, gestoría y soluciones integrales para empresas.</p>
            <p class="footer-text footer-muted">Aliados estratégicos en gestión empresarial y cumplimiento legal.</p>
        </div>
        <div class="footer-col">
            <h3 class="footer-title">Navegación</h3>
            <ul class="footer-links">
                <?php foreach ($nav as $item): ?>
                    <li><a href="<?php echo htmlspecialchars($item['href']); ?>"><?php echo htmlspecialchars($item['label']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-col">
            <h3 class="footer-title">Contacto</h3>
            <ul class="footer-contact">
                <li><a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>"><?php echo htmlspecialchars($contact['email']); ?></a></li>
                <li><a href="tel:<?php echo htmlspecialchars(preg_replace('/[^\d+]/', '', $contact['phone'])); ?>"><?php echo htmlspecialchars($contact['phone_display']); ?></a></li>
                <li><span><?php echo htmlspecialchars($contact['hours']); ?></span></li>
                <li><span><?php echo htmlspecialchars($contact['address']); ?></span></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>© <?php echo date('Y'); ?> <?php echo htmlspecialchars($site['legal']); ?> Todos los derechos reservados.</p>
        <p class="footer-muted">Aviso de privacidad disponible a solicitud.</p>
    </div>
</footer>

<a class="whatsapp-float" href="https://wa.me/<?php echo htmlspecialchars($contact['whatsapp']); ?>?text=<?php echo rawurlencode('Hola, me gustaría cotizar un trámite / solicitar asesoría.'); ?>" target="_blank" rel="noopener" aria-label="Contactar por WhatsApp">
    <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true"><path d="M16 3C9.373 3 4 8.149 4 14.5c0 2.04.547 4.024 1.586 5.774L4.05 27.95l7.887-2.07A12.37 12.37 0 0 0 16 26c6.627 0 12-5.149 12-11.5S22.627 3 16 3zm0 20.93c-1.66 0-3.287-.434-4.707-1.257l-.338-.195-4.68 1.228 1.25-4.438-.22-.354A9.31 9.31 0 0 1 5.867 14.5c0-5.197 4.545-9.426 10.133-9.426s10.133 4.229 10.133 9.426S21.588 23.93 16 23.93zm5.555-7.055c-.304-.148-1.8-.864-2.078-.962-.279-.1-.482-.148-.685.148-.203.296-.785.962-.962 1.159-.177.197-.355.222-.659.074-.304-.148-1.285-.46-2.447-1.467-.904-.784-1.515-1.753-1.692-2.049-.177-.296-.019-.456.133-.603.137-.133.304-.346.456-.519.152-.173.203-.296.304-.494.101-.197.051-.37-.025-.519-.076-.148-.685-1.605-.938-2.198-.247-.577-.498-.499-.685-.508l-.583-.01c-.203 0-.532.074-.811.37-.279.296-1.064 1.011-1.064 2.466 0 1.455 1.09 2.861 1.242 3.058.152.197 2.146 3.186 5.2 4.468.726.305 1.293.487 1.735.623.729.225 1.393.193 1.918.117.585-.085 1.8-.716 2.054-1.407.253-.691.253-1.284.177-1.407-.076-.123-.279-.197-.583-.345z"/></svg>
    <span class="whatsapp-label">WhatsApp</span>
</a>

<script src="assets/js/main.js"></script>
</body>
</html>
