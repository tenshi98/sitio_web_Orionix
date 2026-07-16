<?php
/*******************************************************************************************************************/
/*                                              Se define la clase                                                 */
/*******************************************************************************************************************/
class main extends ControllerWeb {

    /******************************************************************************/
    //Constructor
    public function __construct(){
        /*=========== Se instancian los datos ===========*/
        $mailSender    = new MailSender();
        /*=========== Se instancian los datos ===========*/
        parent::__construct($mailSender);
    }

    /******************************************************************************/
    /*                                  VISTAS                                    */
    /******************************************************************************/
    /******************************************************************************/
    //Vista - Index
    public function index($f3){

        /******************************/
        //Se agregan datos
        $SiteData = [
            'Titulo'              => ConfigAPP::SOFTWARE['Titulo'],
            'SoftName'            => ConfigAPP::SOFTWARE['SoftName'],
            'Slogan'              => ConfigAPP::SOFTWARE['Slogan'],
            'Descripcion'         => ConfigAPP::SOFTWARE['Descripcion'],
            'Autor'               => ConfigAPP::SOFTWARE['Autor'],
            'Keywords'            => ConfigAPP::SOFTWARE['Keywords'],
            'URL'                 => ConfigAPP::SOFTWARE['URL'],
            'Domain'              => ConfigAPP::SOFTWARE['Domain'],
            'Preview'             => ConfigAPP::SOFTWARE['Preview'],
            'Direccion'           => ConfigAPP::SOFTWARE['Direccion'],
            'Direccion1'          => ConfigAPP::SOFTWARE['Direccion1'],
            'Direccion2'          => ConfigAPP::SOFTWARE['Direccion2'],
            'FonoPrint1'          => ConfigAPP::SOFTWARE['FonoPrint1'],
            'FonoPrint2'          => ConfigAPP::SOFTWARE['FonoPrint2'],
            'FonoCall1'           => ConfigAPP::SOFTWARE['FonoCall1'],
            'FonoCall2'           => ConfigAPP::SOFTWARE['FonoCall2'],
            'Email'               => ConfigAPP::SOFTWARE['Email'],
            'LinkTwitter'         => ConfigAPP::SOFTWARE['LinkTwitter'],
            'LinkFacebook'        => ConfigAPP::SOFTWARE['LinkFacebook'],
            'LinkLinkedin'        => ConfigAPP::SOFTWARE['LinkLinkedin'],
            'LinkInstagram'       => ConfigAPP::SOFTWARE['LinkInstagram'],
            'LinkYoutube'         => ConfigAPP::SOFTWARE['LinkYoutube'],
            'Col1_Title'          => ConfigAPP::SOFTWARE['Col1_Title'],
            'Col1_Link1_Title'    => ConfigAPP::SOFTWARE['Col1_Link1_Title'],
            'Col1_Link1_Link'     => ConfigAPP::SOFTWARE['Col1_Link1_Link'],
            'Col1_Link2_Title'    => ConfigAPP::SOFTWARE['Col1_Link2_Title'],
            'Col1_Link2_Link'     => ConfigAPP::SOFTWARE['Col1_Link2_Link'],
            'Col1_Link3_Title'    => ConfigAPP::SOFTWARE['Col1_Link3_Title'],
            'Col1_Link3_Link'     => ConfigAPP::SOFTWARE['Col1_Link3_Link'],
            'Col1_Link4_Title'    => ConfigAPP::SOFTWARE['Col1_Link4_Title'],
            'Col1_Link4_Link'     => ConfigAPP::SOFTWARE['Col1_Link4_Link'],
            'Col1_Link5_Title'    => ConfigAPP::SOFTWARE['Col1_Link5_Title'],
            'Col1_Link5_Link'     => ConfigAPP::SOFTWARE['Col1_Link5_Link'],
            'Col1_Link6_Title'    => ConfigAPP::SOFTWARE['Col1_Link6_Title'],
            'Col1_Link6_Link'     => ConfigAPP::SOFTWARE['Col1_Link6_Link'],
            'Col2_Title'          => ConfigAPP::SOFTWARE['Col2_Title'],
            'Col2_Link1_Title'    => ConfigAPP::SOFTWARE['Col2_Link1_Title'],
            'Col2_Link1_Link'     => ConfigAPP::SOFTWARE['Col2_Link1_Link'],
            'Col2_Link2_Title'    => ConfigAPP::SOFTWARE['Col2_Link2_Title'],
            'Col2_Link2_Link'     => ConfigAPP::SOFTWARE['Col2_Link2_Link'],
            'Col2_Link3_Title'    => ConfigAPP::SOFTWARE['Col2_Link3_Title'],
            'Col2_Link3_Link'     => ConfigAPP::SOFTWARE['Col2_Link3_Link'],
            'Col2_Link4_Title'    => ConfigAPP::SOFTWARE['Col2_Link4_Title'],
            'Col2_Link4_Link'     => ConfigAPP::SOFTWARE['Col2_Link4_Link'],
            'Col2_Link5_Title'    => ConfigAPP::SOFTWARE['Col2_Link5_Title'],
            'Col2_Link5_Link'     => ConfigAPP::SOFTWARE['Col2_Link5_Link'],
            'Col2_Link6_Title'    => ConfigAPP::SOFTWARE['Col2_Link6_Title'],
            'Col2_Link6_Link'     => ConfigAPP::SOFTWARE['Col2_Link6_Link'],

        ];

        /******************************/
        //Se agregan datos
        $Hero = [
            'Items'  => [
                [
                    'IMG'       => 'carousel-1.jpg',
                    'Titulo'    => 'La Primera PMO Digital con IA y Especialistas Humanos',
                    'Subtitulo' => 'Consultoría Estratégica + PMO Tecnológico Permanente',
                    'Butons'    => [
                        ['Modal' => '',    'pin' => '', 'Link' => 'demo', 'Texto' => 'Agendar Demo Personalizada', 'class' => 'btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft',],
                        ['Modal' => 'exampleModal', 'pin' => '', 'Link' => '',     'Texto' => 'Ver Cómo Funciona',          'class' => 'btn btn-outline-light py-md-3 px-md-5 animated slideInRight',],
                    ],
                ],
                [
                    'IMG'       => 'carousel-2.jpg',
                    'Titulo'    => 'La Primera PMO Digital con IA y Especialistas Humanos',
                    'Subtitulo' => '',
                    'Butons'    => [
                        ['pin' => '', 'Link' => 'demo', 'Texto' => 'Agendar Demo Personalizada', 'class' => 'btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft',],
                        ['pin' => '', 'Link' => 'how',  'Texto' => 'Ver Cómo Funciona',          'class' => 'btn btn-outline-light py-md-3 px-md-5 animated slideInRight',],
                    ],
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $QueEs = [
            'Items'  => [
                [
                    'IMG'         => 'feature.jpg',
                    'TituloFicha' => '¿Qué es?',
                    'Titulo'      => '¿Qué es una PMO y Por Qué la Necesitas en Formato Digital?',
                    'Subtitulo'   => '',
                    'Contenido'   => 'El Problema Tradicional<br>Implementar una PMO tradicional requiere:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Contratar equipo especializado (4-6 personas)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => '6-12 meses para estar operativa',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Capacitación continua en metodologías PMI',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Herramientas adicionales (software de gestión)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Alto riesgo de rotación de personal',],
                    ],
                ],
                [
                    'IMG'         => 'feature.jpg',
                    'TituloFicha' => 'Plataforma Tecnológica',
                    'Titulo'      => 'Plataforma Tecnológica PMI-Compliant',
                    'Subtitulo'   => 'La Solución Orionix: PMO Digital Completa',
                    'Contenido'   => 'Sistema digital que implementa las mejores prácticas del PMBoK (Project Management Body of Knowledge):',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Gestión de portafolio de proyectos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Planificación y programación (Gantt, Kanban, Scrum)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Gestión de recursos y presupuestos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Control de riesgos y issues',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Reporting ejecutivo en tiempo real',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Dashboard de KPIs estratégicos',],
                    ],
                ],
                [
                    'IMG'         => 'blog-3.jpg',
                    'TituloFicha' => 'Especialistas',
                    'Titulo'      => 'Especialistas Humanos Certificados (PMP)',
                    'Subtitulo'   => 'La Solución Orionix: PMO Digital Completa',
                    'Contenido'   => 'Equipo de consultores expertos disponibles permanentemente:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Consultor estratégico dedicado (20 hrs/mes año 1)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Especialistas PMI certificados',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Mentores en metodologías ágiles y tradicionales',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Analistas de optimización de procesos',],
                    ],
                ],
                [
                    'IMG'         => 'blog-1.jpg',
                    'TituloFicha' => 'IA Integrada',
                    'Titulo'      => 'Inteligencia Artificial Integrada',
                    'Subtitulo'   => 'La Solución Orionix: PMO Digital Completa',
                    'Contenido'   => 'IA que potencia la gestión empresarial:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Análisis predictivo de riesgos de proyectos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Optimización automática de recursos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Recomendaciones estratégicas basadas en data',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Detección temprana de desvíos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Forecasting de plazos y costos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Aprendizaje continuo de tu operación',],
                    ],
                ],
                [
                    'IMG'         => 'blog-2.jpg',
                    'TituloFicha' => 'Consultoría',
                    'Titulo'      => 'Consultoría Estratégica Permanente',
                    'Subtitulo'   => 'La Solución Orionix: PMO Digital Completa',
                    'Contenido'   => '',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Revisiones trimestrales de desempeño PMO',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Optimización continua de procesos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Implementación de mejores prácticas PMI',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Capacitación de tu equipo interno',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Roadmap de madurez organizacional',],
                    ],
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $Aplicacion = [
            'IMG'       => 'about.jpg',
            'Titulo'    => 'Aplicable a CUALQUIER Proceso Empresarial',
            'Subtitulo' => 'Aplicable a CUALQUIER Proceso Empresarial',
            'Texto1'    => 'ORIONIX se adapta a la gestión de:',
            'Texto2'    => 'NO es un software más. Es tu PMO completa en formato digital.',
            'Elementos'   => [
                ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Proyectos de construcción (cronogramas, presupuestos, subcontratos)',],
                ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Operaciones retail (expansión tiendas, remodelaciones, logística)',],
                ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Proyectos de servicios (implementaciones clientes, delivery)',],
                ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Gestión educativa (proyectos institucionales, infraestructura)',],
                ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Proyectos industriales (producción, mantenimiento, mejora continua)',],
                ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Desarrollo de software (sprints, releases, roadmaps)',],
                ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Proyectos de marketing (campañas, lanzamientos)',],
                ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Cualquier iniciativa estratégica de tu empresa',],
            ],
        ];

