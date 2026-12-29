<?php

return [
    'personal' => [
        'name' => 'Ibrahim Khalif',
        'short_name' => 'Ibrahim',
        'email' => 'ibrahimkhalif5@gmail.com',
        'tagline' => 'I build software systems that solve real world problems.',
        'role_line' => 'Full-Stack Software Developer and AI Application Developer',
        'facts' => [
            ['label' => 'Experience', 'value' => 'Mandera County Government', 'detail' => 'Revenue, land registry and hospital systems'],
            ['label' => 'Completed', 'value' => 'Master of Information Technology', 'detail' => 'INTI International University, Malaysia'],
            ['label' => 'Studying', 'value' => 'Software Engineering with AI', 'detail' => 'Centennial College'],
            ['label' => 'Based in Toronto', 'value' => 'Open to international and remote roles', 'detail' => null],
        ],
        'summary' => "I've spent my career designing, building, and supporting software systems that run real organizations: county revenue platforms, hospital systems, land registries, and government web platforms. Now I'm building AI applications on that foundation, with a focus on retrieval-augmented generation (RAG).",
        'about_intro' => "I'm an ICT professional and software developer based in Toronto, currently studying Software Engineering with AI at Centennial College. I design, develop, deploy, and support software systems, mostly backend heavy web applications that need to work reliably in production.",
        'about_detail' => "Most of my work has been in the public and institutional space: government technology systems, revenue platforms, land registry tools, healthcare systems, and municipal websites. These are environments where the software has to handle real data, real users, and real consequences. That's where I learned to build things properly, not just get them running, but keep them running.",
        'about_paragraph3' => "Over the past few years, my focus has shifted from maintaining existing systems toward building new ones with modern tools and practices. I work extensively with Laravel, Vue.js, PHP, Python, and MySQL, and I've been deepening my understanding of software architecture, API design, and cloud deployment. More recently, I've been exploring how artificial intelligence can be integrated into practical applications, not as a buzzword, but as a genuine tool for solving problems.",
        'about_paragraph4' => "I'm drawn to software engineering because it rewards both discipline and curiosity. I want to build systems that are well designed, maintainable, and actually useful, the kind of software that makes an organization run better, not just look modern.",
        'resume_url' => 'Ibrahim-Khalif-Ali-Resume.pdf',
        'resume_label' => 'Résumé',
        'open_to' => [
            'Software Engineer',
            'Backend Developer',
            'Full Stack Developer',
            'AI / ML Roles',
            'Junior Software Engineering Roles',
        ],
        'interests' => [
            'Software Engineering',
            'Artificial Intelligence',
            'Full Stack Development',
            'Backend APIs',
            'Database Architecture',
            'Cloud Deployment',
        ],
    ],

    'seo' => [
        'title' => 'Ibrahim Khalif | Full-Stack and AI Application Developer',
        'description' => 'Portfolio of Ibrahim Khalif, a full-stack software developer and AI application developer. Government, healthcare and non-profit systems, plus retrieval-augmented generation (RAG) projects.',
        // TODO: Replace with the production domain, e.g. https://yourdomain.com
        'canonical' => 'https://yourdomain.com',
        'og_image' => '/images/og-cover.png',
        'twitter_handle' => '',
        'site_name' => 'Ibrahim Khalif',
    ],

    'nav' => [
        ['label' => 'Projects', 'id' => 'projects'],
        ['label' => 'Experience', 'id' => 'experience'],
        ['label' => 'Skills', 'id' => 'skills'],
        ['label' => 'Education', 'id' => 'education'],
        ['label' => 'About', 'id' => 'about'],
        ['label' => 'Contact', 'id' => 'contact'],
    ],

    'social' => [
        'github' => 'https://github.com/ibrahimkhalif5',
        'linkedin' => 'https://www.linkedin.com/in/ibrahim-khalif-367140161',
        'email' => 'mailto:ibrahimkhalif5@gmail.com',
    ],

    'contact' => [
        'headline' => "Let's build something useful.",
        'description' => "I'm a software engineer with real production experience in revenue, healthcare, and government systems, and I'm currently studying Software Engineering with AI. I'm open to software engineering, backend, full stack, and AI focused roles, as well as collaborative projects building practical systems that solve real world problems.",
        'cta_text' => 'Get In Touch',
    ],

    'experience' => [
        'lead' => "Production software that runs real organizations. My experience spans the design, development, and operation of systems relied on daily by public institutions, where correctness, reliability, and security are non negotiable.",
        'items' => [

            [
                'role' => 'Assistant Director – ICT Systems and Applications',
                'company' => 'Mandera County Government',
                'department' => 'Department of Revenue Services',
                'period' => null,
                'bullets' => [
                    'Managed and supported county wide ICT systems, ensuring reliability across revenue collection, land registry, and municipal operations',
                    'Contributed to the development of the county revenue management system, using Laravel and Vue.js to streamline tax collection and reporting',
                    'Deployed and configured POS terminals for revenue collection points, integrating M-Pesa and USSD payment channels',
                    'Administered databases and applications, managing MySQL instances serving government operations',
                    'Built and maintained government web platforms for internal operations and public facing services',
                    'Provided technical support, user training, and troubleshooting for county staff across departments',
                    'Integrated third party payment systems and REST APIs to connect revenue operations with financial infrastructure',
                ],
                'technologies' => ['Laravel', 'Vue.js', 'PHP', 'MySQL', 'JavaScript', 'REST APIs', 'POS Systems', 'Cloud Deployment'],
            ],
        ],
    ],

    'education' => [
        [
            'institution' => 'Centennial College',
            'program' => 'Software Engineering with AI',
            'location' => 'Toronto, Canada',
            'period' => null,
            'status' => 'Current student',
            'description' => 'Studying software engineering principles, artificial intelligence, and modern development practices.',
        ],
        [
            'institution' => 'INTI International University',
            'program' => 'Master of Information Technology',
            'location' => 'Malaysia',
            'period' => '2026',
            'status' => 'Completed',
            'description' => null,
        ],
        [
            'institution' => "Murang'a University of Technology",
            'program' => 'Bachelor of Science in Information Technology',
            'location' => 'Kenya',
            'period' => '2018',
            'status' => null,
            'description' => null,
        ],
    ],

    'skills' => [
        'categories' => [
            [
                'name' => 'AI Applications',
                'skills' => [
                    ['name' => 'Retrieval-Augmented Generation (RAG)', 'url' => null],
                    ['name' => 'Large Language Models', 'url' => null],
                    ['name' => 'OpenAI API', 'url' => null],
                    ['name' => 'Semantic Search', 'url' => null],
                    ['name' => 'Vector Databases', 'url' => null],
                ],
            ],
            [
                'name' => 'Languages',
                'skills' => [
                    ['name' => 'PHP', 'url' => null],
                    ['name' => 'JavaScript', 'url' => null],
                    ['name' => 'Python', 'url' => 'https://python.org'],
                    ['name' => 'SQL', 'url' => null],
                    ['name' => 'HTML', 'url' => null],
                    ['name' => 'CSS', 'url' => null],
                ],
            ],
            [
                'name' => 'Frameworks',
                'skills' => [
                    ['name' => 'Laravel', 'url' => 'https://laravel.com'],
                    ['name' => 'React', 'url' => 'https://react.dev'],
                    ['name' => 'FastAPI', 'url' => 'https://fastapi.tiangolo.com'],
                    ['name' => 'Express', 'url' => 'https://expressjs.com'],
                    ['name' => 'Vue.js', 'url' => 'https://vuejs.org'],
                    ['name' => 'Django', 'url' => 'https://djangoproject.com'],
                    ['name' => 'Flutter', 'url' => 'https://flutter.dev'],
                    ['name' => 'Bootstrap', 'url' => 'https://getbootstrap.com'],
                ],
            ],
            [
                'name' => 'Databases',
                'skills' => [
                    ['name' => 'MySQL', 'url' => null],
                    ['name' => 'SQLite', 'url' => null],
                    ['name' => 'MongoDB', 'url' => 'https://www.mongodb.com'],
                    ['name' => 'ChromaDB', 'url' => 'https://www.trychroma.com'],
                ],
            ],
            [
                'name' => 'APIs & Backend',
                'skills' => [
                    ['name' => 'REST APIs', 'url' => null],
                    ['name' => 'Node.js', 'url' => 'https://nodejs.org'],
                    ['name' => 'Axios', 'url' => null],
                    ['name' => 'Laravel API', 'url' => null],
                    ['name' => 'Django REST Framework', 'url' => null],
                ],
            ],
            [
                'name' => 'Tools & Platforms',
                'skills' => [
                    ['name' => 'Git', 'url' => 'https://git-scm.com'],
                    ['name' => 'GitHub', 'url' => 'https://github.com'],
                    ['name' => 'Linux', 'url' => null],
                    ['name' => 'Cloud Hosting', 'url' => null],
                    ['name' => 'POS Systems', 'url' => null],
                ],
            ],
            [
                'name' => 'Data Analysis',
                'skills' => [
                    ['name' => 'Python', 'url' => 'https://python.org'],
                    ['name' => 'R', 'url' => 'https://www.r-project.org'],
                    ['name' => 'Power BI', 'url' => null],
                ],
            ],
            [
                'name' => 'Other',
                'skills' => [
                    ['name' => 'AI / ML Fundamentals', 'url' => null],
                    ['name' => 'Software Engineering', 'url' => null],
                    ['name' => 'System Administration', 'url' => null],
                ],
            ],
        ],
    ],

    'exploring' => [
        'intro' => "I already have real world software development experience, and I am now deliberately expanding into modern software engineering and AI. This is where my focus is right now.",
        'areas' => [
            [
                'title' => 'Artificial Intelligence',
                'icon' => 'brain',
                'description' => 'Currently studying Software Engineering with AI and developing a stronger understanding of intelligent systems.',
                'items' => [
                    'Artificial intelligence',
                    'Machine learning concepts',
                    'AI enabled applications',
                    'Intelligent software systems',
                    'Data driven applications',
                ],
            ],
            [
                'title' => 'Modern Software Engineering',
                'icon' => 'code',
                'description' => 'Strengthening skills in modern frameworks, languages, and development practices.',
                'items' => [
                    'Python',
                    'Django',
                    'REST APIs',
                    'Cloud based development',
                    'Software architecture',
                ],
            ],
            [
                'title' => 'Backend Engineering',
                'icon' => 'server',
                'description' => 'Continuing to build deep expertise in the stack that powers production systems.',
                'items' => [
                    'Laravel',
                    'PHP',
                    'MySQL',
                    'REST APIs',
                    'Authentication',
                    'Database design',
                    'Enterprise systems',
                ],
            ],
        ],
    ],

    'projects' => [
        'lead' => 'Recent AI application work, followed by systems built for government, healthcare and non-profit organizations.',
        'items' => [
            [
                'title' => 'Land Registry AI Assistant',
                'description' => 'A chat assistant that lets county land staff look up owners, plots and balances in plain language instead of searching through records. The AI model can only request a fixed set of read-only lookups, and the existing Laravel land records system checks the staff member\'s permissions on every one.',
                'category' => 'AI application · Government land records',
                'technologies' => ['React', 'Python', 'FastAPI', 'OpenAI API', 'Laravel', 'SQLAlchemy', 'SQLite'],
                'flow' => [
                    ['title' => 'Plain-language question', 'detail' => 'Staff type an ID number, payment code or group registration number'],
                    ['title' => 'Controlled lookup', 'detail' => 'The model picks a tool, and FastAPI validates it and calls the Laravel API'],
                    ['title' => 'Answer from live records', 'detail' => 'Plots, balances and group members come back in the chat'],
                ],
                'url' => null,
                'github' => 'https://github.com/ibrahimkhalif5/Land_registry_AI_Assistant',
                'featured' => true,
                'screenshot' => null,
            ],
            [
                'title' => 'Guelph Solar AI Field-Support Assistant',
                'description' => 'A RAG application that helps solar technicians find answers in technical documents, with source and page citations. Administrators manage accounts, approved documents and question analytics.',
                'category' => 'AI application · Student team project',
                'technologies' => ['React', 'TypeScript', 'Python', 'FastAPI', 'ChromaDB', 'OpenAI API'],
                'flow' => [
                    ['title' => 'Approved documents', 'detail' => 'Installation and service manuals are read and indexed'],
                    ['title' => 'Semantic search', 'detail' => 'A technician\'s question is matched to the relevant passages'],
                    ['title' => 'Cited answer', 'detail' => 'The reply points to its source document and page'],
                ],
                'url' => null,
                'github' => null,
                'featured' => true,
                'screenshot' => null,
            ],
            [
                'title' => 'ParentSOS',
                'description' => 'A MERN application exploring email analysis, calendar integration and AI-assisted information processing, so family information is easier to keep track of.',
                'category' => 'Prototype · Team project',
                'technologies' => ['React', 'Node.js', 'Express', 'MongoDB', 'Gmail API', 'Google Calendar API'],
                'flow' => [
                    ['title' => 'Family email', 'detail' => 'A user connects Gmail and chooses which senders matter'],
                    ['title' => 'Key information', 'detail' => 'Exploring AI to pick out dates and details'],
                    ['title' => 'Shared calendar', 'detail' => 'Events are managed through Google Calendar'],
                ],
                'url' => null,
                'github' => null,
                'featured' => true,
                'screenshot' => null,
            ],
            [
                'title' => 'Elwak Municipality Website',
                'description' => 'A municipal government website designed to provide public information and digital access to municipal services and information for the Elwak community.',
                'category' => 'Government / Municipal',
                'technologies' => ['PHP', 'HTML/CSS', 'JavaScript', 'MySQL'],
                // https://elwakmunicipality.co.ke/ was not loading in December 2026; restore the link when it is back.
                'url' => null,
                'github' => null,
                'featured' => false,
                'screenshot' => null,
            ],
            [
                'title' => 'Mandera Assembly Website',
                'description' => 'Official web platform for Mandera County Assembly, providing public access to assembly information, proceedings, and governance resources.',
                'category' => 'Government / Public Sector',
                'technologies' => ['PHP', 'HTML/CSS', 'JavaScript', 'MySQL'],
                'url' => 'https://manderaassembly.go.ke/',
                'github' => null,
                'featured' => false,
                'screenshot' => null,
            ],
            [
                'title' => 'Najdah Organization Website',
                'description' => 'A multilingual organizational website supporting Arabic, English, and Turkish, built to serve a diverse international audience with content in multiple languages.',
                'category' => 'Web Development / Multilingual Platform',
                'technologies' => ['PHP', 'JavaScript', 'HTML/CSS', 'MySQL'],
                'url' => 'https://najdah.org/',
                'github' => null,
                'featured' => false,
                'screenshot' => null,
            ],
            [
                'title' => 'Mandera Revenue Collection Management System',
                'description' => 'A revenue management platform used for county revenue operations. Developed and supported as part of county ICT infrastructure, handling payment processing, POS integration, USSD channels, and comprehensive financial reporting.',
                'category' => 'Government / Revenue Technology',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'POS', 'REST APIs', 'Reporting'],
                'url' => 'https://manderarcms.co.ke/login',
                'github' => null,
                'featured' => false,
                'screenshot' => null,
            ],
            [
                'title' => 'Mandera Land Registry System',
                'description' => 'A land registry management system designed to support land records and related administrative processes. Built to digitize and streamline property registration and ownership tracking.',
                'category' => 'Government / Land Management',
                'technologies' => ['Laravel', 'MySQL', 'PHP', 'JavaScript'],
                'url' => 'https://manderalrds.co.ke/',
                'github' => null,
                'featured' => false,
                'screenshot' => null,
            ],
            [
                'title' => 'Teno Care Hospital System',
                'description' => 'A hospital management system designed for a Level 3 hospital. Covers core operational modules including payments, triage, pharmacy, laboratory, radiology, and reporting, built to support clinical workflows and patient care operations.',
                'category' => 'Healthcare / Enterprise Software',
                'technologies' => ['PHP', 'MySQL', 'JavaScript', 'HTML/CSS'],
                'url' => null,
                'github' => null,
                'featured' => false,
                'screenshot' => null,
            ],
        ],
    ],
];
