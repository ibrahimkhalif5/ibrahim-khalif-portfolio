<?php

/*
| Content behind "Read more" on the featured projects, keyed by project title slug.
|
| architecture: layers drawn top to bottom. "chain" joins a layer's parts with
|               arrows, "beside" lists services that layer calls, and "to" labels
|               the arrow to the next layer.
| workflow:     one or more lanes of numbered steps.
*/

return [

    'land-registry-ai-assistant' => [
        'overview' => [
            'The Land Registry AI Assistant lets county land staff work with the registry through conversation instead of moving between search screens. They type a question, and the assistant finds the right record and answers from live data.',
            'It is a separate application built around an existing Laravel land records system. The new parts handle conversation and AI, while the registry keeps control of its own data and rules.',
        ],
        'problem' => 'Answering a simple land question can mean several searches: find the owner, open their plots, then check the balance on each one. Staff also have to know which screen accepts which type of identifier.',
        'solution' => 'Staff ask in plain language and give whichever identifier they have. The assistant recognises its type, chains the lookups together and returns one readable answer.',
        'capabilities_title' => 'What staff can ask about',
        'capabilities' => [
            'Registered plots held by a person, group or community',
            'Plot details, including size, location, land use, tenure and legal status',
            'Ownership, including from a plot\'s payment code',
            'Land balances for one plot or across all of an owner\'s plots',
            'Members of a group or community',
            'Records found by national ID, passport, birth or death certificate, payment code or registration number',
        ],
        'architecture' => [
            'caption' => 'The AI application never connects to the registry database. Every lookup goes through the Laravel API.',
            'layers' => [
                [
                    'name' => 'Browser',
                    'parts' => [['React frontend', 'Staff sign-in, chat and conversation history']],
                    'to' => 'Question, with an HttpOnly session cookie',
                ],
                [
                    'name' => 'Python AI backend',
                    'chain' => true,
                    'parts' => [
                        ['FastAPI', 'Receives requests and checks the staff session'],
                        ['LandRegistryAssistant', 'Manages the conversation and the AI tool loop'],
                        ['ToolExecutor', 'Validates arguments and runs registered tools only'],
                        ['LandRegistryService', 'Turns each tool into registry operations'],
                    ],
                    'beside' => [
                        ['OpenAI Responses API', 'Interprets the question and chooses a tool'],
                        ['SQLite and SQLAlchemy', 'Store conversations and messages'],
                    ],
                    'to' => 'API request with a service key and staff token',
                ],
                [
                    'name' => 'Existing registry system',
                    'chain' => true,
                    'parts' => [
                        ['Laravel Land Registry API', 'Applies permissions and business rules'],
                        ['Land Registry database', 'MySQL, the source of truth'],
                    ],
                ],
            ],
        ],
        'architecture_notes' => [
            'Keeping the AI layer apart from the registry is the central design decision. Laravel already holds the permissions, balance calculations and business rules, so the Python service calls them instead of copying them.',
            'The model has no database access and cannot run code. It can request one of five read-only tools, and the backend decides whether that request is valid.',
        ],
        'workflow' => [
            'title' => 'From question to answer',
            'lanes' => [
                ['name' => null, 'steps' => [
                    ['Staff member asks', 'For example, which plots belong to a payment code.'],
                    ['Model chooses a tool', 'OpenAI returns a structured request with an identifier and its type.'],
                    ['Backend validates it', 'ToolExecutor rejects unknown tools and malformed arguments.'],
                    ['Laravel answers', 'The API checks the staff member\'s permissions and returns structured records.'],
                    ['Model may continue', 'The owner\'s ID from the first result is used to request plots or balances.'],
                    ['Answer is saved and shown', 'The reply appears in the chat and is stored in the conversation history.'],
                ]],
            ],
        ],
        'challenges' => [
            ['Coordinating several tools', 'One question often needs a landowner search, then plots, then balances. The assistant loops until the model stops requesting tools, passing each result back with its call ID.'],
            ['Payment codes belong to plots, not people', 'A payment code first has to resolve to a plot and then to its current owner. The service layer does this, so every search returns the same shape of result.'],
            ['Groups and communities share number formats', 'A registration number does not reveal which type of owner it belongs to, so the service searches both and combines the matches.'],
            ['Keeping authentication intact', 'Staff use their existing accounts. The Laravel token stays in a cookie that page scripts cannot read, and each request gets its own API client so access is never shared.'],
            ['Remembering the conversation', 'Messages and tool results are saved per staff member, and follow-up questions continue from the previous response.'],
        ],
        'stack' => [
            'Frontend' => ['React 19', 'Vite'],
            'Backend' => ['Python', 'FastAPI', 'httpx', 'Pydantic'],
            'AI' => ['OpenAI Responses API', 'Strict tool schemas'],
            'Data' => ['SQLite', 'SQLAlchemy', 'Alembic'],
            'Registry' => ['Laravel API', 'MySQL'],
        ],
        'contribution' => 'I designed the split between the AI service and the registry, and built the Python backend, tool layer, Laravel API integration and React interface.',
    ],

    'guelph-solar-ai-field-support-assistant' => [
        'overview' => [
            'The Guelph Solar assistant helps solar technicians get accurate answers from technical documentation, including installation manuals, maintenance manuals and other approved documents.',
            'It uses retrieval-augmented generation (RAG). The system first finds the relevant passages in approved documents, then asks a language model to answer from those passages only.',
        ],
        'problem' => 'Technicians in the field have to search long technical manuals for a single setting, procedure or error code. That takes time, and it is easy to open the wrong manual or miss the right page.',
        'solution' => 'Administrators add approved documents, which are processed and indexed. Technicians ask in natural language and get an answer with document and page references, so they can check it against the manual.',
        'capabilities_title' => 'What it does',
        'capabilities' => [
            'Streams answers with document and page references',
            'Imports approved PDFs from Google Drive or by direct upload',
            'Reads PDF, Word, Excel and CSV documents, with OCR for scanned pages',
            'Keeps searchable conversation history for each technician',
            'Collects feedback on answers and shows question analytics to administrators',
            'Separates administrator and technician permissions',
        ],
        'architecture' => [
            'caption' => 'Document search runs inside the backend. Only the final answer needs an external AI call.',
            'layers' => [
                [
                    'name' => 'Browser',
                    'parts' => [
                        ['Technician chat', 'React and TypeScript, with streamed answers'],
                        ['Administrator dashboard', 'Documents, accounts and analytics'],
                    ],
                    'to' => 'JSON API and server-sent events',
                ],
                [
                    'name' => 'FastAPI backend',
                    'parts' => [
                        ['RAG service', 'Coordinates retrieval and answer generation'],
                        ['Retriever', 'Embeds the question and searches the index'],
                        ['Document processing', 'Extraction, OCR, chunking and embedding'],
                        ['Drive synchronization', 'Imports documents in resumable batches'],
                    ],
                    'beside' => [
                        ['OpenAI API', 'Writes the answer from retrieved passages'],
                        ['Google Drive', 'Source of approved documents'],
                    ],
                    'to' => 'Reads and writes',
                ],
                [
                    'name' => 'Storage',
                    'parts' => [
                        ['ChromaDB', 'Text chunks, embeddings and page metadata'],
                        ['SQLite', 'Accounts, documents and conversations'],
                    ],
                ],
            ],
        ],
        'architecture_notes' => [
            'Embeddings are created on the server with a Sentence Transformers model, so indexing a manual or searching for an answer does not depend on a paid external call. OpenAI is used only to write the final answer.',
            'If no passage is relevant enough, the assistant says the manuals do not cover the question instead of asking the model to guess.',
        ],
        'workflow' => [
            'title' => 'The RAG pipeline',
            'lanes' => [
                ['name' => 'Preparing documents', 'steps' => [
                    ['Collect', 'Approved documents come from Google Drive or an administrator upload.'],
                    ['Extract', 'Text is read page by page, with OCR where a page is a scan.'],
                    ['Chunk', 'Text is split into overlapping passages that keep their page and section.'],
                    ['Embed', 'Each passage becomes a vector that represents its meaning.'],
                    ['Store', 'Vectors, text and metadata are saved in ChromaDB.'],
                ]],
                ['name' => 'Answering a question', 'steps' => [
                    ['Ask', 'A technician types a question in natural language.'],
                    ['Retrieve', 'Semantic search finds related passages, and exact matching catches error codes.'],
                    ['Supply context', 'The best passages are added to the prompt with safety instructions.'],
                    ['Answer', 'The model writes a grounded reply with its source documents and pages.'],
                ]],
            ],
        ],
        'challenges' => [
            ['Large PDF manuals', 'Indexing a whole manual at once uses too much memory. Pages are now processed as a stream and embedded in small batches, with limits on file size and page count.'],
            ['Scanned pages', 'Some pages contain images instead of text. The system detects pages with too little text and runs Tesseract OCR on them, within time limits for each page and document.'],
            ['Keeping context in each chunk', 'Splitting text can separate a value from the heading that explains it. Chunks overlap, and each carries its section, page and source file.'],
            ['Finding exact error codes', 'Semantic search can return a similar topic but the wrong code. Exact matches on error codes and technical phrases are combined with the semantic results.'],
            ['Slow answers', 'Early versions tried several AI providers one after another when a call failed. Moving to one provider, with local retrieval and a reused client, removed those sequential calls. Streaming shows the answer as it is written.'],
            ['New documents without code changes', 'Nothing is tied to a particular filename, page or manual. References come from metadata captured during processing, so a new document can be searched as soon as it is indexed.'],
            ['Reliable Google Drive imports', 'A long import can be interrupted. Progress is saved in batches, so an administrator can resume a run instead of starting again.'],
        ],
        'stack' => [
            'Frontend' => ['React', 'TypeScript', 'Vite', 'Bootstrap'],
            'Backend' => ['Python', 'FastAPI', 'SQLAlchemy', 'SQLite'],
            'AI and search' => ['OpenAI API', 'ChromaDB', 'Sentence Transformers'],
            'Documents' => ['Google Drive API', 'PyMuPDF', 'Tesseract OCR'],
            'Delivery' => ['Docker', 'Railway', 'pytest'],
        ],
        'contribution' => 'This is a student team project. My work covers the RAG pipeline, retrieval improvements, Google Drive synchronization, OCR support, the move to a single AI provider and the deployment setup.',
    ],

    'parentsos' => [
        'overview' => [
            'ParentSOS is a platform designed to help parents manage the important information that reaches them through email and calendars. It brings a household, its members and their schedule into one place.',
            'The current version is a working prototype. Accounts, households, and the Gmail and Google Calendar connections are built. AI analysis of email is the next stage and is not yet available.',
        ],
        'problem' => 'School notices, appointments and activity details arrive in different inboxes and calendars. Parents have to piece them together, and both parents may not see the same information.',
        'solution' => 'Parents connect the Google accounts they choose and share one household. A central dashboard shows family profiles, connected accounts and upcoming events.',
        'status' => [
            'Working in the prototype' => [
                'Email and password accounts, plus Google sign-in',
                'Households, family profiles and co-parent invitations',
                'Gmail connection with sender discovery, labels and saved preferences',
                'Google Calendar viewing, plus creating, editing and deleting events',
                'Dashboard with upcoming events from the selected calendars',
            ],
            'Planned' => [
                'AI summaries of email with the Google Gemini API',
                'Finding dates, deadlines and actions inside messages',
                'Scheduled daily and weekly family summaries',
                'Document upload and analysis',
                'Shared task management',
            ],
        ],
        'architecture' => [
            'caption' => 'Dashed boxes are planned. Everything else is part of the current prototype.',
            'layers' => [
                [
                    'name' => 'Browser',
                    'parts' => [['React frontend', 'Dashboard, calendar, family and account pages']],
                    'to' => 'JSON API with a session cookie',
                ],
                [
                    'name' => 'Node.js and Express backend',
                    'parts' => [
                        ['Accounts and sessions', 'Sign-in, email verification and password reset'],
                        ['Household service', 'Members, invitations and shared access'],
                        ['Google connections', 'OAuth consent and encrypted tokens'],
                        ['Email analysis', 'Summaries and action items', 'planned'],
                    ],
                    'beside' => [
                        ['Gmail API', 'Senders and labels'],
                        ['Google Calendar API', 'Calendars and events'],
                        ['Google Gemini API', 'Email analysis', 'planned'],
                    ],
                    'to' => 'Mongoose',
                ],
                [
                    'name' => 'Database',
                    'parts' => [['MongoDB', 'Accounts, households, connections, preferences and sessions']],
                ],
            ],
        ],
        'architecture_notes' => [
            'The browser never talks to Google\'s data APIs directly. The Express backend holds the connections, checks who owns them and returns only what the page needs.',
            'Gmail and Calendar are separate connections, so a parent can share a calendar without giving access to email. Keeping AI behind the same backend means it can be added without changing how accounts or permissions work.',
        ],
        'workflow' => [
            'title' => 'How a parent uses it',
            'lanes' => [
                ['name' => null, 'steps' => [
                    ['Create an account', 'Register by email or sign in with Google.'],
                    ['Set up a household', 'Add family members and invite a co-parent.'],
                    ['Connect Google', 'Approve Gmail or Calendar access through OAuth 2.0.'],
                    ['Choose what matters', 'Select the calendars, senders and labels to use.'],
                    ['See it together', 'Upcoming events and family details appear on the dashboard.'],
                    ['Get AI summaries', 'Gemini will pick out key details from email.', 'planned'],
                ]],
            ],
        ],
        'challenges' => [
            ['Handling Google access safely', 'Access to a parent\'s inbox is sensitive. OAuth tokens are encrypted before storage, and calendar changes need a separate permission from reading.'],
            ['Sharing without oversharing', 'Co-parents share a household, but each person\'s Google accounts stay their own. The backend checks household membership and ownership on every request.'],
            ['Limiting what is read from email', 'The prototype reads sender and label information from Gmail and does not analyse message content. That keeps data use small until the AI stage is designed properly.'],
            ['Making OAuth recoverable', 'Permission windows can be closed, blocked or refused. The interface detects these cases and gives the parent a clear way to try again.'],
        ],
        'stack' => [
            'Frontend' => ['React', 'Vite'],
            'Backend' => ['Node.js', 'Express', 'TypeScript'],
            'Data' => ['MongoDB', 'Mongoose'],
            'Google' => ['OAuth 2.0', 'Gmail API', 'Google Calendar API'],
            'Planned' => ['Google Gemini API'],
        ],
        'contribution' => 'This is a team project. My work centres on the React frontend and connecting it to the backend, including sign-in, the Google account connections, the dashboard and the calendar.',
    ],
];
