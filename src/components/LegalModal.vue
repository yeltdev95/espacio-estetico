<script setup>
import { computed, onBeforeUnmount, watch } from 'vue';
import { LEGAL_UPDATED_AT, legalDocs } from '../data/legal';

const props = defineProps({
    modelValue: {
        type: Boolean,
        default: false,
    },
    activeDocId: {
        type: String,
        default: 'privacidad',
    },
});

const emit = defineEmits(['update:modelValue', 'update:activeDocId', 'open-cookie-settings']);

const activeDoc = computed(
    () => legalDocs.find((doc) => doc.id === props.activeDocId) || legalDocs[0]
);

function closeModal() {
    emit('update:modelValue', false);
}

function selectDoc(id) {
    emit('update:activeDocId', id);
}

function handleKeydown(event) {
    if (event.key === 'Escape' && props.modelValue) {
        closeModal();
    }
}

watch(
    () => props.modelValue,
    (isOpen) => {
        if (isOpen) {
            document.body.style.overflow = 'hidden';
            document.addEventListener('keydown', handleKeydown);
        } else {
            document.body.style.overflow = '';
            document.removeEventListener('keydown', handleKeydown);
        }
    },
    { immediate: true }
);

onBeforeUnmount(() => {
    document.body.style.overflow = '';
    document.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <Teleport to="body">
        <div
            v-if="modelValue"
            class="legal-backdrop"
            role="presentation"
            @click.self="closeModal"
        >
            <div
                class="legal-dialog"
                role="dialog"
                aria-modal="true"
                aria-labelledby="legal-modal-title"
            >
                <div class="legal-dialog__header">
                    <div>
                        <h2 id="legal-modal-title" class="legal-dialog__title">{{ activeDoc.title }}</h2>
                        <span class="legal-dialog__updated">Actualizado: {{ LEGAL_UPDATED_AT }}</span>
                    </div>
                    <button
                        type="button"
                        class="legal-dialog__close"
                        aria-label="Cerrar ventana legal"
                        @click="closeModal"
                    >
                        <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                <div class="legal-tabs" role="tablist" aria-label="Documentos legales">
                    <button
                        v-for="doc in legalDocs"
                        :key="doc.id"
                        type="button"
                        role="tab"
                        class="legal-tab"
                        :aria-selected="activeDoc.id === doc.id ? 'true' : 'false'"
                        @click="selectDoc(doc.id)"
                    >
                        {{ doc.label }}
                    </button>
                </div>

                <div class="legal-body">
                    <section
                        v-for="section in activeDoc.sections"
                        :key="section.heading"
                        class="legal-section"
                    >
                        <h3 class="legal-section__heading">{{ section.heading }}</h3>
                        <p v-for="paragraph in section.paragraphs" :key="paragraph" class="legal-section__text">
                            {{ paragraph }}
                        </p>

                        <ul v-if="section.items && section.items.length" class="legal-section__list">
                            <li v-for="item in section.items" :key="item">{{ item }}</li>
                        </ul>

                        <div v-if="section.cookiesTable && section.cookiesTable.length" class="legal-cookie-table">
                            <div
                                v-for="cookie in section.cookiesTable"
                                :key="cookie.name"
                                class="legal-cookie-row"
                            >
                                <div class="legal-cookie-row__head">
                                    <span class="legal-cookie-row__name">{{ cookie.name }}</span>
                                    <span class="legal-cookie-row__cat">{{ cookie.category }}</span>
                                </div>
                                <p class="legal-cookie-row__purpose">{{ cookie.purpose }}</p>
                                <span class="legal-cookie-row__duration">Duración: {{ cookie.duration }}</span>
                            </div>
                        </div>
                    </section>

                    <div v-if="activeDoc.id === 'cookies'" class="legal-cookie-cta">
                        <button
                            type="button"
                            class="btn-espacio btn-espacio--primary btn-espacio--sm"
                            @click="emit('open-cookie-settings')"
                        >
                            Cambiar mis preferencias de cookies
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>
