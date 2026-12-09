import { clinicInfo } from './clinic';

export const LEGAL_UPDATED_AT = 'Diciembre 2026';

export const legalDocs = [
    {
        id: 'aviso-legal',
        label: 'Aviso Legal',
        title: 'Aviso Legal e Información del Titular',
        sections: [
            {
                heading: '1. Titularidad del sitio web',
                paragraphs: [
                    `El presente sitio web corresponde a ${clinicInfo.brand} ${clinicInfo.specialist}, centro de estética facial, spa, masoterapia y apoyo en rehabilitación ortopédica con sede en ${clinicInfo.locationAddress}.`,
                    `Canales oficiales de atención directa: WhatsApp ${clinicInfo.whatsappDisplay} e Instagram ${clinicInfo.instagramHandle}.`,
                ],
            },
            {
                heading: '2. Objeto y naturaleza informativa',
                paragraphs: [
                    'Esta página tiene como finalidad dar a conocer los servicios estéticos, corporales y terapéuticos ofrecidos por el centro, así como facilitar el contacto voluntario del visitante para consultar disponibilidad y agendar citas previa coordinación.',
                    'Los textos descriptivos de cada tratamiento tienen carácter estrictamente informativo y orientativo. En ningún caso sustituyen una valoración clínica presencial, diagnóstico médico ni prescripción terapéutica individualizada.',
                ],
            },
            {
                heading: '3. Propiedad intelectual y derechos de imagen',
                paragraphs: [
                    `La marca, el logotipo de ${clinicInfo.brand}, los textos, la estructura visual y el material fotográfico publicado en este sitio pertenecen a su titular o se utilizan con autorización para fines promocionales del centro. Queda prohibida su reproducción total o parcial con fines comerciales sin consentimiento previo.`,
                ],
            },
            {
                heading: '4. Enlaces externos y disponibilidad',
                paragraphs: [
                    'El sitio incluye enlaces hacia plataformas de terceros (WhatsApp, Instagram y Google Maps) para comodidad del visitante. Al acceder a dichos servicios externos, el usuario queda sujeto a sus respectivas políticas de privacidad y condiciones de uso.',
                    'La legislación aplicable para la interpretación de este aviso legal y las condiciones del servicio es la vigente en la República Bolivariana de Venezuela.',
                ],
            },
        ],
    },
    {
        id: 'privacidad',
        label: 'Política de Privacidad',
        title: 'Política de Privacidad y Tratamiento de Datos',
        sections: [
            {
                heading: '1. Principio de minimización de datos',
                paragraphs: [
                    'Esta landing page es un sitio web estático: no cuenta con bases de datos propias ni almacena en servidores propios la información que escribes en el formulario de solicitud de cita.',
                    'Cuando completas tu nombre, tratamiento de interés, horario preferido o notas opcionales en el formulario, el navegador únicamente genera un texto de vista previa y construye un enlace directo hacia WhatsApp para que tú decidas si deseas enviarlo.',
                ],
            },
            {
                heading: '2. Finalidad al contactarnos voluntariamente',
                paragraphs: [
                    `Si decides iniciar una conversación por WhatsApp (${clinicInfo.whatsappDisplay}) o a través de Instagram (${clinicInfo.instagramHandle}), los datos que compartas voluntariamente se utilizarán exclusivamente para:`,
                ],
                items: [
                    'Responder consultas sobre tratamientos faciales, masoterapia, spa o rehabilitación ortopédica.',
                    'Coordinar, confirmar o reprogramar citas presenciales en Barquisimeto.',
                    'Conocer consideraciones previas relevantes para tu comodidad y seguridad en cabina.',
                ],
            },
            {
                heading: '3. Servicios de terceros involucrados',
                paragraphs: [
                    'Al navegar o utilizar los enlaces externos de este sitio pueden intervenir los siguientes proveedores técnicos bajo sus propias políticas:',
                ],
                items: [
                    'Alojamiento web estático (Netlify) para servir los archivos HTML, CSS, JavaScript e imágenes del sitio.',
                    'Google Fonts para la carga tipográfica del diseño editorial.',
                    'WhatsApp (Meta), Instagram (Meta) y Google Maps únicamente cuando pulsas de forma voluntaria los enlaces o botones correspondientes.',
                ],
            },
            {
                heading: '4. Conservación, seguridad y derechos del usuario',
                paragraphs: [
                    'No vendemos, cedemos ni compartimos tus datos personales con terceros con fines publicitarios o de prospección comercial.',
                    `Puedes solicitar en cualquier momento acceso, rectificación, actualización o eliminación de los mensajes y datos que hayas compartido directamente por mensajería escribiendo al WhatsApp ${clinicInfo.whatsappDisplay}.`,
                ],
            },
        ],
    },
    {
        id: 'cookies',
        label: 'Política de Cookies',
        title: 'Política de Cookies y Almacenamiento Local',
        sections: [
            {
                heading: '1. ¿Qué son las cookies y el almacenamiento local?',
                paragraphs: [
                    'Las cookies y tecnologías equivalentes como localStorage son pequeños registros que tu navegador guarda para recordar ciertas preferencias técnicas mientras visitas una página web.',
                ],
            },
            {
                heading: '2. Categorías utilizadas en este sitio',
                paragraphs: [
                    'Este sitio web no utiliza cookies publicitarias, píxeles de seguimiento ni analítica de perfilado comercial. Únicamente emplea las siguientes categorías:',
                ],
                cookiesTable: [
                    {
                        name: 'espacio_cookie_consent',
                        category: 'Técnica / Necesaria (localStorage)',
                        purpose: 'Guarda tu elección del banner de cookies (aceptar todas, solo necesarias o preferencias personalizadas) para no mostrarte el aviso en cada visita.',
                        duration: 'Persistente hasta que la borres o cambies tus preferencias',
                    },
                    {
                        name: 'Recursos y enlaces externos',
                        category: 'Preferencias y servicios de terceros',
                        purpose: 'Carga tipográfica (Google Fonts) e integración bajo demanda con enlaces hacia WhatsApp, Instagram y Google Maps al interactuar con ellos.',
                        duration: 'Según la configuración de cada proveedor y tu navegador',
                    },
                ],
            },
            {
                heading: '3. Cómo gestionar o revocar tu consentimiento',
                paragraphs: [
                    'Puedes modificar o retirar tu consentimiento en cualquier momento desde el botón «Configurar cookies» ubicado en el pie de página o mediante el botón disponible debajo de esta política.',
                    'También puedes bloquear o eliminar cookies y datos de sitios desde la configuración de privacidad de tu navegador (Chrome, Edge, Safari o Firefox).',
                ],
            },
        ],
    },
    {
        id: 'terminos',
        label: 'Términos y Condiciones',
        title: 'Términos y Condiciones de Uso y Citas',
        sections: [
            {
                heading: '1. Uso del sitio web',
                paragraphs: [
                    `El acceso y navegación en este sitio web es gratuito y está destinado a personas interesadas en conocer o contratar los servicios de ${clinicInfo.brand} ${clinicInfo.specialist}. El usuario se compromete a hacer un uso lícito y respetuoso de sus canales de contacto.`,
                ],
            },
            {
                heading: '2. Reserva, confirmación y reprogramación de citas',
                paragraphs: [
                    `Todas las sesiones se realizan bajo modalidad de atención previa cita, sujeta a confirmación expresa de día y hora a través de WhatsApp (${clinicInfo.whatsappDisplay}).`,
                    'El envío de una solicitud mediante el formulario no implica reserva automática hasta recibir confirmación de disponibilidad por parte de la especialista.',
                    'En caso de no poder asistir, agradecemos notificar con anticipación por WhatsApp para reprogramar tu espacio y ofrecer una atención puntual a todos los visitantes.',
                ],
            },
            {
                heading: '3. Evaluación presencial y criterio profesional',
                paragraphs: [
                    'Antes de iniciar cualquier protocolo de estética facial, masoterapia, drenaje linfático o terapia manual ortopédica, se realiza una valoración presencial en cabina.',
                    'Por seguridad del cliente, un procedimiento puede adaptarse o posponerse si existen contraindicaciones cutáneas, musculares o médicas detectadas en la consulta inicial.',
                ],
            },
            {
                heading: '4. Modificaciones',
                paragraphs: [
                    `${clinicInfo.brand} ${clinicInfo.specialist} podrá actualizar el catálogo de servicios y los presentes términos y políticas legales para reflejar mejoras operativas o requerimientos normativos vigentes.`,
                ],
            },
        ],
    },
];
