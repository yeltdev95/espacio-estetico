<script setup>
import { onMounted, ref, watch } from 'vue';

const STORAGE_KEY = 'espacio_cookie_consent';

const props = defineProps({
    forceOpen: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close', 'open-legal']);

const isVisible = ref(false);
const showPreferences = ref(false);
const externalEnabled = ref(true);

function readStoredConsent() {
    try {
        const raw = window.localStorage.getItem(STORAGE_KEY);
        if (!raw) return null;
        return JSON.parse(raw);
    } catch {
        return null;
    }
}

function saveConsent(allowExternal) {
    const payload = {
        necessary: true,
        external: Boolean(allowExternal),
        updatedAt: new Date().toISOString(),
    };
    try {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
    } catch {
        // Ignore storage errors in private browsing modes
    }
    externalEnabled.value = Boolean(allowExternal);
    showPreferences.value = false;
    isVisible.value = false;
    emit('close');
}

function acceptAll() {
    saveConsent(true);
}

function acceptNecessaryOnly() {
    saveConsent(false);
}

function saveCustomPreferences() {
    saveConsent(externalEnabled.value);
}

onMounted(() => {
    const stored = readStoredConsent();
    if (!stored) {
        isVisible.value = true;
    } else {
        externalEnabled.value = Boolean(stored.external);
    }
});

watch(
    () => props.forceOpen,
    (open) => {
        if (open) {
            const stored = readStoredConsent();
            if (stored) {
                externalEnabled.value = Boolean(stored.external);
            }
            showPreferences.value = true;
            isVisible.value = true;
        }
    }
);
</script>

<template>
    <aside
        v-if="isVisible"
        class="cookie-banner"
        role="region"
        aria-label="Aviso y configuración de cookies"
    >
        <div class="cookie-banner__head">
            <h2 class="cookie-banner__title">Privacidad y cookies</h2>
            <p class="cookie-banner__text">
                Usamos almacenamiento técnico necesario para recordar tu preferencia y recursos externos bajo demanda (WhatsApp, Instagram, Google Maps). No utilizamos cookies publicitarias. Consulta nuestra
                <button type="button" class="cookie-link-btn" @click="emit('open-legal', 'cookies')">Política de Cookies</button>
                y la
                <button type="button" class="cookie-link-btn" @click="emit('open-legal', 'privacidad')">Política de Privacidad</button>.
            </p>
        </div>

        <div v-if="showPreferences" class="cookie-prefs">
            <div class="cookie-toggle-row">
                <div>
                    <span class="cookie-toggle-row__title">Cookies técnicas y necesarias</span>
                    <span class="cookie-toggle-row__desc">Recuerdan tu elección de privacidad. Siempre activas.</span>
                </div>
                <span class="cookie-always-on">Siempre activas</span>
            </div>

            <label class="cookie-toggle-row cookie-toggle-row--interactive" for="cookie-external-toggle">
                <div>
                    <span class="cookie-toggle-row__title">Preferencias y servicios externos</span>
                    <span class="cookie-toggle-row__desc">Tipografía web y accesos directos a WhatsApp, Instagram y Google Maps.</span>
                </div>
                <input
                    id="cookie-external-toggle"
                    v-model="externalEnabled"
                    type="checkbox"
                    class="cookie-checkbox"
                >
            </label>
        </div>

        <div class="cookie-banner__actions">
            <button type="button" class="btn-espacio btn-espacio--primary btn-espacio--sm" @click="acceptAll">
                Aceptar todas
            </button>
            <button type="button" class="btn-espacio btn-espacio--outline btn-espacio--sm" @click="acceptNecessaryOnly">
                Solo necesarias
            </button>
            <button
                v-if="!showPreferences"
                type="button"
                class="btn-espacio btn-espacio--soft btn-espacio--sm"
                @click="showPreferences = true"
            >
                Configurar
            </button>
            <button
                v-else
                type="button"
                class="btn-espacio btn-espacio--soft btn-espacio--sm"
                @click="saveCustomPreferences"
            >
                Guardar preferencias
            </button>
        </div>
    </aside>
</template>
