<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    /**
     * Render the main Espacio Estético Nancy Lucena landing page.
     */
    public function index(): View
    {
        $pillars = [
            [
                'id' => 'estetica-facial',
                'label' => 'Estética Facial',
                'title' => 'Cuidado facial y renovación celular',
                'summary' => 'La limpieza facial elimina impurezas, grasa, células muertas y contaminación ambiental que obstruyen los poros; estimula la regeneración celular y la producción de colágeno para mantener un cutis uniforme, radiante y saludable (recomendada al menos una vez al mes).',
                'image' => 'images/limpieza.jpg',
                'image_alt' => 'Sesión de limpieza facial profunda en Espacio Estético Nancy Lucena',
                'treatments' => [
                    [
                        'name' => 'Limpieza facial profunda',
                        'detail' => 'Eliminación de impurezas, puntos negros, espinillas y exceso de grasa para oxigenar los poros y devolver luminosidad natural.',
                    ],
                    [
                        'name' => 'Tratamiento para control de acné',
                        'detail' => 'Protocolo higienizante y calmante para brotes activos, piel grasa e irritaciones cutáneas.',
                    ],
                    [
                        'name' => 'Despigmentación y manchas',
                        'detail' => 'Cuidado orientado a atenuar manchas e imperfecciones para lograr un cutis uniforme y rejuvenecido.',
                    ],
                    [
                        'name' => 'Líneas de expresión y colágeno',
                        'detail' => 'Estimulación de regeneración celular y firmeza facial para suavizar líneas de expresión.',
                    ],
                ],
            ],
            [
                'id' => 'masoterapia',
                'label' => 'Spa & Masoterapia',
                'title' => 'Masajes terapéuticos, relajantes y corporales',
                'summary' => 'Los masajes son fundamentales para la salud física y mental; cada sesión combina técnicas manuales adaptadas a tu objetivo de descanso, circulación o remodelado corporal.',
                'image' => 'images/masoterapia-spa.jpg',
                'image_alt' => 'Cabina de spa y sesión de masoterapia relajante con aceites botánicos',
                'treatments' => [
                    [
                        'name' => 'Masajes reductivos y moldeadores',
                        'detail' => 'Maniobras activadoras orientadas a estimular la circulación local y tonificar zonas específicas.',
                    ],
                    [
                        'name' => 'Masajes relajantes',
                        'detail' => 'Presión armónica y envolvente para soltar tensiones acumuladas y favorecer un descanso reparador.',
                    ],
                    [
                        'name' => 'Terapia antiestrés',
                        'detail' => 'Descarga focalizada en espalda, cuello y hombros para aliviar fatiga diaria y sobrecarga nerviosa.',
                    ],
                    [
                        'name' => 'Masajes circulatorios',
                        'detail' => 'Estimulación del retorno venoso para aliviar piernas cansadas y mejorar la oxigenación de los tejidos.',
                    ],
                    [
                        'name' => 'Drenaje linfático manual',
                        'detail' => 'Maniobras suaves y rítmicas que favorecen la absorción de líquidos retenidos y la desinflamación.',
                    ],
                ],
            ],
            [
                'id' => 'ortopedia',
                'label' => 'Ortopedia & Rehabilitación',
                'title' => 'Terapia manual sobre músculos, tendones y articulaciones',
                'summary' => 'Técnica terapéutica manual aplicada sobre músculos, tendones y ligamentos para reducir el dolor, mejorar la circulación y recuperar la flexibilidad y movilidad articular, integrándose con rehabilitación postoperatoria.',
                'image' => 'images/ortopedia-rehab.jpg',
                'image_alt' => 'Sesión de terapia manual ortopédica y rehabilitación articular',
                'treatments' => [
                    [
                        'name' => 'Masoterapia terapéutica y fisioterapia manual',
                        'detail' => 'Aplicación controlada de presión sobre tejidos blandos para tratar afecciones musculares y tendinosas.',
                    ],
                    [
                        'name' => 'Rehabilitación y drenaje postoperatorio',
                        'detail' => 'Acompañamiento manual progresivo tras cirugías para favorecer el drenaje, reducir edema y acelerar la recuperación.',
                    ],
                    [
                        'name' => 'Alivio de contracturas y tensión muscular',
                        'detail' => 'Trabajo profundo para liberar sobrecargas cervicales, dorsales y lumbares.',
                    ],
                    [
                        'name' => 'Flexibilidad y movilidad articular',
                        'detail' => 'Técnicas manuales orientadas a recuperar amplitud de movimiento y prevenir rigidez.',
                    ],
                ],
            ],
        ];

        $reels = [
            [
                'title' => 'Limpieza Facial Profunda',
                'caption' => 'Extracción cuidadosa, oxigenación y renovación celular en cabina.',
                'image' => 'images/limpieza.jpg',
                'image_alt' => 'Reel de limpieza facial profunda en Espacio Estético Nancy Lucena',
            ],
            [
                'title' => 'Spa & Masoterapia',
                'caption' => 'Masajes relajantes, antiestrés, circulatorios y drenaje linfático.',
                'image' => 'images/masoterapia-spa.jpg',
                'image_alt' => 'Reel de spa y masoterapia en cabina',
            ],
            [
                'title' => 'Ortopedia & Rehabilitación',
                'caption' => 'Terapia manual muscular, tendinosa y recuperación postoperatoria.',
                'image' => 'images/ortopedia-rehab.jpg',
                'image_alt' => 'Reel de ortopedia y rehabilitación manual',
            ],
            [
                'title' => 'Cabina en Barquisimeto',
                'caption' => 'Ambiente privado en el Centro Profesional E.A.S, previa cita.',
                'image' => 'images/hero-spa.jpg',
                'image_alt' => 'Reel del espacio clínico en Barquisimeto',
            ],
        ];

        return view('template', [
            'pillars' => $pillars,
            'reels' => $reels,
            'whatsappNumber' => '584169564822',
            'whatsappDisplay' => '+58 416-9564822',
            'instagramHandle' => '@espacioesteticove',
            'instagramProfileUrl' => 'https://www.instagram.com/espacioesteticove/',
            'instagramReelsUrl' => 'https://www.instagram.com/espacioesteticove/reels/',
            'locationAddress' => 'Centro Profesional E.A.S, Carrera 18 esquina con Calle 21, Barquisimeto, Estado Lara, Venezuela',
            'mapsUrl' => 'https://www.google.com/maps/search/?api=1&query=Centro+Profesional+EAS+Carrera+18+Calle+21+Barquisimeto+Lara+Venezuela',
        ]);
    }

    /**
     * Redirect legacy masoterapist route to the Masoterapia section.
     */
    public function masoterapistView(): RedirectResponse
    {
        return redirect(route('index') . '#masoterapia');
    }

    /**
     * Redirect legacy contact route to the appointment section.
     */
    public function contactView(): RedirectResponse
    {
        return redirect(route('index') . '#agendar');
    }

    /**
     * Redirect legacy clear-face route to the Facial Esthetics section.
     */
    public function clearView(): RedirectResponse
    {
        return redirect(route('index') . '#estetica-facial');
    }
}
