<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { clinicInfo, pillars, reels } from './data/clinic';
import { legalDocs } from './data/legal';
import LegalModal from './components/LegalModal.vue';
import CookieBanner from './components/CookieBanner.vue';

const defaultTreatment = pillars[0].treatments[0].name;
const currentYear = new Date().getFullYear();

const mobileMenuOpen = ref(false);
const mobileMenuToggleRef = ref(null);
const clientNameRef = ref(null);
const clientConsentRef = ref(null);

const heroTreatment = ref(defaultTreatment);
const activePillarId = ref(pillars[0].id);

const legalModalOpen = ref(false);
const activeLegalDocId = ref('privacidad');
const cookieSettingsOpen = ref(false);

const form = reactive({
    name: '',
    schedule: 'En la mañana',
    treatment: defaultTreatment,
    notes: '',
    consent: false,
});

const nameErrorVisible = ref(false);
const consentErrorVisible = ref(false);
const showFallback = ref(false);
const fallbackUrl = ref(`https://wa.me/${clinicInfo.whatsappNumber}`);

function buildWhatsappUrl(message) {
    return `https://wa.me/${clinicInfo.whatsappNumber}?text=${encodeURIComponent(message)}`;
}

const heroWhatsappUrl = computed(() => {
    const msg = `Hola Nancy, me interesa agendar una cita para ${heroTreatment.value} en Espacio Estético Nancy Lucena. ¿Qué disponibilidad tienes?`;
    return buildWhatsappUrl(msg);
});

const directConsultUrl = computed(() =>
    buildWhatsappUrl('Hola Nancy, quisiera orientación sobre el tratamiento ideal para mí.')
);

const floatingWhatsappUrl = computed(() =>
    buildWhatsappUrl('Hola Nancy, quisiera pedir una cita en Espacio Estético Nancy Lucena.')
);

const appointmentMessage = computed(() => {
    const cleanName = form.name.trim();
    const cleanNotes = form.notes.trim();
    const parts = [
        cleanName ? `Hola Nancy, soy ${cleanName}.` : 'Hola Nancy,',
        `Quisiera agendar una cita para: ${form.treatment}.`,
        `Horario preferido: ${form.schedule}.`,
    ];

    if (cleanNotes) {
        parts.push(`Detalles adicionales: ${cleanNotes}`);
    }

    return parts.join(' ');
});

function setPillar(pillarId) {
    if (pillars.some((pillar) => pillar.id === pillarId)) {
        activePillarId.value = pillarId;
        return true;
    }
    return false;
}

function onTabKeydown(event, index) {
    if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
    event.preventDefault();
    const delta = event.key === 'ArrowRight' ? 1 : -1;
    const nextIndex = (index + delta + pillars.length) % pillars.length;
    const nextPillar = pillars[nextIndex];
    setPillar(nextPillar.id);
    nextTick(() => {
        const nextBtn = document.getElementById(`tab-${nextPillar.id}`);
        if (nextBtn) nextBtn.focus();
    });
}

function selectTreatment(treatmentName) {
    form.treatment = treatmentName;
    const agendarSection = document.getElementById('agendar');
    if (agendarSection) {
        agendarSection.scrollIntoView({ behavior: 'smooth' });
    }
    window.setTimeout(() => {
        if (clientNameRef.value) {
            clientNameRef.value.focus({ preventScroll: true });
        }
    }, 350);
}

function openLegal(docId) {
    activeLegalDocId.value = docId;
    legalModalOpen.value = true;
}

function openCookieSettings() {
    legalModalOpen.value = false;
    cookieSettingsOpen.value = true;
}

function onNameInput() {
    if (form.name.trim().length > 0) {
        nameErrorVisible.value = false;
    }
}

function onConsentChange() {
    if (form.consent) {
        consentErrorVisible.value = false;
    }
}

function handleAppointmentSubmit() {
    const hasName = Boolean(form.name.trim());
    const hasConsent = Boolean(form.consent);

    nameErrorVisible.value = !hasName;
    consentErrorVisible.value = !hasConsent;

    if (!hasName) {
        if (clientNameRef.value) {
            clientNameRef.value.focus();
        }
        return;
    }

    if (!hasConsent) {
        if (clientConsentRef.value) {
            clientConsentRef.value.focus();
        }
        return;
    }

    const url = buildWhatsappUrl(appointmentMessage.value);
    fallbackUrl.value = url;
    showFallback.value = true;
    window.open(url, '_blank', 'noopener,noreferrer');
}

