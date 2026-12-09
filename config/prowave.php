<?php

return [
    'company_name' => 'ProWave Technologies',
    'tagline' => 'Your Vision. Our Technology.',
    'secondary_tagline' => 'Building Smarter Businesses Through Technology.',
    'contact' => [
        'email' => env('PROWAVE_CONTACT_EMAIL', 'info@prowavetechnologies.com'),
        'phone' => env('PROWAVE_CONTACT_PHONE', '03259385085'),
        'address' => env('PROWAVE_CONTACT_ADDRESS', 'Latifabad Unit No. 7, Near Black Brown Bakers, Star Heights Plaza, Office No. 3'),
        'hours' => env('PROWAVE_OFFICE_HOURS', 'Monday – Saturday · 9:00 AM – 6:00 PM'),
    ],
    'social' => [
        'linkedin' => env('PROWAVE_LINKEDIN_URL', 'https://www.linkedin.com/'),
        'facebook' => env('PROWAVE_FACEBOOK_URL', 'https://www.facebook.com/'),
        'instagram' => env('PROWAVE_INSTAGRAM_URL', 'https://www.instagram.com/'),
    ],
    'inquiry_recipient' => env('PROWAVE_INQUIRY_RECIPIENT', null),

    /*
    |--------------------------------------------------------------------------
    | Editable Homepage Testimonials (Placeholder Content)
    |--------------------------------------------------------------------------
    | Replace these placeholder entries with verified client feedback when ready.
    */
    'testimonials' => [
        [
            'quote' => '[Editable Client Feedback Placeholder] — Replace this summary with verified feedback describing how ProWave Technologies streamlined operations and reporting.',
            'author' => 'Client Representative (Placeholder)',
            'organization' => 'Partner Organization · Distribution & FMCG',
            'tag' => 'Placeholder Entry 01',
        ],
        [
            'quote' => '[Editable Client Feedback Placeholder] — Replace this summary with verified feedback covering inventory visibility, billing accuracy, and daily workflow speed.',
            'author' => 'Client Representative (Placeholder)',
            'organization' => 'Partner Organization · Retail & Inventory',
            'tag' => 'Placeholder Entry 02',
        ],
        [
            'quote' => '[Editable Client Feedback Placeholder] — Replace this summary with verified feedback highlighting custom ERP implementation and technical support.',
            'author' => 'Client Representative (Placeholder)',
            'organization' => 'Partner Organization · Food & Bakery',
            'tag' => 'Placeholder Entry 03',
        ],
        [
            'quote' => '[Editable Client Feedback Placeholder] — Replace this summary with verified feedback on clinic workflow management and system reliability.',
            'author' => 'Client Representative (Placeholder)',
            'organization' => 'Partner Organization · Healthcare',
            'tag' => 'Placeholder Entry 04',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Homepage Frequently Asked Questions
    |--------------------------------------------------------------------------
    */
    'faqs' => [
        [
            'question' => 'What types of software does ProWave Technologies develop?',
            'answer' => 'ProWave Technologies develops custom business software, Enterprise Resource Planning (ERP) systems, POS and inventory management platforms, CRM and HRMS software, web applications, and mobile applications tailored to operational workflows.',
        ],
        [
            'question' => 'Can you develop custom business management and ERP systems?',
            'answer' => 'Yes. Custom business management and ERP development are core areas of our work. We build systems covering purchasing, production, multi-warehouse inventory, sales invoicing, customer and supplier ledgers, HR attendance, payroll, and management reporting.',
        ],
        [
            'question' => 'Do you provide website and web application development?',
            'answer' => 'Yes. We design and engineer both corporate websites and full-featured browser-based web applications, including client portals, e-commerce platforms, and multi-branch management dashboards.',
        ],
        [
            'question' => 'Can your software solutions be customized according to our business requirements?',
            'answer' => 'Yes. Rather than forcing your team into rigid templates, we study your existing workflows, user roles, approval rules, and reporting needs to tailor modules directly around how your business operates.',
        ],
        [
            'question' => 'Do you provide software maintenance and technical support?',
            'answer' => 'Yes. After deployment, we provide ongoing software maintenance, database performance care, hosting guidance, staff onboarding assistance, and responsive technical support as your organization grows.',
        ],
        [
            'question' => 'How can I start a project with ProWave Technologies?',
            'answer' => 'You can submit your project requirements through our Contact page. Our team will review your goals, schedule an initial discussion to clarify scope, and outline a structured plan for design, development, and deployment.',
        ],
    ],
];
