(function () {
    'use strict';

    const WA_PHONE = '584169564822';

    function buildWhatsappUrl(message) {
        return `https://wa.me/${WA_PHONE}?text=${encodeURIComponent(message)}`;
    }

    function composeAppointmentMessage({ name, treatment, schedule, notes }) {
        const cleanName = (name || '').trim();
        const cleanNotes = (notes || '').trim();
        const parts = [
            cleanName
                ? `Hola Nancy, soy ${cleanName}.`
                : 'Hola Nancy,',
            `Quisiera agendar una cita para: ${treatment}.`,
            `Horario preferido: ${schedule}.`,
        ];

        if (cleanNotes) {
            parts.push(`Detalles adicionales: ${cleanNotes}`);
        }

        return parts.join(' ');
    }

    /* 1. Hero Quick-Booking Bar */
    const heroServiceSelect = document.getElementById('hero-service-select');
    const heroWhatsappBtn = document.getElementById('hero-whatsapp-btn');

    function syncHeroWhatsappHref() {
        if (!heroServiceSelect || !heroWhatsappBtn) return;
        const service = heroServiceSelect.value;
        const msg = `Hola Nancy, me interesa agendar una cita para ${service} en Espacio Estético Nancy Lucena. ¿Qué disponibilidad tienes?`;
        heroWhatsappBtn.href = buildWhatsappUrl(msg);
    }

    if (heroServiceSelect && heroWhatsappBtn) {
        syncHeroWhatsappHref();
        heroServiceSelect.addEventListener('change', syncHeroWhatsappHref);
    }

    /* 2. Service Pillar Tabs + Hash Sync */
    const tabButtons = Array.from(document.querySelectorAll('[data-pillar-tab]'));
    const tabPanels = Array.from(document.querySelectorAll('[data-pillar-panel]'));

    function activatePillar(pillarId, { focusTab = false } = {}) {
        const targetTab = tabButtons.find((btn) => btn.dataset.pillarTab === pillarId);
        if (!targetTab) return false;

        tabButtons.forEach((btn) => {
            const isSelected = btn.dataset.pillarTab === pillarId;
            btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            btn.tabIndex = isSelected ? 0 : -1;
        });

        tabPanels.forEach((panel) => {
            const matches = panel.dataset.pillarPanel === pillarId;
            panel.hidden = !matches;
        });

        if (focusTab) {
            targetTab.focus();
        }
        return true;
    }

    tabButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            activatePillar(btn.dataset.pillarTab);
        });

        btn.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
            event.preventDefault();
            const delta = event.key === 'ArrowRight' ? 1 : -1;
            const nextIndex = (idx + delta + tabButtons.length) % tabButtons.length;
            const nextBtn = tabButtons[nextIndex];
            activatePillar(nextBtn.dataset.pillarTab, { focusTab: true });
        });
    });

    function handleHashNavigation() {
        const hash = window.location.hash.replace('#', '');
        if (!hash) return;
        if (activatePillar(hash)) {
            const serviciosSection = document.getElementById('servicios');
            if (serviciosSection) {
                serviciosSection.scrollIntoView();
            }
        }
    }

    window.addEventListener('hashchange', handleHashNavigation);
    handleHashNavigation();

    /* 3. Appointment Form & Live Preview */
    const bookingForm = document.getElementById('appointment-form');
    const nameInput = document.getElementById('client-name');
    const nameError = document.getElementById('client-name-error');
    const treatmentSelect = document.getElementById('client-treatment');
    const scheduleSelect = document.getElementById('client-schedule');
    const notesInput = document.getElementById('client-notes');
    const previewEl = document.getElementById('wa-message-preview');
    const fallbackBox = document.getElementById('booking-fallback');
    const fallbackLink = document.getElementById('booking-fallback-link');

    function updateFormPreview() {
        if (!previewEl || !treatmentSelect || !scheduleSelect) return '';
        const msg = composeAppointmentMessage({
            name: nameInput ? nameInput.value : '',
            treatment: treatmentSelect.value,
            schedule: scheduleSelect.value,
            notes: notesInput ? notesInput.value : '',
        });
        previewEl.textContent = msg;
        return msg;
    }

    [nameInput, treatmentSelect, scheduleSelect, notesInput].forEach((el) => {
        if (!el) return;
        el.addEventListener('input', updateFormPreview);
        el.addEventListener('change', updateFormPreview);
    });

    if (nameInput && nameError) {
        nameInput.addEventListener('input', () => {
            if (nameInput.value.trim().length > 0) {
                nameInput.setAttribute('aria-invalid', 'false');
                nameError.hidden = true;
            }
        });
    }

    updateFormPreview();

    /* Per-treatment "Agendar" buttons pre-select the treatment and scroll to #agendar */
    const selectTreatmentButtons = document.querySelectorAll('[data-select-treatment]');
    selectTreatmentButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const chosen = btn.dataset.selectTreatment;
            if (treatmentSelect && chosen) {
                const matchingOption = Array.from(treatmentSelect.options).find(
                    (opt) => opt.value === chosen
                );
                if (matchingOption) {
                    treatmentSelect.value = chosen;
                }
            }
            updateFormPreview();

            const agendarSection = document.getElementById('agendar');
            if (agendarSection) {
                agendarSection.scrollIntoView({ behavior: 'smooth' });
            }
            if (nameInput) {
                window.setTimeout(() => nameInput.focus({ preventScroll: true }), 350);
            }
        });
    });

    if (bookingForm) {
        bookingForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const clientName = nameInput ? nameInput.value.trim() : '';
            if (!clientName) {
                if (nameInput) {
                    nameInput.setAttribute('aria-invalid', 'true');
                    nameInput.focus();
                }
                if (nameError) {
                    nameError.hidden = false;
                }
                return;
            }

            const message = updateFormPreview();
            const waUrl = buildWhatsappUrl(message);

            if (fallbackBox && fallbackLink) {
                fallbackLink.href = waUrl;
                fallbackBox.hidden = false;
            }

            window.open(waUrl, '_blank', 'noopener,noreferrer');
        });
    }

    /* 4. Mobile Header Menu Toggle */
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileNavPanel = document.getElementById('mobile-nav-panel');

    function setMobileMenuOpen(open) {
        if (!mobileMenuToggle || !mobileNavPanel) return;
        mobileMenuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        mobileMenuToggle.setAttribute('aria-label', open ? 'Cerrar menú de navegación' : 'Abrir menú de navegación');
        mobileNavPanel.hidden = !open;
    }

    if (mobileMenuToggle && mobileNavPanel) {
        mobileMenuToggle.addEventListener('click', () => {
            const isOpen = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
            setMobileMenuOpen(!isOpen);
        });

        mobileNavPanel.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMobileMenuOpen(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobileMenuToggle.getAttribute('aria-expanded') === 'true') {
                setMobileMenuOpen(false);
                mobileMenuToggle.focus();
            }
        });
    }
})();