function handleHashNavigation() {
    const hash = window.location.hash.replace('#', '');
    if (!hash) return;
    if (setPillar(hash)) {
        const serviciosSection = document.getElementById('servicios');
        if (serviciosSection) {
            serviciosSection.scrollIntoView();
        }
        return;
    }
    if (legalDocs.some((doc) => doc.id === hash)) {
        openLegal(hash);
    }
}

function handleEscapeKey(event) {
    if (event.key === 'Escape' && mobileMenuOpen.value) {
        mobileMenuOpen.value = false;
        nextTick(() => {
            if (mobileMenuToggleRef.value) {
                mobileMenuToggleRef.value.focus();
            }
        });
    }
}

onMounted(() => {
    handleHashNavigation();
    window.addEventListener('hashchange', handleHashNavigation);
    document.addEventListener('keydown', handleEscapeKey);
});

onBeforeUnmount(() => {
    window.removeEventListener('hashchange', handleHashNavigation);
    document.removeEventListener('keydown', handleEscapeKey);
});
</script>

<template>
    <a class="skip-link" href="#contenido-principal">Saltar al contenido principal</a>

    <!-- Header -->
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="brand-lockup" href="#inicio">
                <span class="brand-lockup__emblem">
                    <img src="/images/logo.png" alt="Logo Espacio Estético Nancy Lucena" class="brand-lockup__img">
                </span>
                <span class="brand-lockup__text">
                    <span class="brand-lockup__name">{{ clinicInfo.brand }}</span>
                    <span class="brand-lockup__sub">{{ clinicInfo.subtitle }}</span>
                </span>
            </a>

            <nav class="site-nav-desktop" aria-label="Navegación principal">
                <a class="site-nav-link" href="#servicios">Tratamientos</a>
                <a class="site-nav-link" href="#especialista">Nancy Lucena</a>
                <a class="site-nav-link" href="#instagram">Instagram</a>
                <a class="site-nav-link" href="#ubicacion">Ubicación</a>
            </nav>

            <div class="site-header__actions">
                <a
                    class="btn-espacio btn-espacio--soft btn-espacio--sm site-header__ig"
                    :href="clinicInfo.instagramReelsUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    :aria-label="`Ver Reels en Instagram ${clinicInfo.instagramHandle}`"
                >
                    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                    <span>{{ clinicInfo.instagramHandle }}</span>
                </a>
                <a class="btn-espacio btn-espacio--primary btn-espacio--sm site-header__cta" href="#agendar">
                    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                    <span>Pedir cita</span>
                </a>
                <button
                    ref="mobileMenuToggleRef"
                    type="button"
                    id="mobile-menu-toggle"
                    class="mobile-menu-toggle"
                    :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                    aria-controls="mobile-nav-panel"
                    :aria-label="mobileMenuOpen ? 'Cerrar menú de navegación' : 'Abrir menú de navegación'"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                >
                    <svg class="icon-svg mobile-menu-toggle__open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                    <svg class="icon-svg mobile-menu-toggle__close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-nav-panel" class="mobile-nav-panel" :hidden="!mobileMenuOpen">
            <div class="container py-3">
                <nav class="mobile-nav-links" aria-label="Navegación móvil">
                    <a class="mobile-nav-link" href="#servicios" @click="mobileMenuOpen = false">Tratamientos</a>
                    <a class="mobile-nav-link" href="#especialista" @click="mobileMenuOpen = false">Nancy Lucena</a>
                    <a class="mobile-nav-link" href="#instagram" @click="mobileMenuOpen = false">Instagram {{ clinicInfo.instagramHandle }}</a>
                    <a class="mobile-nav-link" href="#ubicacion" @click="mobileMenuOpen = false">Ubicación</a>
                </nav>
                <div class="mobile-nav-cta">
                    <a
                        class="btn-espacio btn-espacio--soft w-100"
                        :href="clinicInfo.instagramReelsUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        @click="mobileMenuOpen = false"
                    >
                        Ver Reels en {{ clinicInfo.instagramHandle }}
                    </a>
                    <a class="btn-espacio btn-espacio--primary w-100" href="#agendar" @click="mobileMenuOpen = false">
                        Pedir cita por WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main id="contenido-principal">
        <!-- 1. Full-Bleed Split Hero -->
        <section id="inicio" class="hero-split" aria-labelledby="hero-heading">
            <div class="hero-split__grid">
                <div class="hero-split__content">
                    <h1 id="hero-heading" class="hero-split__title">Estética facial, spa y quiropedia en manos expertas</h1>
                    <p class="hero-split__lead">
                        Cuidado personalizado para la salud de tu piel, el descanso corporal y el bienestar de tus pies en el centro de Barquisimeto, bajo la atención directa de Nancy Lucena.
                    </p>

                    <div class="hero-booking-bar" role="region" aria-label="Reserva rápida por WhatsApp">
                        <label for="hero-service-select" class="hero-booking-bar__label">Elige el área o tratamiento y coordina tu horario por WhatsApp</label>
                        <div class="hero-booking-bar__controls">
                            <select id="hero-service-select" v-model="heroTreatment" class="hero-booking-bar__select" aria-label="Seleccionar tratamiento">
                                <optgroup v-for="pillar in pillars" :key="pillar.id" :label="pillar.label">
                                    <option v-for="treatment in pillar.treatments" :key="treatment.name" :value="treatment.name">
                                        {{ treatment.name }}
                                    </option>
                                </optgroup>
                            </select>
                            <a id="hero-whatsapp-btn" :href="heroWhatsappUrl" target="_blank" rel="noopener noreferrer" class="btn-espacio btn-espacio--light">
                                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                </svg>
                                Pedir cita por WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="hero-meta">
                        <span class="hero-meta__item">
                            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            {{ clinicInfo.locationShort }}
                        </span>
                        <span class="hero-meta__item tabular-nums">
                            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Atención previa cita · {{ clinicInfo.whatsappDisplay }}
                        </span>
                    </div>
                </div>

                <div class="hero-split__media">
                    <img src="/images/hero-spa.jpg" alt="Cabina iluminada de Espacio Estético Nancy Lucena con camilla de lino blanco y eucalipto" class="hero-split__img">
                </div>
            </div>
        </section>

        <!-- 2. Servicios (#servicios) -->
        <section id="servicios" class="section-pad" aria-labelledby="servicios-heading">
            <div class="container">
                <div class="section-header">
                    <div>
                        <h2 id="servicios-heading" class="section-title">Servicios de estética, spa y quiropedia</h2>
                        <p class="section-desc">
                            Cada sesión se adapta a tu piel, tu nivel de tensión muscular o las necesidades de tus pies. Selecciona un área para explorar los tratamientos disponibles.
                        </p>
                    </div>
                    <a href="#agendar" class="btn-espacio btn-espacio--outline">
                        Consultar disponibilidad
                    </a>
                </div>

                <span id="estetica-facial" class="visually-hidden">Estética Facial</span>
                <span id="masoterapia" class="visually-hidden">Spa y Masoterapia</span>
                <span id="quiropedia" class="visually-hidden">Quiropedia</span>

                <div class="pillar-tabs" role="tablist" aria-label="Áreas de tratamiento">
                    <button
                        v-for="(pillar, index) in pillars"
                        :key="pillar.id"
                        type="button"
                        role="tab"
                        class="pillar-tab"
                        :id="`tab-${pillar.id}`"
                        :aria-controls="`panel-${pillar.id}`"
                        :aria-selected="activePillarId === pillar.id ? 'true' : 'false'"
                        :tabindex="activePillarId === pillar.id ? '0' : '-1'"
                        @click="setPillar(pillar.id)"
                        @keydown="onTabKeydown($event, index)"
                    >
                        {{ pillar.label }}
                    </button>
                </div>

                <div
                    v-for="pillar in pillars"
                    :key="pillar.id"
                    role="tabpanel"
                    class="pillar-panel"
                    :id="`panel-${pillar.id}`"
                    :aria-labelledby="`tab-${pillar.id}`"
                    :hidden="activePillarId !== pillar.id"
                >
                    <div class="pillar-layout">
                        <div class="pillar-visual">
                            <div class="pillar-visual__frame">
                                <img :src="pillar.image" :alt="pillar.imageAlt" class="pillar-visual__img">
                            </div>
                            <p class="pillar-visual__summary">{{ pillar.summary }}</p>
                        </div>

                        <div class="pillar-dossier">
                            <h3 class="pillar-dossier__title">{{ pillar.title }}</h3>
                            <ul class="treatment-list">
                                <li v-for="treatment in pillar.treatments" :key="treatment.name" class="treatment-row">
                                    <div class="treatment-row__body">
                                        <h4 class="treatment-row__name">{{ treatment.name }}</h4>
                                        <p class="treatment-row__detail">{{ treatment.detail }}</p>
                                    </div>
                                    <div class="treatment-row__actions">
                                        <button
                                            type="button"
                                            class="btn-espacio btn-espacio--outline btn-espacio--sm"
                                            @click="selectTreatment(treatment.name)"
                                        >
                                            Agendar
                                        </button>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Nancy Lucena (#especialista) -->
        <section id="especialista" class="specialist-section section-pad" aria-labelledby="especialista-heading">
            <div class="container">
                <div class="row align-items-center g-4 lg:g-5">
                    <div class="lg:col-5">
                        <div class="specialist-portrait-frame">
                            <img src="/images/nancy-portrait.jpg" alt="Nancy Lucena, especialista en estética facial, masoterapia y quiropedia" class="specialist-portrait-img">
                        </div>
                    </div>

                    <div class="lg:col-7">
                        <h2 id="especialista-heading" class="specialist-title">Atención directa con Nancy Lucena</h2>
                        <p class="specialist-copy">
                            La masoterapia es una técnica terapéutica que aplica presión controlada sobre tejidos blandos —músculos, tendones y ligamentos— para aliviar el estrés, disminuir el dolor, favorecer el drenaje linfático y mejorar la circulación. En Espacio Estético integramos ese criterio clínico con la estética facial profesional y la quiropedia para el cuidado integral de tu bienestar.
                        </p>

                        <ul class="practice-list">
                            <li class="practice-list__item">
                                <svg class="icon-svg practice-list__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <div>
                                    <span class="practice-list__title">Evaluación personalizada previa a cada sesión</span>
                                    <span class="practice-list__desc">Adaptamos la técnica facial, relajante o terapéutica según tu necesidad real del día.</span>
                                </div>
                            </li>
                            <li class="practice-list__item">
                                <svg class="icon-svg practice-list__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <div>
                                    <span class="practice-list__title">Criterio integral en estética, spa y quiropedia</span>
                                    <span class="practice-list__desc">Un mismo espacio para renovar la piel del rostro, liberar tensiones musculares y cuidar la salud de tus pies.</span>
                                </div>
                            </li>
                            <li class="practice-list__item">
                                <svg class="icon-svg practice-list__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <div>
                                    <span class="practice-list__title">Cabina privada en Barquisimeto</span>
                                    <span class="practice-list__desc">Atención tranquila, puntual y sin esperas en el Centro Profesional E.A.S.</span>
                                </div>
                            </li>
                        </ul>

                        <div class="d-flex flex-wrap gap-3">
                            <a :href="directConsultUrl" target="_blank" rel="noopener noreferrer" class="btn-espacio btn-espacio--primary">
                                Escribirle a Nancy por WhatsApp
                            </a>
                            <a href="#servicios" class="btn-espacio btn-espacio--outline">
                                Ver catálogo de servicios
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Instagram Showcase (#instagram) -->
        <section id="instagram" class="section-pad" aria-labelledby="instagram-heading">
            <div class="container">
                <div class="ig-header-box">
                    <div class="ig-profile">
                        <img src="/images/logo.png" :alt="`Avatar de ${clinicInfo.instagramHandle}`" class="ig-profile__avatar">
                        <div>
                            <h2 id="instagram-heading" class="ig-profile__handle">{{ clinicInfo.instagramHandle }}</h2>
                            <p class="ig-profile__bio">Espacio Estético · Spa · Estética · Quiropedia — Mira nuestros procedimientos reales y Reels en Instagram.</p>
                        </div>
                    </div>

                    <div class="ig-actions">
                        <a :href="clinicInfo.instagramReelsUrl" target="_blank" rel="noopener noreferrer" class="btn-espacio btn-espacio--primary">
                            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <polygon points="10 8 16 12 10 16 10 8"></polygon>
                            </svg>
                            Ver Reels en Instagram
                        </a>
                        <a :href="clinicInfo.instagramProfileUrl" target="_blank" rel="noopener noreferrer" class="btn-espacio btn-espacio--outline">
                            Seguir {{ clinicInfo.instagramHandle }}
                        </a>
                    </div>
                </div>

                <div class="reels-grid">
                    <a
                        v-for="reel in reels"
                        :key="reel.title"
                        :href="clinicInfo.instagramReelsUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="reel-card"
                        :aria-label="`Ver Reels de ${reel.title} en ${clinicInfo.instagramHandle}`"
                    >
                        <img :src="reel.image" :alt="reel.imageAlt" class="reel-card__img">
                        <div class="reel-card__scrim">
                            <div class="reel-card__top">
                                <span class="reel-card__badge">
                                    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                    </svg>
                                    Reels
                                </span>
                            </div>
                            <div>
                                <h3 class="reel-card__title">{{ reel.title }}</h3>
                                <p class="reel-card__caption">{{ reel.caption }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- 5. Agenda tu Cita & Ubicación (#agendar / #ubicacion) -->
        <section id="agendar" class="booking-section section-pad" aria-labelledby="agendar-heading">
            <div class="container">
                <div class="row g-4 lg:g-5 align-items-start">
                    <div class="lg:col-5" id="ubicacion">
                        <h2 id="agendar-heading" class="booking-section__title">Agenda tu cita y visítanos en Barquisimeto</h2>
                        <p class="booking-section__lead">
                            Completa el formulario para abrir tu solicitud directamente en WhatsApp con tu nombre, el tratamiento elegido y tu horario preferido.
                        </p>

                        <ul class="contact-list">
                            <li class="contact-list__item">
                                <svg class="icon-svg contact-list__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                </svg>
                                <div>
                                    <span class="contact-list__label">WhatsApp directo (citas y consultas)</span>
                                    <a :href="`https://wa.me/${clinicInfo.whatsappNumber}`" target="_blank" rel="noopener noreferrer" class="contact-list__value tabular-nums">{{ clinicInfo.whatsappDisplay }}</a>
                                </div>
                            </li>
                            <li class="contact-list__item">
                                <svg class="icon-svg contact-list__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                                <div>
                                    <span class="contact-list__label">Instagram y Reels</span>
                                    <a :href="clinicInfo.instagramReelsUrl" target="_blank" rel="noopener noreferrer" class="contact-list__value">{{ clinicInfo.instagramHandle }} · Ver Reels</a>
                                </div>
                            </li>
                            <li class="contact-list__item">
                                <svg class="icon-svg contact-list__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                <div>
                                    <span class="contact-list__label">Dirección</span>
                                    <a :href="clinicInfo.mapsUrl" target="_blank" rel="noopener noreferrer" class="contact-list__value">{{ clinicInfo.locationAddress }}</a>
                                </div>
                            </li>
                            <li class="contact-list__item">
                                <svg class="icon-svg contact-list__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                <div>
                                    <span class="contact-list__label">Modalidad de atención</span>
                                    <span class="contact-list__value">Atención personalizada previa cita</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="lg:col-7">
                        <div class="booking-form-card">
                            <h3 class="booking-form-card__title">Solicitar cita por WhatsApp</h3>
                            <p class="booking-form-card__sub">Preparamos tu mensaje con los datos exactos para confirmar día y hora con Nancy Lucena.</p>

                            <form id="appointment-form" novalidate @submit.prevent="handleAppointmentSubmit">
                                <div class="row g-3 mb-3">
                                    <div class="md:col-6">
                                        <label for="client-name" class="form-label-espacio">Tu nombre y apellido</label>
                                        <input
                                            ref="clientNameRef"
                                            id="client-name"
                                            v-model="form.name"
                                            type="text"
                                            name="name"
                                            class="form-control-espacio"
                                            placeholder="Ej. María Pérez"
                                            autocomplete="name"
                                            :aria-invalid="nameErrorVisible ? 'true' : 'false'"
                                            required
                                            @input="onNameInput"
                                        >
                                        <div id="client-name-error" class="field-error" :hidden="!nameErrorVisible">
                                            Por favor escribe tu nombre para preparar el mensaje.
                                        </div>
                                    </div>

                                    <div class="md:col-6">
                                        <label for="client-schedule" class="form-label-espacio">Horario preferido</label>
                                        <select id="client-schedule" v-model="form.schedule" name="schedule" class="form-control-espacio">
                                            <option value="En la mañana">En la mañana</option>
                                            <option value="En la tarde">En la tarde</option>
                                            <option value="Horario flexible">Horario flexible</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="client-treatment" class="form-label-espacio">Tratamiento de interés</label>
                                    <select id="client-treatment" v-model="form.treatment" name="treatment" class="form-control-espacio">
                                        <optgroup v-for="pillar in pillars" :key="pillar.id" :label="pillar.label">
                                            <option v-for="treatment in pillar.treatments" :key="treatment.name" :value="treatment.name">
                                                {{ treatment.name }}
                                            </option>
                                        </optgroup>
                                        <option value="Evaluación general / Orientación">Evaluación general / Orientación</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="client-notes" class="form-label-espacio">Comentario o necesidad específica (opcional)</label>
                                    <textarea
                                        id="client-notes"
                                        v-model="form.notes"
                                        name="notes"
                                        rows="2"
                                        class="form-control-espacio"
                                        placeholder="Ej. Piel sensible, molestia cervical, uña encarnada o día de preferencia"
                                    ></textarea>
                                </div>

                                <div class="wa-preview" aria-live="polite">
                                    <span class="wa-preview__label">Vista previa del mensaje que se enviará a {{ clinicInfo.whatsappDisplay }}:</span>
                                    <p id="wa-message-preview" class="wa-preview__text">{{ appointmentMessage }}</p>
                                </div>

                                <div class="consent-check mb-3">
                                    <label class="consent-check__label" for="client-consent">
                                        <input
                                            ref="clientConsentRef"
                                            id="client-consent"
                                            v-model="form.consent"
                                            type="checkbox"
                                            class="consent-check__input"
                                            :aria-invalid="consentErrorVisible ? 'true' : 'false'"
                                            @change="onConsentChange"
                                        >
                                        <span>
                                            He leído y acepto la
                                            <button type="button" class="consent-check__link" @click="openLegal('privacidad')">Política de Privacidad</button>
                                            y los
                                            <button type="button" class="consent-check__link" @click="openLegal('terminos')">Términos y Condiciones</button>
                                            para coordinar mi cita por WhatsApp.
                                        </span>
                                    </label>
                                    <div id="client-consent-error" class="field-error" :hidden="!consentErrorVisible">
                                        Debes aceptar la Política de Privacidad y los Términos para continuar.
                                    </div>
                                </div>

                                <button type="submit" class="btn-espacio btn-espacio--primary w-100">
                                    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                    </svg>
                                    Enviar solicitud por WhatsApp
                                </button>

                                <div id="booking-fallback" class="booking-fallback" :hidden="!showFallback">
                                    Si WhatsApp no se abrió automáticamente, <a id="booking-fallback-link" :href="fallbackUrl" target="_blank" rel="noopener noreferrer">haz clic aquí para abrir el chat con tu mensaje listo</a>.
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer__top d-flex flex-column md:flex-row justify-content-between align-items-start md:align-items-center gap-3">
                <div>
                    <p class="site-footer__brand mb-1">{{ clinicInfo.brand }} {{ clinicInfo.specialist }}</p>
                    <p class="mb-0">{{ clinicInfo.locationAddress }}</p>
                </div>
                <div class="d-flex flex-wrap gap-4">
                    <a href="#servicios">Tratamientos</a>
                    <a :href="clinicInfo.instagramReelsUrl" target="_blank" rel="noopener noreferrer">Instagram {{ clinicInfo.instagramHandle }}</a>
                    <a :href="`https://wa.me/${clinicInfo.whatsappNumber}`" target="_blank" rel="noopener noreferrer" class="tabular-nums">WhatsApp {{ clinicInfo.whatsappDisplay }}</a>
                </div>
            </div>

            <div class="site-footer__legal d-flex flex-column lg:flex-row justify-content-between align-items-start lg:align-items-center gap-3">
                <p class="mb-0">© {{ currentYear }} Espacio Estético Nancy Lucena. Todos los derechos reservados. · Desarrollado por Linaresoft.</p>
                <nav class="site-footer__legal-links" aria-label="Enlaces legales y preferencias">
                    <button
                        v-for="doc in legalDocs"
                        :key="doc.id"
                        type="button"
                        class="site-footer__legal-btn"
                        @click="openLegal(doc.id)"
                    >
                        {{ doc.label }}
                    </button>
                    <button
                        type="button"
                        class="site-footer__legal-btn"
                        @click="openCookieSettings"
                    >
                        Configurar cookies
                    </button>
                </nav>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Action -->
    <a class="wa-float" :href="floatingWhatsappUrl" target="_blank" rel="noopener noreferrer" aria-label="Pedir cita por WhatsApp">
        <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
        </svg>
        <span class="wa-float__label">Pedir cita</span>
    </a>

    <LegalModal
        v-model="legalModalOpen"
        v-model:active-doc-id="activeLegalDocId"
        @open-cookie-settings="openCookieSettings"
    />

    <CookieBanner
        :force-open="cookieSettingsOpen"
        @close="cookieSettingsOpen = false"
        @open-legal="openLegal"
    />
</template>
