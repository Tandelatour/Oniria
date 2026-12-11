<?php
/**
 * Textes légaux en espagnol : Aviso de privacidad (LFPDPPP, loi mexicaine de 2025) et Aviso legal.
 * À FAIRE VALIDER PAR ALEIDA (et idéalement par un·e juriste) avant mise en ligne.
 *
 * Chaque texte : titre, intro, date de mise à jour, sections [titre, contenus].
 * Un contenu est un paragraphe (chaîne) ou une liste (tableau de chaînes).
 * Les jetons {razon}, {rfc}, {domicilio}, {representante}, {correo}, {telefono}, {sitio}, {hosting}, {privacidad} (lien)
 * sont remplacés par les données de oniria_legal() ; une donnée manquante s'affiche surlignée.
 */
return [
    'aviso-de-privacidad' => [
        'frase'       => 'Tus datos, con cuidado',
        'titulo'      => 'Aviso de privacidad',
        'intro'       => 'En Oniria cuidamos los datos personales que nos confías con la misma atención con la que acompañamos cada proceso.',
        'actualizado' => 'Última actualización: 11 de diciembre de 2026.',
        'secciones'   => [
            ['Responsable del tratamiento', [
                '{razon} (en adelante, «Oniria»), con RFC {rfc} y domicilio en {domicilio}, es responsable del tratamiento de tus datos personales, conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares.',
                'Para cualquier asunto relacionado con tus datos, puedes escribirnos a {correo} o llamarnos al {telefono}.',
            ]],
            ['Datos que tratamos', [
                'Este sitio no tiene formulario ni cuentas de usuario: solo tratamos los datos que tú nos envías al escribirnos por correo, por teléfono, por mensajería o por redes sociales, y los que nos das al inscribirte a una sesión, un taller, una capacitación o un diplomado:',
                ['nombre y apellidos;', 'datos de contacto: correo electrónico, teléfono y, en su caso, ciudad;', 'el contenido de tu mensaje;', 'para las formaciones: profesión, institución y datos de facturación, si los solicitas.'],
                'No pedimos datos sensibles a través de este sitio. Lo que se comparte en una sesión de arteterapia es confidencial y se trata con un aviso de privacidad específico que se entrega al inicio del proceso.',
            ]],
            ['Para qué usamos tus datos', [
                'Finalidades necesarias, que no requieren tu consentimiento porque derivan de la relación que tú inicias con nosotras:',
                ['responder a tus preguntas y solicitudes de información;', 'agendar y dar seguimiento a sesiones, talleres, capacitaciones y diplomados;', 'emitir constancias y comprobantes fiscales cuando corresponda;', 'cumplir con las obligaciones legales de la asociación.'],
                'Finalidad adicional, que sí requiere tu consentimiento: enviarte información sobre nuestras actividades y nuevas convocatorias. Solo lo haremos si nos lo pides o lo aceptas expresamente, y puedes negarte o retirarlo en cualquier momento escribiendo a {correo}, sin que esto afecte los servicios que solicitaste.',
            ]],
            ['Con quién compartimos tus datos', [
                'No vendemos ni cedemos tus datos. No los transferimos a terceros sin tu consentimiento, salvo en los casos que la ley permite (por ejemplo, un requerimiento de una autoridad competente).',
                'Para funcionar utilizamos proveedores que tratan datos por cuenta nuestra y bajo nuestras instrucciones: el servicio de correo electrónico (Google) y el alojamiento de este sitio ({hosting}).',
            ]],
            ['Cookies y estadísticas', [
                'Este sitio no utiliza herramientas de analítica, publicidad ni seguimiento, y no instala cookies de terceros. Las tipografías y las imágenes se sirven desde nuestro propio servidor. Solo pueden usarse cookies técnicas, indispensables para el funcionamiento del sitio, que no requieren consentimiento.',
                'Si en el futuro incorporamos una herramienta de medición, te pediremos tu consentimiento antes de activarla y actualizaremos este aviso.',
            ]],
            ['Tus derechos (ARCO) y cómo ejercerlos', [
                'Puedes acceder a tus datos, rectificarlos, cancelarlos u oponerte a su tratamiento (derechos ARCO), así como revocar el consentimiento que nos hayas dado o limitar el uso de tus datos. Para ello, envía un correo a {correo} con:',
                ['tu nombre y un medio para responderte;', 'una copia de una identificación oficial (o, en su caso, de tu representante y del documento que lo acredite);', 'la descripción clara de los datos y del derecho que deseas ejercer.'],
                'Te responderemos en un plazo máximo de 20 días y, si la solicitud procede, la haremos efectiva dentro de los 15 días siguientes. El trámite es gratuito.',
                'Si consideras que tu solicitud no fue atendida, puedes acudir a la Secretaría Anticorrupción y Buen Gobierno, autoridad en materia de protección de datos personales en México.',
            ]],
            ['Si visitas el sitio desde la Unión Europea', [
                'Si resides en la Unión Europea, el Reglamento General de Protección de Datos (RGPD) también te reconoce los derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad, que puedes ejercer en las mismas condiciones. Tratamos tus datos sobre la base de tu solicitud (medidas precontractuales o contrato), de nuestras obligaciones legales o de tu consentimiento. Conservamos los mensajes el tiempo necesario para atenderte y, después, solo lo que exige la ley. Puedes presentar una reclamación ante la autoridad de protección de datos de tu país (en Francia, la CNIL).',
            ]],
            ['Cambios a este aviso', [
                'Cualquier cambio a este aviso de privacidad se publicará en esta página, con su fecha de actualización.',
            ]],
        ],
    ],

    'aviso-legal' => [
        'frase'       => 'Transparencia',
        'titulo'      => 'Aviso legal',
        'intro'       => 'Información sobre quién publica este sitio y las condiciones para usarlo.',
        'actualizado' => 'Última actualización: 11 de diciembre de 2026.',
        'secciones'   => [
            ['Quién publica este sitio', [
                ['Razón social: {razon}, asociación civil constituida conforme a las leyes mexicanas;', 'RFC: {rfc};', 'domicilio: {domicilio};', 'representante legal: {representante};', 'correo: {correo} · teléfono: {telefono};', 'sitio: {sitio}.'],
            ]],
            ['Alojamiento', [
                'Este sitio está alojado por {hosting}.',
            ]],
            ['Sobre nuestros servicios', [
                'La información de este sitio es de carácter general y no sustituye una consulta médica, psiquiátrica o psicológica. Las sesiones de arteterapia no son un servicio de urgencias.',
                'Si tú o alguien cercano está en riesgo, llama al 911 o a la Línea de la Vida, gratuita y disponible las 24 horas: 800 911 2000.',
            ]],
            ['Propiedad intelectual', [
                'Los textos, el logotipo, las ilustraciones en acuarela y los retratos del equipo son propiedad de Oniria o de sus autoras y autores, y no pueden reproducirse sin autorización. Algunas fotografías provienen de Pexels y se utilizan conforme a su licencia.',
            ]],
            ['Enlaces y responsabilidad', [
                'Procuramos que la información sea exacta y esté actualizada, pero puede contener errores u omisiones. Los enlaces a otros sitios se ofrecen como referencia: no somos responsables de su contenido.',
            ]],
            ['Datos personales', [
                'El tratamiento de tus datos se describe en nuestro {privacidad}.',
            ]],
            ['Legislación aplicable', [
                'Este sitio se rige por las leyes de los Estados Unidos Mexicanos. Cualquier controversia se someterá a los tribunales competentes de Xalapa, Veracruz.',
            ]],
        ],
    ],
];