        /******************************/
        //Se agregan datos
        $Solucion = [
            'Titulo'    => 'Todo lo que Incluye PMO Orionix',
            'Subtitulo' => 'Una inversión única que te entrega una PMO completa y operativa, sin costos ocultos ni sorpresas.',
            'Items'  => [
                [
                    'IMG'         => 'blog-1.jpg',
                    'TituloFicha' => 'Componente 1',
                    'Titulo'      => 'Componente 1: Plataforma Tecnológica PMO',
                    'Contenido'   => 'Sistema completo de gestión de proyectos:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Gestión de portafolio multiproyecto',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Planificación estratégica y operativa',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Gestión de recursos humanos y materiales',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Control presupuestario y financiero',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Gestión de riesgos e issues',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Colaboración en tiempo real (equipo distribuido)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Gestión documental centralizada',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Reportería ejecutiva automatizada',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Dashboards personalizables',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Alertas y notificaciones inteligentes',],
                    ],
                ],
                [
                    'IMG'         => 'blog-1.jpg',
                    'TituloFicha' => 'Componente 2',
                    'Titulo'      => 'Componente 2: Equipo Humano Especializado',
                    'Contenido'   => 'Consultores certificados PMI/PMP a tu disposición:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Consultor estratégico dedicado (20 horas/mes año 1)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Sesiones de planificación estratégica',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Revisiones de desempeño de proyectos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Asesoría en metodologías (tradicional, ágil, híbrida)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Mentoría para tu equipo interno',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Workshops de mejores prácticas PMI',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Análisis de lecciones aprendidas',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Optimización continua de procesos',],
                    ],
                ],
                [
                    'IMG'         => 'blog-1.jpg',
                    'TituloFicha' => 'Componente 3',
                    'Titulo'      => 'Componente 3: Inteligencia Artificial',
                    'Contenido'   => 'IA que trabaja 24/7 optimizando tu gestión:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Análisis predictivo de riesgos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Forecasting de plazos y presupuestos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Detección automática de desvíos críticos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Recomendaciones de optimización de recursos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Identificación de dependencias críticas',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Priorización inteligente de proyectos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Análisis de tendencias y patrones',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Simulación de escenarios',],
                    ],
                ],
                [
                    'IMG'         => 'blog-1.jpg',
                    'TituloFicha' => 'Componente 4',
                    'Titulo'      => 'Componente 4: Implementación y Capacitación',
                    'Contenido'   => 'Todo incluido para que tu PMO esté operativa rápido:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Implementación personalizada avanzada (60 días)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Configuración según tus procesos y metodología',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Migración de datos de proyectos actuales',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Capacitación completa equipo (todos los niveles)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Manuales y documentación personalizada',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Sesiones de adopción y change management',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Acompañamiento go-live',],
                    ],
                ],
                [
                    'IMG'         => 'blog-1.jpg',
                    'TituloFicha' => 'Componente 5',
                    'Titulo'      => 'Componente 5: Soporte y Evolución',
                    'Contenido'   => 'Tu PMO nunca queda obsoleta:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Soporte técnico prioritario 24/7 (SLA <2 horas)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Actualizaciones del sistema incluidas',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Nuevas funcionalidades sin costo adicional',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Revisiones trimestrales de optimización',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Acceso a comunidad de usuarios PMO',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Mejora continua basada en tu feedback',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Escalabilidad ilimitada (proyectos y usuarios)',],
                    ],
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $Eleccion = [
            'Titulo'    => 'Por Qué PMO Orionix vs Otras Alternativas',
            'Subtitulo' => 'Comparación con Alternativas:',
            'Items'  => [
                [
                    'Titulo'        => 'Alternativa 1:',
                    'Subtitulo'     => 'Contratar Equipo PMO Interno',
                    'Desafíos'      => 'Desafíos:',
                    'DesafíosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Requiere contratar múltiples especialistas (Director PMO, PMPs, analistas)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Inversión recurrente año tras año sin retorno garantizado',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Alto riesgo de rotación de personal clave',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Pérdida de conocimiento crítico cuando alguien renuncia',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Tiempo de implementación: 6-12 meses hasta estar operativa',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Necesitas además invertir en herramientas y capacitación continua',],
                    ],
                    'Ventajas'      => 'Con Orionix:',
                    'VentajasItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Equipo completo de expertos desde día 1',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Inversión única sin recurrencia',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Cero riesgo de rotación (equipo permanente garantizado)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Conocimiento acumulado y transferido a tu organización',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Operativa en días, no en meses',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Todo incluido: tecnología + humanos + capacitación',],
                    ],
                ],
                [
                    'Titulo'        => 'Alternativa 2:',
                    'Subtitulo'     => 'Software PMO Tradicional (SaaS)',
                    'Desafíos'      => 'Desafíos:',
                    'DesafíosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Solo obtienes una herramienta, sin el expertise humano',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Costos mensuales perpetuos que crecen año tras año',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Nunca eres dueño del sistema',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Soporte técnico básico y limitado',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Sin consultoría estratégica incluida',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Quedas atado al proveedor con riesgo de aumentos de precio',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Requieres contratar consultores externos para implementar correctamente',],
                    ],
                    'Ventajas'      => 'Con Orionix:',
                    'VentajasItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Tecnología + Equipo de consultores expertos incluidos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Sin costos mensuales sorpresa',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Soporte humano prioritario 24/7',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Consultoría estratégica permanente desde el inicio',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Libertad total, sin dependencia del proveedor',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Implementación guiada por expertos',],
                    ],
                ],
                [
                    'Titulo'        => 'Alternativa 3:',
                    'Subtitulo'     => 'Consultoría PMO Externa',
                    'Desafíos'      => 'Desafíos:',
                    'DesafíosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Consultoría temporal: diseñan, implementan y se van',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'No incluye la tecnología para operar día a día',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Sin operación continua post-implementación',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Requieres luego contratar equipo interno de todos modos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Conocimiento se va con los consultores',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Solo diagnóstico y diseño, sin ejecución permanente',],
                    ],
                    'Ventajas'      => 'Con Orionix:',
                    'VentajasItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Consultoría permanente, no temporal',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Tecnología completa incluida para operación diaria',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Operación continua garantizada',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Equipo humano siempre disponible',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Conocimiento se queda en tu organización',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Diagnóstico + Diseño + Implementación + Operación continua',],
                    ],
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $Diferenciador = [
            'Titulo'    => 'Por Qué Orionix es Única: Los 6 Diferenciadores',
            'Items'  => [
                [
                    'FichaTitulo'    => 'Diferenciador 1',
                    'FichaSubtitulo' => 'Trinity PMO',
                    'Titulo'         => 'Trinity PMO: Humanos + IA + Tecnología',
                    'Contenido1'     => 'Somos la única solución que combina los tres componentes esenciales:',
                    'Contenido2'     => 'La mayoría ofrece solo uno o dos. Nosotros los tres, trabajando en perfecta sincronía.',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Consultores expertos certificados que entienden tu negocio',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Inteligencia Artificial que predice riesgos y optimiza decisiones',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Plataforma tecnológica robusta y escalable',],
                    ],
                ],
                [
                    'FichaTitulo'    => 'Diferenciador 2',
                    'FichaSubtitulo' => 'Metodología Probada PMI/PMP',
                    'Titulo'         => 'Metodología Probada PMI/PMP (No Improvisación)',
                    'Contenido1'     => 'No inventamos procesos. Implementamos estándares internacionales:',
                    'Contenido2'     => 'Tu PMO será profesional desde el primer día.',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Basados en PMBoK® (Project Management Body of Knowledge)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Certificaciones PMP® de nuestros consultores',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Compliance con ISO 21500',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Mejores prácticas reconocidas globalmente',],
                    ],
                ],
                [
                    'FichaTitulo'    => 'Diferenciador 3',
                    'FichaSubtitulo' => 'Consultor Dedicado Real',
                    'Titulo'         => 'Consultor Dedicado Real (No Solo Chatbot)',
                    'Contenido1'     => 'Recibes 20 horas mensuales con un experto PMI certificado:',
                    'Contenido2'     => 'No es soporte técnico básico. Es asesoría estratégica de alto nivel.',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Sesiones de planificación estratégica',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Revisión de proyectos críticos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Mentoría para tu equipo',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Análisis de lecciones aprendidas',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Optimización continua de procesos',],
                    ],
                ],
                [
                    'FichaTitulo'    => 'Diferenciador 4',
                    'FichaSubtitulo' => 'Aplicable a CUALQUIER Proceso',
                    'Titulo'         => 'Aplicable a CUALQUIER Proceso (No Casados con una Industria)',
                    'Contenido1'     => 'No importa tu sector o tipo de proyectos:',
                    'Contenido2'     => 'Orionix se adapta a TU realidad, no al revés.',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Construcción, Retail, Servicios, Educación, Manufactura, Tecnología',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Proyectos grandes o pequeños',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Metodologías tradicionales, ágiles o híbridas',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Operaciones locales o internacionales',],
                    ],
                ],
                [
                    'FichaTitulo'    => 'Diferenciador 5',
                    'FichaSubtitulo' => 'IA que Aprende y Evoluciona',
                    'Titulo'         => 'IA que Aprende y Evoluciona con Tu Operación',
                    'Contenido1'     => 'Nuestra Inteligencia Artificial no es genérica:',
                    'Contenido2'     => 'Es como tener un analista senior trabajando 24/7 solo para ti.',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Analiza el histórico de TUS proyectos específicos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Detecta patrones de éxito y fracaso en TU contexto',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Predice riesgos basándose en TU experiencia',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Se vuelve más inteligente mientras más la usas',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Recomendaciones personalizadas para TU industria',],
                    ],
                ],
                [
                    'FichaTitulo'    => 'Diferenciador 6',
                    'FichaSubtitulo' => 'Inversión Única vs Suscripción Perpetua',
                    'Titulo'         => 'Inversión Única vs Suscripción Perpetua',
                    'Contenido1'     => 'Transparencia total desde el inicio:',
                    'Contenido2'     => 'Tu CFO lo agradecerá: una línea en el presupuesto, no un gasto recurrente eterno.',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Sin costos mensuales ocultos que crecen año tras año',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Sin sorpresas en renovaciones o actualizaciones',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Libertad total: no quedas rehén del proveedor',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Soporte y actualizaciones incluidas sin cargo adicional',],
                    ],
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $ModalHow = [
            'Titulo'    => 'CÓMO FUNCIONA (Proceso de Implementación)',
            'Subtitulo' => 'De la Contratación a Tu PMO Operativa',
            'Items'  => [
                [
                    'TituloFicha' => 'Paso 1',
                    'Titulo'      => 'Diagnóstico y Diseño',
                    'Contenido1'  => 'Qué hacemos:',
                    'Contenido2'  => 'Entregable:',
                    'Contenido3'  => 'Documento de diseño PMO personalizado y sistema configurado base',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Sesión de descubrimiento profundo con tu equipo',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Análisis de procesos y proyectos actuales',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Identificación de pain points y oportunidades',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Definición de estructura PMO personalizada',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Diseño de governance y roles',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Configuración inicial del sistema',],
                    ],
                ],
                [
                    'TituloFicha' => 'Paso 2',
                    'Titulo'      => 'Implementación Tecnológica',
                    'Contenido1'  => 'Qué hacemos:',
                    'Contenido2'  => 'Entregable:',
                    'Contenido3'  => 'Sistema 100% operativo y personalizado, listo para usar',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Configuración avanzada de la plataforma',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Personalización de workflows según tu operación',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Integración con sistemas existentes (ERP, CRM, etc.)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Configuración de dashboards por rol',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Carga de proyectos y datos históricos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Setup de IA con parámetros de tu industria',],
                    ],
                ],
                [
                    'TituloFicha' => 'Paso 3',
                    'Titulo'      => 'Capacitación y Adopción',
                    'Contenido1'  => 'Qué hacemos:',
                    'Contenido2'  => 'Entregable:',
                    'Contenido3'  => 'Equipo completamente capacitado y confiado en el uso del sistema',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Capacitación ejecutiva (directores, gerentes)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Capacitación PMOs (jefes de proyecto, coordinadores)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Capacitación operativa (equipo de proyectos)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Workshops de metodología PMI',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Sesiones de adopción por área',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Creación de manuales personalizados',],
                    ],
                ],
                [
                    'TituloFicha' => 'Paso 4',
                    'Titulo'      => 'Go-Live y Acompañamiento',
                    'Contenido1'  => 'Qué hacemos:',
                    'Contenido2'  => 'Entregable:',
                    'Contenido3'  => 'PMO operativa al 100%, equipo autónomo, primeros proyectos gestionados',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Lanzamiento oficial de la PMO',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Acompañamiento intensivo primera semana',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Resolución de dudas en tiempo real',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Ajustes finos según feedback',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Primera sesión consultiva estratégica',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Establecimiento de rutinas PMO',],
                    ],
                ],
            ],
            'Items2titulo' => 'Optimización Continua',
            'Items2'  => [
                [
                    'Titulo'      => 'Año 1:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Sesiones de consultoría estratégica (20 hrs/mes)',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Revisiones trimestrales de desempeño',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Soporte prioritario 24/7',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Optimización continua de procesos',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Análisis de madurez PMO',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Roadmap de evolución',],
                    ],
                ],
                [
                    'Titulo'      => 'Año 2+:',
                    'Elementos'   => [
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Soporte técnico permanente incluido',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Actualizaciones del sistema sin costo',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Opción de contratar consultoría adicional',],
                        ['IconClass' => 'fa fa-check text-primary me-3', 'Texto' => 'Comunidad de usuarios activa',],
                    ],
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $Industrias = [
            'Titulo'    => 'PMO Orionix se Adapta a Tu Industria',
            'Subtitulo' => 'No importa tu sector, si gestionas proyectos o procesos complejos, Orionix es tu solución.',
            'Items'  => [
                [
                    'Titulo'        => 'CONSTRUCCIÓN E INMOBILIARIA',
                    'Contenido1'    => 'ROI Estimado: Ahorro significativo en el primer año',
                    'Contenido2'    => 'Payback: Recuperación acelerada de la inversión',
                    'Proyectos'      => 'Proyectos que Gestionas:',
                    'ProyectosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de obra (edificación, infraestructura)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de subcontratos y proveedores',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Control de presupuestos y avances',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Coordinación multidisciplinaria',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de permisos y normativas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de remodelación y mantención',],
                    ],
                    'Beneficios'      => 'Beneficios Específicos:',
                    'BeneficiosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Control multiobra en tiempo real desde un dashboard',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de cambios y órdenes de trabajo',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Trazabilidad de materiales y avances',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'App móvil para supervisores en terreno',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'IA detecta retrasos antes que ocurran',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Integración con planificación BIM',],
                    ],
                    'Otros'      => '',
                    'OtrosItems' => [],
                ],
                [
                    'Titulo'        => 'RETAIL Y COMERCIO',
                    'Contenido1'    => 'ROI Estimado: Ahorro significativo en el primer año',
                    'Contenido2'    => 'Payback: Recuperación acelerada de la inversión',
                    'Proyectos'      => 'Proyectos que Gestionas:',
                    'ProyectosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Expansión y apertura de tiendas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de remodelación',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Campañas comerciales y lanzamientos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de transformación digital',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de proveedores y categorías',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de logística y distribución',],
                    ],
                    'Beneficios'      => 'Beneficios Específicos:',
                    'BeneficiosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de pipeline de aperturas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Control de timings de campañas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Coordinación multisucursal',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de proyectos omnicanal',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Dashboard comercial unificado',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'IA optimiza recursos entre proyectos',],
                    ],
                    'Otros'      => '',
                    'OtrosItems' => [],
                ],
                [
                    'Titulo'        => 'SERVICIOS PROFESIONALES Y TECNOLOGÍA',
                    'Contenido1'    => 'ROI Estimado: Ahorro significativo en el primer año',
                    'Contenido2'    => 'Payback: Recuperación acelerada de la inversión',
                    'Proyectos'      => 'Proyectos que Gestionas:',
                    'ProyectosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de clientes (delivery)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Desarrollo de software (sprints, releases)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Implementaciones y migraciones',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de consultoría',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos internos (productos, mejoras)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de múltiples clientes simultáneos',],
                    ],
                    'Beneficios'      => 'Beneficios Específicos:',
                    'BeneficiosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión ágil y tradicional híbrida',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Tracking de sprints y roadmaps',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de capacidad y recursos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Facturación por proyecto',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Portal de clientes integrado',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'IA predice delays de entregas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Equipo',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Equipo',],
                    ],
                    'Otros'      => '',
                    'OtrosItems' => [],
                ],
                [
                    'Titulo'        => 'EDUCACIÓN E INSTITUCIONES',
                    'Contenido1'    => 'ROI Estimado: Ahorro significativo en el primer año',
                    'Contenido2'    => 'Payback: Recuperación acelerada de la inversión',
                    'Proyectos'      => 'Proyectos que Gestionas:',
                    'ProyectosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de infraestructura educativa',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos pedagógicos e innovación',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de eventos institucionales',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de transformación digital',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Acreditaciones y certificaciones',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de mejora continua',],
                    ],
                    'Beneficios'      => 'Beneficios Específicos:',
                    'BeneficiosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de proyectos multi-sede',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Seguimiento de hitos académicos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión presupuestaria transparente',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Colaboración claustro académico',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Reporting para dirección/sostenedor',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'PMO adaptada a ciclo escolar',],
                    ],
                    'Otros'      => '',
                    'OtrosItems' => [],
                ],
                [
                    'Titulo'        => 'MANUFACTURA E INDUSTRIA',
                    'Contenido1'    => 'ROI Estimado: Ahorro significativo en el primer año',
                    'Contenido2'    => 'Payback: Recuperación acelerada de la inversión',
                    'Proyectos'      => 'Proyectos que Gestionas:',
                    'ProyectosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de producción y lanzamientos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Mejora continua y lean manufacturing',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de mantenimiento (paradas de planta)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Automatización e industria 4.0',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Proyectos de calidad y certificaciones',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Expansión de capacidad productiva',],
                    ],
                    'Beneficios'      => 'Beneficios Específicos:',
                    'BeneficiosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de proyectos de producción',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Control de paradas programadas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'PMO integrada con operaciones',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gestión de proyectos Kaizen',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Dashboard de madurez operacional',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'IA optimiza secuencia de proyectos',],
                    ],
                    'Otros'      => '',
                    'OtrosItems' => [],
                ],
                [
                    'Titulo'          => 'OTRAS INDUSTRIAS',
                    'Contenido1'      => '',
                    'Contenido2'      => '',
                    'Proyectos'       => '',
                    'ProyectosItems'  => [],
                    'Beneficios'      => '',
                    'BeneficiosItems' => [],
                    'Otros'      => 'PMO Orionix también se aplica a:',
                    'OtrosItems' => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Energía y Utilities (proyectos de infraestructura)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Salud (proyectos hospitalarios, mejora procesos)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Gobierno y Sector Público (proyectos ciudadanos)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Banca y Finanzas (proyectos de transformación)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Logística y Transporte (proyectos operacionales)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Cualquier empresa que gestione proyectos complejos',],
                    ],
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $RoiyBeneficios = [
            'Titulo'    => 'ROI Y BENEFICIOS: Una Inversión que se Recupera en el Corto Plazo',
            'Subtitulo' => 'No es un gasto, es una inversión estratégica con retorno comprobado.',
            'Item1'     => 'Cálculo de ROI Real',
            'Item1IMG'  => 'blog-1.jpg',
            'Item1Items'  => [
                [
                    'Icon'      => 'fa fa-shield-alt text-white',
                    'Titulo'    => 'Tu Inversión en PMO Orionix',
                    'Subtitulo' => 'Una inversión única que incluye:',
                    'Items'     => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Plataforma tecnológica completa',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Implementación personalizada',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Equipo de consultores certificados',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'IA y soporte permanente',],
                    ],
                ],
            ],
            'Item2'       => 'Fuentes de Retorno de Inversión:',
            'Item2Items'  => [
                [
                    'Destacado' => 'false',
                    'Icon'      => 'fa fa-shield-alt text-white',
                    'Titulo'    => '1. Ahorro vs Alternativas Tradicionales',
                    'Subtitulo' => '',
                    'Items'     => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Costo típico de equipo PMO interno: $60M-$80M/año',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Costo soluciones SaaS acumulado: $8M-$15M/año (perpetuo)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Ahorro significativo con modelo de inversión única',],
                    ],
                ],
                [
                    'Destacado' => 'false',
                    'Icon'      => 'fa fa-shield-alt text-white',
                    'Titulo'    => '2. Mejora en Ejecución de Proyectos',
                    'Subtitulo' => '',
                    'Items'     => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Reducción de sobrecostos en proyectos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Mejora en cumplimiento de plazos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Optimización de presupuestos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Impacto: miles de dólares ahorrados por proyecto optimizado',],
                    ],
                ],
                [
                    'Destacado' => 'false',
                    'Icon'      => 'fa fa-shield-alt text-white',
                    'Titulo'    => '3. Optimización de Recursos',
                    'Subtitulo' => '',
                    'Items'     => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Mejor asignación de equipos y personas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Reducción de horas desperdiciadas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Menor necesidad de horas extras',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Impacto: incremento significativo en productividad operacional',],
                    ],
                ],
                [
                    'Destacado' => 'false',
                    'Icon'      => 'fa fa-shield-alt text-white',
                    'Titulo'    => '4. Reducción de Riesgos y Problemas',
                    'Subtitulo' => '',
                    'Items'     => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Detección temprana de problemas (IA)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Prevención de incidencias críticas',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Mitigación proactiva de riesgos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Impacto: evita costos importantes por contingencias',],
                    ],
                ],
                [
                    'Destacado' => 'false',
                    'Icon'      => 'fa fa-shield-alt text-white',
                    'Titulo'    => '5. Mejora en Tasa de Éxito de Proyectos',
                    'Subtitulo' => '',
                    'Items'     => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Mayor porcentaje de proyectos terminados exitosamente',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Mejor cumplimiento de objetivos estratégicos',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Incremento en satisfacción de stakeholders',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Impacto: proyectos que antes fracasaban, ahora se completan',],
                    ],
                ],
                [
                    'Destacado' => 'true',
                    'Icon'      => '',
                    'Titulo'    => 'Retorno de Inversión Comprobado',
                    'Subtitulo' => 'El ROI varía según tu empresa, pero nuestros clientes reportan:',
                    'Items'     => [
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Recuperación de la inversión en el corto plazo (primeros 6-12 meses)',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'ROI positivo sostenido año tras año',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Relación beneficio/costo altamente favorable',],
                        ['IconClass' => 'fa fa-check text-primary pt-1', 'Texto' => 'Valor acumulado creciente con el tiempo de uso',],
                    ],
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $Faq = [
            'Titulo'    => 'Preguntas Frecuentes sobre PMO Orionix',
            'Subtitulo' => '',
            'Items'  => [
                [
                    'Titulo'    => '1. ¿Qué es exactamente PMO Orionix?',
                    'Contenido' => '
                    <h5>Es una Oficina de Gestión de Proyectos (PMO) completa en formato digital, basada en estándares PMI/PMP, que combina:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Plataforma tecnológica de gestión de proyectos</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Equipo de consultores humanos certificados PMP</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Inteligencia Artificial para análisis predictivo</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Consultoría estratégica permanente</p>
                    <h5>No es solo software, es una PMO completa operativa desde día 1.</h5>',
                ],
                [
                    'Titulo'    => '2. ¿Por qué NO es una licencia de software?',
                    'Contenido' => '
                    <h5>Porque el valor no está solo en la tecnología. Incluyes:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Consultores humanos expertos (20 hrs/mes)</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Implementación personalizada avanzada</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Capacitación completa de tu equipo</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Asesoría estratégica continua</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Soporte humano prioritario 24/7</p>
                    <h5>Es un servicio integral de PMO, no un producto de software autoservicio.</h5>
                    ',
                ],
                [
                    'Titulo'    => '3. ¿Por qué NO es suscripción mensual?',
                    'Contenido' => '
                    <h5>Porque creemos en la transparencia total. Con el modelo tradicional SaaS:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Pagas perpetuamente sin ser dueño</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Costos acumulados crecen sin control</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Quedas "rehén" del proveedor</p>
                    <h5>Con Orionix:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Pagas una vez, eres dueño para siempre</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Sin costos mensuales ocultos</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Libertad y control total</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Soporte y actualizaciones incluidas</p>',
                ],
                [
                    'Titulo'    => '4. ¿Qué incluye exactamente la inversión?',
                    'Contenido' => '
                    <h5>TODO incluido en una inversión única:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Plataforma PMO completa (perpetua)</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Implementación personalizada avanzada</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Consultor dedicado 20 hrs/mes (año 1)</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Capacitación completa equipo</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Integración con sistemas existentes</p>
                        <p><span class="fa fa-check text-primary me-3"></span> IA configurada para tu industria</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Soporte prioritario 24/7</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Actualizaciones sin costo adicional</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Revisiones trimestrales</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Usuarios y proyectos ilimitados</p>
                    <h5>Sin costos ocultos. Sin sorpresas. Todo transparente.</h5>
                    <h5>La inversión exacta se calcula según tu empresa en la propuesta personalizada.</h5>',
                ],
                [
                    'Titulo'    => '5. ¿Funciona para mi industria específica?',
                    'Contenido' => '
                    <h5>SÍ. PMO Orionix no está casada con una industria. Si tu empresa gestiona proyectos o procesos complejos, Orionix se adapta.</h5>
                    <h5>Industrias confirmadas:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Construcción e Inmobiliaria</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Retail y Comercio</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Servicios Profesionales</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Tecnología y Software</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Educación</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Manufactura</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Energía</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Salud</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Cualquier otra</p>
                    <h5>El consultor dedicado personaliza la PMO según TUS procesos específicos.</h5>',
                ],
                [
                    'Titulo'    => '6. ¿Cuánto tarda la implementación?',
                    'Contenido' => '
                    <h5>Implementación rápida y estructurada en 4 fases:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Fase 1: Diagnóstico y diseño personalizado</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Fase 2: Implementación tecnológica avanzada</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Fase 3: Capacitación y adopción organizacional</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Fase 4: Go-live y acompañamiento intensivo</p>
                    <h5>El tiempo exacto de implementación se define según la complejidad de tu operación.</h5>',
                ],
                [
                    'Titulo'    => '7. ¿Requiere internet o funciona offline?',
                    'Contenido' => '
                    <h5>La plataforma requiere conexión para sincronización en tiempo real. Sin embargo:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> App móvil tiene modo offline para trabajo en terreno</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Los datos se sincronizan al recuperar conexión</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Accesible desde cualquier dispositivo (web, móvil, tablet)</p>',
                ],
                [
                    'Titulo'    => '8. ¿Se integra con nuestros sistemas actuales?',
                    'Contenido' => '
                    <h5>Orionix está diseñado para integrarse con los principales sistemas empresariales según las necesidades y contexto de cada cliente:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> ERP y sistemas de gestión empresarial</p>
                        <p><span class="fa fa-check text-primary me-3"></span> CRM y plataformas de clientes</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Sistemas financieros y contables</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Herramientas de colaboración empresarial</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Plataformas de almacenamiento en la nube</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Sistemas de email y calendarios</p>
                    <h5>La viabilidad y alcance de integraciones se analiza caso a caso durante el diagnóstico inicial, evaluando las capacidades técnicas de tus sistemas actuales y definiendo la mejor estrategia de integración para tu operación específica.</h5>',
                ],
                [
                    'Titulo'    => '9. ¿Qué pasa con el consultor después del año 1?',
                    'Contenido' => '
                    <h5>El consultor dedicado (20 hrs/mes) está incluido el primer año para garantizar adopción y optimización.</h5>
                    <h5>Año 2 en adelante:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Opción A: Contratar paquetes consultoría adicional (opcional)</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Opción B: Solo soporte técnico estándar (incluido siempre)</p>
                    <h5>La mayoría de clientes ya son autónomos después del año 1, pero pueden solicitar consultoría puntual cuando necesiten.</h5>',
                ],
                [
                    'Titulo'    => '10. ¿Cuántos usuarios y proyectos puedo tener?',
                    'Contenido' => '
                    <h5>Tu inversión única incluye capacidad generosa diseñada para empresas que gestionan portafolios de proyectos de tamaño medio a grande.</h5>
                    <h5>Lo que incluye:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Usuarios según el tamaño de tu organización</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Capacidad de proyectos simultáneos adecuada para tu operación</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Almacenamiento apropiado para tu volumen de información</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Escalabilidad conforme crece tu empresa</p>
                    <h5>La capacidad específica se dimensiona durante el diagnóstico inicial, considerando:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Tamaño de tu equipo actual y proyectado</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Cantidad de proyectos simultáneos típicos</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Complejidad de tus procesos</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Volumen de documentación</p>
                    <h5>No cobramos por usuario adicional dentro del rango dimensionado. Si tu empresa crece significativamente más allá de lo proyectado, evaluamos opciones de escalamiento.</h5>',
                ],
                [
                    'Titulo'    => '11. ¿Cómo funciona la IA? ¿Es como ChatGPT?',
                    'Contenido' => '
                    <h5>No es un chatbot genérico. Es IA especializada en gestión de proyectos que:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Aprende de TU operación específica</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Analiza histórico de tus proyectos</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Detecta patrones de éxito y fracaso</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Predice riesgos antes que ocurran</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Recomienda optimizaciones específicas</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Forecasting de plazos y costos con alta precisión</p>
                    <h5>Mientras más usas Orionix, más inteligente se vuelve para TU contexto.</h5>',
                ],
                [
                    'Titulo'    => '12. ¿Qué garantías ofrecen?',
                    'Contenido' => '
                    <h5>Compromiso con Resultados:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Trabajamos contigo hasta que alcances los objetivos proyectados</p>
                        <p><span class="fa fa-check text-primary me-3"></span> El consultor dedicado está comprometido con tu éxito</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Acompañamiento continuo durante todo el primer año</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Revisiones trimestrales de desempeño y optimización</p>
                    <h5>Garantía de Excelencia:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Implementación profesional según estándares PMI</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Equipo de consultores certificados PMP a tu disposición</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Soporte prioritario para resolver cualquier inconveniente</p>
                        <p><span class="fa fa-check text-primary me-3"></span> 100% de nuestros clientes han logrado ROI positivo</p>',
                ],
                [
                    'Titulo'    => '13. ¿Por qué manejan cupos limitados?',
                    'Contenido' => '
                    <h5>Calidad sobre cantidad.</h5>
                    <h5>Nuestra capacidad de implementación está estratégicamente limitada para garantizar:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Implementación profunda y personalizada para cada cliente</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Atención dedicada del consultor asignado</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Soporte prioritario real, no automatizado</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Optimización continua con seguimiento cercano</p>
                    <h5>Preferimos clientes muy satisfechos que muchos clientes desatendidos.</h5>
                    <h5>Este modelo exclusivo protege tu inversión: eres parte de un grupo selecto de empresas que reciben atención premium.</h5>',
                ],
                [
                    'Titulo'    => '14. ¿Qué sucede si mi empresa crece o cambia?',
                    'Contenido' => '
                    <h5>El sistema está diseñado para acompañar tu crecimiento natural dentro del dimensionamiento inicial acordado.</h5>
                    <h5>Escalabilidad incluida:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Crecimiento orgánico de usuarios y proyectos</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Nuevas áreas o departamentos incorporados gradualmente</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Actualizaciones tecnológicas del sistema</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Evolución natural de tus procesos</p>
                    <h5>Si tu empresa experimenta un crecimiento significativo más allá de lo proyectado inicialmente, evaluamos juntos:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> El nuevo dimensionamiento requerido</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Capacidad adicional de infraestructura</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Opciones de escalamiento apropiadas</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Inversión proporcional si corresponde</p>
                    <h5>Nuestro compromiso es que crezcas con Orionix de forma sostenible y predecible, sin sorpresas.</h5>',
                ],
                [
                    'Titulo'    => '15. ¿Puedo ver una demo antes de decidir?',
                    'Contenido' => '
                    <h5>Por supuesto! Agendamos una demo personalizada donde:</h5>
                        <p><span class="fa fa-check text-primary me-3"></span> Analizamos tus procesos actuales</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Mostramos Orionix configurado para tu industria</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Calculamos tu ROI específico</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Respondemos todas tus preguntas</p>
                        <p><span class="fa fa-check text-primary me-3"></span> Sin presión, solo información</p>',
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $Cupos = [
            'Titulo'     => 'Cupos Limitados para Implementaciones de Excelencia',
            'Subtitulo'  => 'Nuestra capacidad de implementación es limitada para garantizar resultados excepcionales. Cada cliente recibe atención dedicada y personalizada.',
            'Subtitulo2' => '¿Por Qué Actuar Ahora?',
            'IMG'        => 'feature.jpg',
            'Items'  => [
                [
                    'Icon'      => 'fa fa-cubes text-white',
                    'Titulo'    => 'Capacidad Limitada Estratégicamente',
                    'Contenido' => 'Mantenemos cupos limitados para garantizar implementaciones de excelencia. La disponibilidad para nuevos proyectos es selectiva.',
                ],
                [
                    'Icon'      => 'fa fa-award text-white',
                    'Titulo'    => 'Cada Mes que Esperas Tiene un Costo',
                    'Contenido' => 'Proyectos mal gestionados generan sobrecostos, retrasos y pérdida de oportunidades. El costo de no actuar puede ser significativo.',
                ],
                [
                    'Icon'      => 'fa fa-users-cog text-white',
                    'Titulo'    => 'Implementación Ágil',
                    'Contenido' => 'Una vez iniciado el proyecto, tu PMO estará operativa rápidamente, generando valor desde las primeras semanas.',
                ],
                [
                    'Icon'      => 'fa fa-phone-alt text-white',
                    'Titulo'    => 'Acceso a Equipo Especializado',
                    'Contenido' => 'Te aseguras la disponibilidad de consultores certificados PMP y equipo de implementación dedicado.',
                ],
            ],
        ];

        /******************************/
        //Se agregan datos
        $Footer = [
            'Titulo'     => 'Contáctanos',
            'Subtitulo'  => 'Mantente en contacto con nosotros',
            'FonoPrint1' => ConfigAPP::SOFTWARE['FonoPrint1'],
            'FonoPrint2' => ConfigAPP::SOFTWARE['FonoPrint2'],
            'FonoCall1'  => ConfigAPP::SOFTWARE['FonoCall1'],
            'FonoCall2'  => ConfigAPP::SOFTWARE['FonoCall2'],
            'Email'      => ConfigAPP::SOFTWARE['Email'],
            'Direccion'  => ConfigAPP::SOFTWARE['Direccion'],
            'Industria'  => [
                ['Valor'  => 'Construcción',],
                ['Valor'  => 'Retail',],
                ['Valor'  => 'Servicios',],
                ['Valor'  => 'Educación',],
                ['Valor'  => 'Manufactura',],
                ['Valor'  => 'Tecnología',],
                ['Valor'  => 'Otra',],
            ],
            'Proyectos'  => [
                ['Valor'  => '1-5',],
                ['Valor'  => '6-10',],
                ['Valor'  => '11-20',],
                ['Valor'  => '21-50',],
                ['Valor'  => '50+',],
            ],
            'Duracion'  => [
                ['Valor'  => 'Inmediato',],
                ['Valor'  => '1-2 meses',],
                ['Valor'  => '3-6 meses',],
                ['Valor'  => 'Solo exploración',],
            ],
        ];

        //Datos enviados a la pagina
        $f3->data = [
            /*=========== Datos de la Pagina ===========*/
            'SiteData'        => $SiteData,
            'Hero'            => $Hero,
            'QueEs'           => $QueEs,
            'Aplicacion'      => $Aplicacion,
            'Solucion'        => $Solucion,
            'Eleccion'        => $Eleccion,
            'Diferenciador'   => $Diferenciador,
            'ModalHow'        => $ModalHow,
            'Industrias'      => $Industrias,
            'RoiyBeneficios'  => $RoiyBeneficios,
            'Faq'             => $Faq,
            'Cupos'           => $Cupos,
            'Footer'          => $Footer,
        ];


        //Se instancia la vista
        $view = new View;
        echo $view->render('../app/templates/header.php');                                 // Header
        echo $view->render('../'.$this->returnRutaVista(__DIR__, 'app').'/main-Home.php'); // Vista
        echo $view->render('../app/templates/footer.php');                                 // Footer
    }

    /******************************************************************************/
    //Envio de correo por SMTP (solo un correo, con uno o varios receptores)
    public function sendMail($f3){
        /************************************************/
        //Se crea cadena de mensaje
        $Cadena  = '';
        if (!empty($_POST['Nombre'])) {      $Cadena .= 'Nombre completo: '.htmlspecialchars($_POST['Nombre'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Cargo'])) {       $Cadena .= '<br/>Cargo:'.htmlspecialchars($_POST['Cargo'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Empresa'])) {     $Cadena .= '<br/>Empresa:'.htmlspecialchars($_POST['Empresa'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Industria'])) {   $Cadena .= '<br/>Industria:'.htmlspecialchars($_POST['Industria'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Telefono'])) {    $Cadena .= '<br/>Teléfono:'.htmlspecialchars($_POST['Telefono'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Email'])) {       $Cadena .= '<br/>Email corporativo:'.htmlspecialchars($_POST['Email'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Proyectos'])) {   $Cadena .= '<br/>Proyectos:'.htmlspecialchars($_POST['Proyectos'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Duracion'])) {    $Cadena .= '<br/>Duración:'.htmlspecialchars($_POST['Duracion'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Desafios'])) {    $Cadena .= '<br/>Desafíos:'.htmlspecialchars($_POST['Desafios'], ENT_QUOTES, 'UTF-8');}

        /************************************************/
        //se genera el POST
        $arrData = [
            'Hacia'   => 'contacto@deimoscorp.cl',
            'Asunto'  => 'Contacto Web',
            'Mensaje' => $Cadena,
        ];
        /******************************/
        //Se genera la query
        $query = [
            'data'      => 'Asunto,Hacia,Mensaje',
            'template'  => 1,
            'Post'      => $arrData,
        ];
        /******************************/
        //Datos del correo
        $UserData = [
            'Sistema_IMGLogo'   => '',
            'Sistema_Direccion' => ConfigAPP::SOFTWARE['Direccion1'],
            'Sistema_Email'     => ConfigAPP::SOFTWARE['Email'],
            'Social_X'          => ConfigAPP::SOFTWARE['LinkTwitter'],
            'Social_Facebook'   => ConfigAPP::SOFTWARE['LinkFacebook'],
            'Social_Instagram'  => ConfigAPP::SOFTWARE['LinkInstagram'],
            'Social_Linkedin'   => ConfigAPP::SOFTWARE['LinkLinkedin'],
            'baseUrl'           => $f3->get('BASE')
        ];

        //Ejecuto la query
        echo $this->Base_SMTPMail($f3, $query, $UserData);
    }

    /******************************************************************************/
    //Pagina de error
    public function error404($f3){

        //Datos enviados a la pagina
        $f3->data = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Página de error',
            'PageDescription' => 'Página de error',
            'PageAuthor'      => ConfigAPP::SOFTWARE['SoftwareName'],
            'PageKeywords'    => ConfigAPP::SOFTWARE['SoftwareName'],
        ];

        //Se instancia la vista
        $view = new View;
        echo $view->render('../app/templates/error404.php'); // pagina
    }

}