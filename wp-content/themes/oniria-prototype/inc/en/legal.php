<?php
/** Legal texts in English (translation of inc/legal.php; same structure, same tokens). */
return [
    'aviso-de-privacidad' => [
        'frase'       => 'Your data, with care',
        'titulo'      => 'Privacy notice',
        'intro'       => 'At Oniria we look after the personal data you share with us with the same care we bring to every process we accompany.',
        'actualizado' => 'Last updated: December 11, 2026.',
        'secciones'   => [
            ['Data controller', [
                '{razon} (“Oniria”), a Mexican non-profit civil association, RFC {rfc}, located at {domicilio}, is responsible for processing your personal data under Mexico’s Federal Law on the Protection of Personal Data Held by Private Parties (LFPDPPP).',
                'For any question about your data, write to {correo} or call {telefono}.',
            ]],
            ['Data we process', [
                'This website has no forms or user accounts: we only process the data you send us when you contact us by email, phone, messaging apps or social media, and the data you give us when you sign up for a session, workshop, training or diploma course:',
                ['first and last name;', 'contact details: email address, phone number and, where relevant, city;', 'the content of your message;', 'for training: profession, institution and billing details, if you ask for an invoice.'],
                'We do not ask for sensitive data through this website. What is shared in an art therapy session is confidential and covered by a specific notice given at the start of the process.',
            ]],
            ['Why we use your data', [
                'Necessary purposes, which do not require your consent because they arise from the relationship you start with us:',
                ['answering your questions and requests for information;', 'scheduling and following up sessions, workshops, training and diploma courses;', 'issuing certificates and tax receipts where applicable;', 'meeting the association’s legal obligations.'],
                'Additional purpose, which requires your consent: sending you news about our activities and new calls for participants. We will only do so if you ask for it or expressly agree, and you can refuse or withdraw at any time by writing to {correo}, with no effect on the services you requested.',
            ]],
            ['Who we share your data with', [
                'We do not sell or hand over your data. We do not transfer it to third parties without your consent, except where the law allows it (for example, a request from a competent authority).',
                'To operate, we use providers that process data on our behalf and under our instructions: our email service (Google) and this website’s hosting ({hosting}).',
            ]],
            ['Cookies and analytics', [
                'This website uses no analytics, advertising or tracking tools, and sets no third-party cookies. Fonts and images are served from our own server. Only technical cookies strictly needed for the site to work may be used; they do not require consent.',
                'If we ever add a measurement tool, we will ask for your consent before turning it on and update this notice.',
            ]],
            ['Your rights and how to exercise them', [
                'You can access, rectify or delete your data, object to its processing, withdraw your consent or limit how your data is used. To do so, email {correo} with:',
                ['your name and a way to reply to you;', 'a copy of an official ID (or, where applicable, that of your representative and the document authorising them);', 'a clear description of the data and the right you wish to exercise.'],
                'We will reply within 20 days at most and, if the request is granted, apply it within the following 15 days. It is free of charge.',
                'If you feel your request was not handled properly, you can contact the Secretaría Anticorrupción y Buen Gobierno, Mexico’s data protection authority.',
            ]],
            ['If you visit from the European Union', [
                'If you live in the European Union, the General Data Protection Regulation (GDPR) also gives you the rights of access, rectification, erasure, objection, restriction and portability, which you can exercise in the same way. We process your data on the basis of your request (pre-contractual steps or contract), our legal obligations or your consent. We keep messages for as long as needed to answer you, and afterwards only what the law requires. You can lodge a complaint with the data protection authority of your country.',
            ]],
            ['Changes to this notice', [
                'Any change to this privacy notice will be published on this page, with its update date.',
            ]],
        ],
    ],

    'aviso-legal' => [
        'frase'       => 'Transparency',
        'titulo'      => 'Legal notice',
        'intro'       => 'Who publishes this website, and the terms for using it.',
        'actualizado' => 'Last updated: December 11, 2026.',
        'secciones'   => [
            ['Publisher', [
                ['Name: {razon}, a civil association (A.C.) under Mexican law;', 'RFC (Mexican tax ID): {rfc};', 'address: {domicilio};', 'legal representative: {representante};', 'email: {correo} · phone: {telefono};', 'website: {sitio}.'],
            ]],
            ['Hosting', [
                'This website is hosted by {hosting}.',
            ]],
            ['About our services', [
                'The information on this website is general and does not replace medical, psychiatric or psychological advice. Art therapy sessions are not an emergency service.',
                'If you or someone close to you is at risk, call your local emergency number (911 in Mexico, where Línea de la Vida is free and open 24/7: 800 911 2000).',
            ]],
            ['Intellectual property', [
                'The texts, logo, watercolour illustrations and team portraits belong to Oniria or to their authors and may not be reproduced without permission. Some photographs come from Pexels and are used under its licence.',
            ]],
            ['Links and liability', [
                'We do our best to keep the information accurate and up to date, but it may contain errors or omissions. Links to other websites are provided for reference: we are not responsible for their content.',
            ]],
            ['Personal data', [
                'How we handle your data is described in our {privacidad}.',
            ]],
            ['Governing law', [
                'This website is governed by the laws of the United Mexican States. Any dispute will be submitted to the competent courts of Xalapa, Veracruz.',
            ]],
        ],
    ],
];
