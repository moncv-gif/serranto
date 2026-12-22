<?php
$site = [
    'name' => 'SERRANTO',
    'legal' => 'SERRANTO, S.A. DE C.V.',
    'tagline' => 'Consultoría administrativa y gestión legal',
    'description' => 'Soluciones integrales en consultoría administrativa y gestión de trámites legales para empresas. Gestoría, consultoría financiera y asesoría corporativa.',
    'url' => '' // Agregar dominio cuando esté disponible
];

$contact = [
    'email' => 'serrserranto@gmail.com',
    'phone' => '+523310642445',
    'phone_display' => '+52 33 1064 2445',
    'whatsapp' => '523310642445', // número en formato internacional sin +
    'whatsapp_display' => '+52 33 1064 2445',
    'hours' => 'Lunes a viernes · 9:00 a 18:00 hrs.',
    'address' => 'Justo Sierra 2899, Int. 55, Vallarta Norte, Guadalajara, Jalisco, C.P. 44690',
    'maps' => ''
];

$nav = [
    ['label' => 'Inicio', 'href' => '#inicio'],
    ['label' => 'Servicios', 'href' => '#servicios'],
    ['label' => 'Nosotros', 'href' => '#nosotros'],
    ['label' => 'Contacto', 'href' => '#contacto'],
];

$hero = [
    'eyebrow' => 'Excelencia · Estrategia · Confianza',
    'title' => 'Soluciones integrales en <span>consultoría administrativa</span> y gestión de trámites legales para tu empresa.',
    'subtitle' => 'Somos el aliado estratégico de tu empresa. Facilitamos tus procesos administrativos, corporativos y legales con soluciones profesionales, eficientes y confiables.',
    'cta_primary' => ['label' => 'Cotiza tu trámite', 'href' => '#contacto'],
    'cta_secondary' => ['label' => 'Hablar por WhatsApp', 'href' => 'https://wa.me/' . $contact['whatsapp']],
    'trust' => [
        'Acompañamiento integral',
        'Confidencialidad',
        'Enfoque en cumplimiento'
    ]
];

$services_main = [
    [
        'num' => '01',
        'title' => 'Gestoría y Trámites Legales',
        'desc' => 'Acompañamiento en tramitología administrativa, permisos ante autoridades e intermediación y representación legal.',
        'items' => [
            'Permisos y licencias',
            'Documentación legal',
            'Tramitología administrativa',
            'Intermediación y representación',
            'Seguimiento de expedientes'
        ]
    ],
    [
        'num' => '02',
        'title' => 'Consultoría Administrativa y Financiera',
        'desc' => 'Planeación de negocios, optimización de procesos y asesoría contable y estratégica para fortalecer tu operación.',
        'items' => [
            'Planeación empresarial',
            'Asesoría contable',
            'Consultoría financiera y fiscal',
            'Optimización de procesos',
            'Dirección de negocios'
        ]
    ],
    [
        'num' => '03',
        'title' => 'Asesoría Legal y Corporativa',
        'desc' => 'Apoyo integral en materias fiscal, mercantil y laboral para empresas, con enfoque en cumplimiento y estructura sólida.',
        'items' => [
            'Consultoría mercantil',
            'Asesoría laboral',
            'Consultoría corporativa',
            'Recursos humanos',
            'Cumplimiento empresarial'
        ]
    ],
];

$services_complementary = [
    [
        'title' => 'Recursos Humanos',
        'desc' => 'Reclutamiento, selección y gestión del capital humano.'
    ],
    [
        'title' => 'Mercadotecnia',
        'desc' => 'Estrategias de promoción, posicionamiento y desarrollo comercial.'
    ],
    [
        'title' => 'Asistencia Técnica y Tecnológica',
        'desc' => 'Soluciones técnicas y tecnológicas para mejorar la operación empresarial.'
    ],
];

$process = [
    ['num' => '01', 'title' => 'Diagnóstico', 'desc' => 'Escuchamos tu necesidad y revisamos el contexto de tu empresa o trámite.'],
    ['num' => '02', 'title' => 'Estrategia', 'desc' => 'Definimos la ruta administrativa o legal más clara y eficiente.'],
    ['num' => '03', 'title' => 'Gestión', 'desc' => 'Ejecutamos el trámite o la consultoría con seguimiento puntual.'],
    ['num' => '04', 'title' => 'Acompañamiento', 'desc' => 'Te mantenemos informado hasta el cierre y cumplimiento del objetivo.'],
];

$about = [
    'eyebrow' => 'Sobre nosotros',
    'title' => 'Tu aliado estratégico en gestión empresarial y cumplimiento legal.',
    'paragraphs' => [
        '<strong>SERRANTO, S.A. DE C.V.</strong> es una firma aliada estratégica en gestión empresarial y cumplimiento legal.',
        'Brindamos acompañamiento profesional a empresas y organizaciones, facilitando sus procesos administrativos, corporativos y regulatorios.',
        'Trabajamos con una visión integral orientada a la eficiencia, la organización y el cumplimiento de los objetivos de nuestros clientes.'
    ],
    'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1000&q=85',
    'image_alt' => 'Oficinas corporativas de SERRANTO',
    'values' => [
        ['title' => 'Compromiso', 'desc' => 'Atención profesional y cercana en cada caso.'],
        ['title' => 'Estrategia', 'desc' => 'Soluciones efectivas orientadas a resultados.'],
        ['title' => 'Confianza', 'desc' => 'Transparencia y confidencialidad en cada gestión.'],
        ['title' => 'Eficiencia', 'desc' => 'Procesos claros, ordenados y oportunos.'],
    ]
];

$form_services = [
    'Gestoría y trámites legales',
    'Consultoría administrativa y financiera',
    'Asesoría legal y corporativa',
    'Recursos humanos',
    'Mercadotecnia',
    'Asistencia técnica y tecnológica',
    'Otro'
];