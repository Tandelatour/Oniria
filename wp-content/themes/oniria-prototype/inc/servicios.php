<?php
/**
 * Services pour les personnes et les communautés, repris du document de contenu d'Oniria.
 * Chaque service : id, tono (couleur de la charte), titre, photo, introduction, blocs (titre, paragraphes, liste) et bouton.
 * Les formations (capacitaciones, diplomados) sont sur la page Formación.
 */
return [
    [
        'id'      => 'arteterapia',
        'tono'    => 'primary',
        'corto'   => 'Arteterapia individual',
        'titulo'  => 'Arteterapia individual',
        'foto'    => 'pexels-rethaferguson-3817580.webp',
        'intro'   => [
            'La Arteterapia es una disciplina de acompañamiento terapéutico que encuentra en el hacer creador una vía para favorecer procesos de transformación personal. A través de las producciones, las personas pueden explorar aspectos de su experiencia y su mundo interior, dando lugar a formas de expresión y elaboración simbólica. Cada obra forma parte de un recorrido singular, en el que pueden surgir nuevos significados y perspectivas.',
        ],
        'nota'    => 'No se requieren conocimientos ni formación artística previa.',
        'bloques' => [
            [
                'titulo' => 'Sesiones individuales',
                'abierto' => true,
                'textos' => [
                    'Ofrecemos sesiones individuales dirigidas a personas que atraviesan experiencias difíciles, momentos de cambio, conflictos personales o inquietudes emocionales, así como a quienes desean iniciar un proceso de autoconocimiento.',
                    'El hacer creador se desarrolla a partir del encuentro y la exploración de materiales. La persona profesional formada en Arteterapia acompaña este recorrido desde la escucha y el respeto a la singularidad de cada persona, en un espacio de confianza, seguridad y confidencialidad.',
                ],
            ],
            [
                'titulo' => 'Modalidad y duración',
                'datos'  => [
                    'Modalidad' => 'virtual o presencial en Xalapa, Veracruz',
                    'Duración'  => '50 minutos',
                    'Frecuencia' => 'idealmente, una vez por semana',
                ],
            ],
            [
                'titulo' => '¿Qué puede aportar la Arteterapia?',
                'lista'  => [
                    'Expresión y elaboración simbólica de experiencias y emociones.',
                    'Autoconocimiento y exploración del mundo interior.',
                    'Elaboración de vivencias difíciles.',
                    'Apertura de nuevas perspectivas.',
                    'Reconocimiento de recursos y posibilidades personales.',
                ],
            ],
        ],
        'boton'   => 'Agenda tu primera sesión',
    ],
    [
        'id'      => 'arte-comunitario',
        'tono'    => 'sage',
        'corto'   => 'Arte Comunitario',
        'titulo'  => 'Proyectos sociales de Arte Comunitario',
        'foto'    => 'pexels-hannah-barata-776560167-27865633.webp',
        'intro'   => [
            'Con Arte Comunitario nos referimos a aquellas prácticas artísticas que buscan promover la cultura, reforzar la identidad y fortalecer el tejido social a partir del abordaje de las problemáticas sociales y la atención a las necesidades de una comunidad.',
            'Se caracteriza por la colaboración de los miembros de la comunidad en todas las fases del proyecto, desde la planificación hasta la ejecución. Aunque en ocasiones se puede contar con el apoyo de artistas y organizaciones locales.',
        ],
        'bloques' => [
            [
                'titulo' => '¿Qué lo caracteriza?',
                'textos' => [
                    'Las creaciones artísticas no se conciben como un producto acabado, ya que con ellas se pretende promover la reflexión, el diálogo y el encuentro con el otro. Así, cada obra se mantiene viva, pues continúa generando experiencias, significados e intercambios más allá de su realización.',
                    'No se busca la participación exclusiva de personas con formación estricta en arte. De hecho, uno de los objetivos del Arte Comunitario es descentralizar la escuela como el único espacio de formación y reconocer el componente pedagógico de los procesos comunitarios, donde también se construyen conocimientos y aprendizajes.',
                    'El trabajo comunitario se caracteriza por la horizontalidad. El gestor cultural propone crear con la comunidad y no sobre la comunidad. Su objetivo es promover la cooperación y la evaluación constante de los procesos, no sólo movilizar productos culturales.',
                ],
            ],
            [
                'titulo' => '¿Qué hacemos desde nuestra asociación?',
                'textos' => [
                    'Desde nuestra asociación desarrollamos y acompañamos proyectos de Arte Comunitario, trabajando de manera colaborativa con las comunidades en el diseño, la planificación y la realización de propuestas artísticas.',
                    'Facilitamos herramientas, recursos y espacios para la creación colectiva, así como el acompañamiento necesario para desarrollar proyectos que respondan a las características, intereses y necesidades de cada contexto. Para ello, promovemos la participación activa de las personas, recuperando sus saberes, experiencias e identidades como elementos fundamentales de cada iniciativa.',
                    'Trabajamos con diferentes lenguajes y disciplinas artísticas, y propiciamos la colaboración con artistas, gestores culturales, colectivos y organizaciones locales cuando los proyectos lo requieren.',
                ],
            ],
            [
                'titulo' => 'Beneficios del Arte Comunitario',
                'lista'  => [
                    'Transformación de los espacios públicos: contribuye a convertirlos en lugares seguros, de convivencia y encuentro.',
                    'Celebración de la identidad comunitaria: reconoce y fortalece las expresiones culturales, historias y tradiciones locales.',
                    'Promoción de la inclusión: facilita la participación de personas con diferentes edades, experiencias y contextos.',
                    'Fortalecimiento del tejido social: promueve la cooperación, la convivencia y la construcción de vínculos comunitarios.',
                    'Visibilización y abordaje de problemáticas sociales: genera espacios de expresión, reflexión y diálogo sobre las situaciones que afectan a la comunidad.',
                ],
            ],
        ],
        'boton'   => 'Hagamos arte en comunidad',
    ],
    [
        'id'      => 'mediacion-artistica',
        'tono'    => 'terracotta',
        'corto'   => 'Mediación Artística',
        'titulo'  => 'Proyectos de Mediación Artística',
        'foto'    => 'pexels-vlada-karpovich-7356468.webp',
        'intro'   => [
            'La Mediación Artística es una metodología de intervención socioeducativa que utiliza el arte y los procesos de creación artística como herramientas para favorecer el desarrollo personal, la inclusión social y la transformación de las personas y sus entornos.',
            'Desde esta perspectiva, el arte se convierte en un medio para explorar capacidades, expresar emociones, compartir experiencias y generar aprendizajes. A través de la creación artística, las personas pueden encontrar nuevas formas de comunicarse, reconocerse y relacionarse con los demás.',
            'Puede desarrollarse mediante diferentes lenguajes y disciplinas artísticas, como las artes plásticas, la pintura, la fotografía, el teatro, la danza, la música, la escritura creativa y los medios audiovisuales.',
        ],
        'bloques' => [
            [
                'titulo' => '¿Qué la caracteriza?',
                'textos' => [
                    'La Mediación Artística coloca el proceso creativo en el centro de la experiencia. Su valor reside en las experiencias, aprendizajes y posibilidades de expresión que surgen durante la creación, así como en las relaciones que se construyen a lo largo del proceso.',
                    'La participación está abierta a todas las personas, independientemente de su edad, formación o habilidades artísticas. Se reconoce que cada persona cuenta con capacidades creativas que pueden explorarse y desarrollarse mediante distintas experiencias artísticas.',
                    'El acompañamiento del mediador artístico es fundamental. Su papel consiste en facilitar los procesos de creación, proporcionar herramientas y materiales y generar un espacio de confianza, respeto y libertad donde las personas puedan experimentar, tomar decisiones y desarrollar sus propias propuestas.',
                ],
            ],
            [
                'titulo' => '¿Qué hacemos desde nuestra asociación?',
                'textos' => [
                    'Desde nuestra asociación diseñamos y facilitamos experiencias de Mediación Artística dirigidas a personas y grupos en distintos contextos. Desarrollamos talleres y procesos de creación mediante diferentes disciplinas artísticas, considerando las características, intereses y necesidades de quienes participan.',
                    'Nuestro trabajo consiste en generar espacios accesibles de experimentación y expresión, proporcionar los recursos necesarios y acompañar los procesos creativos desde una perspectiva socioeducativa. Buscamos que cada participante pueda explorar sus capacidades, desarrollar su autonomía y construir experiencias significativas a través del arte.',
                ],
            ],
            [
                'titulo' => 'Beneficios de la Mediación Artística',
                'lista'  => [
                    'Desarrollo personal y autoestima: favorece el reconocimiento de las propias capacidades, la confianza y la valoración personal.',
                    'Expresión emocional: ofrece alternativas para comunicar sentimientos, pensamientos y experiencias mediante distintos lenguajes artísticos.',
                    'Autoconocimiento: permite explorar la identidad, reconocer emociones y descubrir nuevas habilidades.',
                    'Desarrollo de la autonomía: promueve la toma de decisiones, la iniciativa y la confianza en las propias posibilidades.',
                    'Inclusión social: genera oportunidades de participación y acceso a experiencias artísticas y culturales.',
                    'Fortalecimiento de las relaciones sociales: favorece la comunicación, la empatía, la cooperación y la convivencia.',
                    'Estimulación de la creatividad: impulsa la imaginación, la experimentación y la búsqueda de nuevas formas de expresión.',
                    'Transformación social: contribuye a generar espacios de participación, reconocimiento y construcción de vínculos.',
                ],
            ],
        ],
        'boton'   => 'Creemos espacios de encuentro',
    ],
];
