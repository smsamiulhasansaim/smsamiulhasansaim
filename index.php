<?php

$pageTitle = "S M Samiul | Full-Stack Web & App Developer";
$devName = "S M Samiul Hasan";
$devTitle = "Full-Stack Web & App Developer";

$devLanguages = [
    [
        "lang" => "javascript",
        "filename" => "developer_profile.js",
        "code" => <<<CODE
const developer = {
  name: "$devName",
  title: "$devTitle",
  location: "Rangpur, Bangladesh",
  education: "Diploma in Engineering (Ongoing)",
  availability: "Open for Projects / Remote Work",
  focusAreas: ["Web Development", "App Development", "Web Scraping"],
  techStack: {
    web: ["React.js", "Next.js", "Node.js", "Express", "Tailwind CSS", "MongoDB"],
    app: ["Flutter", "Dart", "Cross-Platform UI", "REST APIs"],
    scraping: ["Python", "Playwright", "Selenium", "Data Extraction"],
    devOps: ["VPS", "Vercel", "Cloudflare", "Docker (Basics)"]
  },
  softSkills: [
    "Product Debugging",
    "Adaptability",
    "Time Management",
    "Self-Learning",
    "Team Collaboration"
  ],
  languages: [
    { name: "Bengali", proficiency: "Native" },
    { name: "English", proficiency: "Professional Working" }
  ],
  motivation: () => {
    return `Building scalable solutions that make life easier
    for my family and clients`;
  }
};

console.log("Let's build something great together!");
CODE
    ],
    [
        "lang" => "python",
        "filename" => "developer_profile.py",
        "code" => <<<CODE
developer = {
    "name": "$devName",
    "title": "$devTitle",
    "location": "Rangpur, Bangladesh",
    "education": "Diploma in Engineering (Ongoing)",
    "availability": "Open for Projects / Remote Work",
    "focus_areas": ["Web Development", "App Development", "Web Scraping"],
    "tech_stack": {
        "web": ["React.js", "Next.js", "Node.js", "Express", "Tailwind CSS", "MongoDB"],
        "app": ["Flutter", "Dart", "Cross-Platform UI", "REST APIs"],
        "scraping": ["Python", "Playwright", "Selenium", "Data Extraction"],
        "dev_ops": ["VPS", "Vercel", "Cloudflare", "Docker (Basics)"],
    },
    "soft_skills": [
        "Product Debugging", "Adaptability",
        "Time Management", "Self-Learning"
    ]
}

def motivation() -> str:
    return "Building scalable solutions that make life easier"

print("Let's build something great together!")
CODE
    ],
    [
        "lang" => "dart",
        "filename" => "developer_profile.dart",
        "code" => <<<CODE
class Developer {
  final String name = "$devName";
  final String title = "$devTitle";
  final String location = "Rangpur, Bangladesh";
  final String education = "Diploma in Engineering (Ongoing)";
  
  final Map<String, List<String>> techStack = {
    "web": ["React.js", "Next.js", "Node.js", "Tailwind CSS"],
    "app": ["Flutter", "Dart", "Cross-Platform UI", "REST APIs"],
    "scraping": ["Python", "Playwright", "Selenium"],
  };

  String motivation() {
    return "Building scalable solutions that make life easier";
  }
}

void main() {
  print("Let's build something great together!");
}
CODE
    ]
];

$skillsCategories = [
    "Web Development" => [
        ["name" => "React.js & Next.js", "level" => "Advanced", "width" => "85%"],
        ["name" => "Node.js & Express.js", "level" => "Advanced", "width" => "80%"],
        ["name" => "Tailwind CSS & Framer Motion", "level" => "Expert", "width" => "90%"],
        ["name" => "MongoDB & PostgreSQL", "level" => "Advanced", "width" => "82%"],
        ["name" => "HTML5, CSS3 & Bootstrap", "level" => "Expert", "width" => "95%"]
    ],
    "App Development" => [
        ["name" => "Flutter & Dart", "level" => "Advanced", "width" => "80%"],
        ["name" => "Python (FastAPI / Uvicorn)", "level" => "Intermediate", "width" => "75%"],
        ["name" => "RESTful API & GraphQL", "level" => "Advanced", "width" => "85%"],
        ["name" => "Auth (Next-Auth, JWT, Firebase)", "level" => "Advanced", "width" => "85%"]
    ],
    "Web Scraping & Automation" => [
        ["name" => "Python (Scraping)", "level" => "Expert", "width" => "88%"],
        ["name" => "Playwright", "level" => "Advanced", "width" => "85%"],
        ["name" => "Selenium", "level" => "Advanced", "width" => "80%"],
        ["name" => "Data Extraction & Parsing", "level" => "Advanced", "width" => "85%"]
    ]
];

$certificates = [
    [
        "title"  => "AI-Driven Software Engineer (Level-2)",
        "issuer" => "Programming Hero",
        "desc"   => "Mastered enterprise-grade software engineering with PostgreSQL, Prisma ORM, and Next.js, plus DevOps practices using Docker, Nginx, and AWS, and backend performance optimization with Golang.",
        "link"   => "#" // Replace with the Google Drive certificate URL once issued
    ],

    [
        "title"  => "Complete Web Development (Level-1)",
        "issuer" => "Programming Hero",
        "desc"   => "Mastered MERN Stack development, responsive frontend design, and secure backend APIs.",
        "link"   => "https://drive.google.com/file/d/15FIRASA_e7w2CjYy0LWGbeuJjBaqb2Oo/view"
    ],
    
    [
        "title"  => "Frontend Web Design",
        "issuer" => "Inspired IT Institute, Rangpur",
        "desc"   => "Built a solid foundation in web structure and design using HTML5, CSS3, Bootstrap, and JavaScript.",
        "link"   => "https://drive.google.com/file/d/1920w9nmADt8fKHRwYH49Mj4a-_Y9kKSm/view?usp=sharing"
    ]
];

$experiences = [
    [
        "date" => "2025 - Present",
        "title" => "Full-Stack Developer – EzBid (Tender Management Platform)",
        "institution" => "Role: Backend & API Developer",
        "desc" => "Working alongside project lead <strong> ENGR Jahangir </strong> to build EzBid, a FastAPI-based platform unifying government tender data in Bangladesh. Rewrote OTM, LTM and APP API modules with <strong>connection pooling, TTL caching, and GZip middleware</strong>, and deploy directly to production.",
        "border" => "var(--neon-green)",
        "type" => "Work"
    ],
    [
        "date" => "2025 - Present",
        "title" => "Freelance Web Developer",
        "institution" => "Fiverr / Upwork / Direct Clients",
        "desc" => "Delivered client projects including a custom <strong>web scraping API</strong> (Playwright-based) and multiple React/Next.js frontend builds. Handle end-to-end work: requirement gathering, development, VPS/server administration, and post-launch maintenance.",
        "border" => "var(--neon-green)",
        "type" => "Work"
    ],
    [
        "date" => "< Mid 2026 / >",
        "title" => "AI-Driven Software Engineer (Level-2)",
        "institution" => "Institution: Programming Hero",
        "desc" => "A strategic roadmap to master enterprise-grade software engineering. The curriculum focuses on <strong>RDBMS (PostgreSQL & SQL)</strong>, <strong>Prisma ORM</strong>, and <strong>Next.js</strong> for scalable full-stack solutions. It also includes advanced DevOps practices using <strong>Docker, Nginx, and AWS</strong>, along with backend performance optimization using <strong>Golang</strong>.",
        "border" => "var(--neon-blue)",
        "type" => "Education"
    ],
    [
        "date" => "2024 - 2028 (Expected)",
        "title" => "Diploma in Computer Engineering",
        "institution" => "Core Focus: Computer Science Fundamentals",
        "desc" => "Building a strong academic foundation in computer systems and software engineering. The curriculum covers essential topics such as Data Structures, Algorithms, Object-Oriented Programming (OOP), Database Management Systems (DBMS), and Computer Networking.",
        "border" => "transparent",
        "type" => "Education"
    ],
    [
        "date" => "2025 - 2026",
        "title" => "Complete Web Development (Level-1)",
        "institution" => "Institution: Programming Hero",
        "desc" => "An intensive Bootcamp focused on the MERN Stack. Mastering responsive frontend design with <strong>React.js</strong> and <strong>Tailwind CSS</strong>, implementing secure authentication with <strong>Firebase</strong>, and building functional backend APIs using <strong>Node.js, Express.js, and MongoDB</strong>.",
        "border" => "transparent",
        "type" => "Education"
    ],
    [
        "date" => "2024 - 2025",
        "title" => "Frontend Web Design",
        "institution" => "Institute: Inspired IT, Rangpur",
        "desc" => "My first hands-on experience in the tech world. Built a solid foundation in web structure and design using <strong>HTML5, CSS3, Bootstrap, and Basic JavaScript</strong>. Learned to convert PSD/Figma designs into fully responsive, pixel-perfect websites.",
        "border" => "transparent",
        "type" => "Education"
    ],
    [
        "date" => "2023 - 2024",
        "title" => "Graphic Design & Visual Communication",
        "institution" => "Tool: Canva & Design Fundamentals",
        "desc" => "Developed a keen eye for aesthetics, layout consistency, and color theory. Created high-impact visuals for branding and social media. This creative background now significantly helps me in crafting visually appealing and user-friendly interfaces (UI) for my web projects.",
        "border" => "transparent",
        "type" => "Education"
    ]
];

$projects = [
    [
        "title" => "Ezbid Cloud – Intelligent E-Procurement",
        "desc" => "Developed a secure, cloud-native solution for streamlining tender management and real-time bidding. Key features include automated RFQ generation, vendor performance tracking, and live auction capabilities.",
        "iframe" => "https://ezbid.cloud/",
        "tags" => ["Next.js", "FastAPI","Fastify","Python", "PostgreSQL", "Docker"],
        "link" => "https://ezbid.cloud",
        "github" => "",
        "challenges" => "Unifying scattered, inconsistently formatted government tender data from multiple sources into one reliable schema, while keeping API responses fast under real-time bidding load.",
        "future" => "Add automated notification alerts for matching tenders, an admin analytics dashboard, and further backend performance tuning with caching and query optimization."
    ],
    [
        "title" => "City Complaint Service Platform – Civic Issue Tracker",
        "desc" => "A civic-tech platform where citizens report street-level issues such as potholes, broken streetlights and garbage dumping, request municipal services, and pay fees securely with Stripe. Complaints are auto-assigned to ward officers by location and category, with a live status timeline and resolution rating.",
        "iframe" => "https://city-complaint-service-platform.vercel.app",
        "tags" => ["Next.js", "Stripe", "Role-Based Access", "REST API", "Vercel"],
        "link" => "https://city-complaint-service-platform.vercel.app",
        "github" => "",
        "challenges" => "Modeling a complete complaint lifecycle (filing, officer assignment, status timeline, resolution feedback) across citizen, agent and admin roles, while keeping Stripe-based service payments consistent with application status.",
        "future" => "Add map-based complaint clustering, SMS/email status notifications, and the open-data portal for public transparency reports."
    ],
    [
        "title" => "RentNest – Rental Property Marketplace",
        "desc" => "A rental marketplace connecting tenants and landlords. Tenants browse listings with advanced filters and instant search, landlords list and manage properties, and rent payments are processed securely through Stripe, with separate dashboards for each role and an admin control panel.",
        "iframe" => "https://rentnest-frontend-orpin.vercel.app",
        "tags" => ["Next.js", "Stripe", "REST API", "Role-Based Dashboards", "Vercel"],
        "link" => "https://rentnest-frontend-orpin.vercel.app",
        "github" => "",
        "challenges" => "Designing separate tenant, landlord and admin experiences on one codebase with proper route protection, while keeping property search and filtering fast as the listing count grows.",
        "future" => "Add real-time chat between tenants and landlords, saved searches with alerts, and a map view for property discovery."
    ],
    [
        "title" => "eTuitionBD – Smart Tuition Media Platform",
        "desc" => "Designed a dynamic frontend for a digital tuition platform connecting students with qualified tutors. Features include an interactive dashboard, advanced tutor search filtering, and a seamless user experience.",
        "iframe" => "https://etuitionbd-client.pages.dev/",
        "tags" => ["React.js", "Tailwind CSS", "JavaScript", "REST API", "Node.js"],
        "link" => "https://etuitionbd-client.pages.dev/",
        "github" => "",
        "challenges" => "Building a tutor search/filter system that stayed fast and responsive even as filter combinations grew, while keeping the dashboard UI clean on smaller screens.",
        "future" => "Introduce real-time chat between students and tutors, and a review/rating system to build trust on the platform."
    ],
    [
        "title" => "ToyTopia – Niche E-Commerce Marketplace",
        "desc" => "A dynamic single-page application (SPA) for buying and selling toys. Integrated Firebase for secure authentication and backend services, featuring product management (CRUD), category-based filtering.",
        "iframe" => "https://toytopia-95580.web.app/",
        "tags" => ["React.js", "Firebase", "MongoDB", "Express.js", "Tailwind CSS"],
        "link" => "https://toytopia-95580.web.app/",
        "github" => "",
        "challenges" => "Structuring Firebase security rules correctly so CRUD operations stayed protected per-user, while keeping category filtering instant on the client side.",
        "future" => "Add a payment gateway integration and an order-tracking system for buyers and sellers."
    ],
    [
        "title" => "Career Hub – Job Portal & Analytics",
        "desc" => "A responsive Single Page Application (SPA) designed for browsing and managing job applications. Features include dynamic routing for job details, statistical charts using Recharts, and local storage integration.",
        "iframe" => "https://assgn-8smsamiul.surge.sh",
        "tags" => ["React.js", "React Router", "Recharts", "Tailwind CSS", "Surge.sh"],
        "link" => "https://assgn-8smsamiul.surge.sh",
        "github" => "",
        "challenges" => "Keeping application-tracking state in sync with dynamic chart data using only local storage, without a real backend.",
        "future" => "Connect it to a real backend/database and add resume-upload with application status emails."
    ],
    [
        "title" => "Ticket & Selection Management App",
        "desc" => "An interactive dashboard for selecting items (like tickets or players) with budget/credit constraints. Implemented complex state management to handle selection limits, calculate remaining balance dynamically.",
        "iframe" => "https://assgn-7smsamiul.surge.sh",
        "tags" => ["React.js", "JavaScript (ES6)", "Tailwind CSS", "DaisyUI", "Surge.sh"],
        "link" => "https://assgn-7smsamiul.surge.sh",
        "github" => "",
        "challenges" => "Handling multiple interdependent constraints (budget limits, selection caps) in state without causing UI lag on every update.",
        "future" => "Add multi-user support with saved selections and a shareable summary/export feature."
    ],
    [
        "title" => "Green Earth – Tree Plantation Initiative",
        "desc" => "A responsive landing page for an environmental campaign focused on tree plantation. The site features a dynamic product selection system with a shopping cart functionality, donation form, and impact statistics.",
        "iframe" => "https://incredible-cobbler-f5588d.netlify.app/",
        "tags" => ["HTML5", "CSS3", "JavaScript (ES6)", "Responsive Design", "Netlify"],
        "link" => "https://incredible-cobbler-f5588d.netlify.app/",
        "github" => "",
        "challenges" => "Building cart and donation logic in vanilla JavaScript without a framework, while keeping the layout fully responsive across devices.",
        "future" => "Integrate a real payment gateway for donations and add a live counter of trees planted."
    ],
    [
        "title" => "Flower Shop – Responsive Landing Page",
        "desc" => "A visually appealing landing page designed for a florist shop using semantic HTML5 and CSS3. The layout showcases products with a grid system, promotional banners, and a responsive design structure.",
        "iframe" => "https://smsamiulhasansaim.github.io/assgn-2",
        "tags" => ["HTML5", "CSS3", "GitHub Pages"],
        "link" => "https://smsamiulhasansaim.github.io/assgn-2",
        "github" => "https://github.com/smsamiulhasansaim/assgn-2",
        "challenges" => "Achieving a pixel-perfect, fully responsive grid layout for the product showcase using pure CSS3, with no framework support.",
        "future" => "Add a working cart/checkout flow and connect it to a real product database."
    ],
    [
        "title" => "Jamibd – Real-Time AI-Powered E-Commerce",
        "desc" => "A scalable corporate platform integrating real-time systems and intelligent recommendation engines. Designed for high concurrency with an enterprise-grade backend, ensuring a seamless shopping experience.",
        "iframe" => "https://jamibd.com/",
        "tags" => ["Full-Stack", "React.js", "Node.js", "MongoDB", "AI Integration"],
        "link" => "https://jamibd.com/",
        "github" => "",
        "challenges" => "Designing the backend to handle high concurrency for real-time features while keeping the AI recommendation engine's response time low enough for a smooth shopping experience.",
        "future" => "Expand the recommendation engine with user behavior tracking and add a seller-side analytics dashboard."
    ],
    [
        "title" => "Dark UI Agency Template – Modern Landing Page",
        "desc" => "A sleek, dark-themed landing page designed for digital agencies. It features a bold visual hierarchy, including a statistics dashboard, client testimonials, and a 'Get in Touch' form, all built with modern UI aesthetics.",
        "iframe" => "https://smsamiulhasansaim.github.io/Assgn-1",
        "tags" => ["HTML5", "CSS3", "Flexbox", "Responsive Design"],
        "github" => "https://github.com/smsamiulhasansaim/Assgn-1",
        "challenges" => "Getting the dark-themed visual hierarchy (contrast, spacing, statistics dashboard) to feel polished and readable using only Flexbox, without a design framework.",
        "future" => "Convert the static template into a reusable component library and add smooth scroll-triggered animations.",
        "link" => "https://smsamiulhasansaim.github.io/Assgn-1"
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="shortcut icon" href="/image/fav.png" type="image/x-icon">
    <link rel="stylesheet" href="Css/Index.css?v=<?= time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/themes/prism-tomorrow.min.css">
    
    <style>
        .certificate-card {
            background: var(--terminal-bg);
            border: 1px solid var(--terminal-border);
            border-left: 4px solid var(--neon-blue);
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        .certificate-card:hover {
            transform: translateX(10px);
            border-color: var(--neon-green);
            box-shadow: 0 5px 20px rgba(0, 255, 170, 0.1);
        }
        .cert-title { color: var(--neon-green); margin-bottom: 0.5rem; font-size: 1.2rem; }
        .cert-issuer { color: var(--text-primary); font-weight: bold; margin-bottom: 0.5rem; }
        .cert-desc { color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6; margin-bottom: 1rem;}
        
        .cert-link-btn {
            display: inline-block;
            color: var(--neon-blue);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            border: 1px solid var(--neon-blue);
            padding: 5px 15px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .cert-link-btn:hover {
            background: rgba(0, 170, 255, 0.1);
            box-shadow: 0 0 10px rgba(0, 170, 255, 0.3);
            color: #fff;
        }

        .project-description {
            display: -webkit-box;
            -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 5px;
        }
        .project-description.expanded {
            -webkit-line-clamp: unset;
            overflow: visible;
        }
        .read-more-btn {
            background: none;
            border: none;
            color: #007bff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            padding: 0;
            margin-bottom: 15px;
            text-decoration: underline;
        }
        .read-more-btn:hover { color: #0056b3; }
        
        .special-projects-cta {
            text-align: center;
            margin-top: 50px;
            padding: 30px;
            background: #f9f9f9; 
            border-radius: 10px;
            border: 1px dashed #ccc;
        }
        .special-projects-cta p {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div id="main-content"></div>
    <div class="particles" id="particles"></div>
    
    <nav class="terminal-nav">
        <div class="container nav-container">
            <a href="#" class="logo">samiul@portfolio:~$</a>
            <div class="terminal-commands" id="terminal-commands">
                <div class="command" onclick="scrollToSection('about')">about</div>
                <div class="command" onclick="scrollToSection('experience')">experience</div>
                <div class="command" onclick="scrollToSection('skills')">skills</div>
                <div class="command" onclick="scrollToSection('certificates')">certificates</div>
                <div class="command" onclick="scrollToSection('projects')">projects</div>
                <div class="command" onclick="scrollToSection('contact')">contact</div>
            </div>
            <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
                <i class="fas fa-bars" id="menu-icon"></i>
            </button>
        </div>
    </nav>
    <div class="nav-overlay" id="nav-overlay"></div>

    <section class="hero-section">
        <div class="floating-element" style="width: 300px; height: 300px; top: 20%; left: 10%;"></div>
        <div class="floating-element" style="width: 200px; height: 200px; top: 60%; left: 80%;"></div>
        
        <div class="container">
            <div class="hero-content">
                
                <div class="hero-main">
                    <h1 class="hero-title"><?php echo $devName; ?></h1>
                    
                    <div class="vertical-typing-container" id="vertical-typing"></div>

                    <div class="interactive-dev-env">
                        <div class="code-container floating">
                            <div class="code-header">
                                <div class="code-dots">
                                    <div class="code-dot dot-red"></div>
                                    <div class="code-dot dot-yellow"></div>
                                    <div class="code-dot dot-green"></div>
                                </div>
                                <div class="code-title" id="code-filename"><?php echo $devLanguages[0]['filename']; ?></div>
                                <div class="code-controls">
                                    <button id="editor-play-pause" class="control-btn play-pause-btn" aria-label="Pause language rotation" title="Pause/Play 5-second rotation">
                                        <i class="fas fa-pause"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="code-block" id="rotating-code-block">
                                <pre><code class="language-javascript" id="typewriter-code"></code></pre>
                            </div>
                        </div>

                        <div class="terminal-panel">
                            <div class="terminal-header">
                                <span class="term-title"><i class="fas fa-terminal"></i> Output Console</span>
                                <button id="run-code-btn" class="run-btn" disabled><i class="fas fa-play"></i> Run</button>
                            </div>
                            <div class="terminal-body" id="terminal-output">
                                <span class="term-prompt">samiul@portfolio:~$</span> <span class="term-text">Waiting for code compilation...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-side">
                    <div class="hero-photo-wrap">
                        <img src="/image/Saim.jpg" alt="<?php echo $devName; ?>" class="hero-photo" onerror="this.onerror=null;this.src='/image/Saim.jpeg';">
                    </div>
                    
                    <div class="hero-actions-vertical">
                        <a href="https://drive.google.com/file/d/1pIabnW4mZ-waCrsmcui2Xf2yOSp1GKXD/view?usp=drive_link" download class="resume-btn">
                            <i class="fas fa-download"></i> Download Resume
                        </a>
                        <div class="hero-socials-vertical">
                            <a href="https://github.com/smsamiulhasansaim" target="_blank" rel="noopener" class="social-btn">
                                <i class="fab fa-github"></i> <span>GitHub</span>
                            </a>
                            <a href="https://www.linkedin.com/in/samiulhasan-dev" target="_blank" rel="noopener" class="social-btn">
                                <i class="fab fa-linkedin"></i> <span>LinkedIn</span>
                            </a>
                            <a href="mailto:hello.smsamiulhasan@gmail.com" class="social-btn">
                                <i class="fas fa-envelope"></i> <span>Email</span>
                            </a>
                            <a href="https://www.facebook.com/zerotrustweb" target="_blank" rel="noopener" class="social-btn">
                                <i class="fab fa-facebook"></i> <span>Facebook</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="about">
        <div class="container">
            <h2>About Me</h2>
            <div class="about-content">
                <h3 style="color: var(--neon-blue); margin-bottom: 1.5rem;">A Journey of Faith and Persistence</h3>
                <p style="margin-bottom: 1.5rem; line-height: 1.8;">
                    My journey into the tech world started with my first steps at <strong>Inspired IT Rangpur</strong>. However, the real turning point in my career came when I joined <strong>Programming Hero (Batch 12)</strong>. It was a rigorous phase that transformed me from a student into a professional <strong>Full-Stack Web & App Developer</strong>.
                </p>

                <div style="background: rgba(255, 0, 0, 0.05); border: 1px solid rgba(255, 0, 0, 0.3); border-left: 5px solid #ff3333; padding: 1.5rem; margin: 2.5rem 0; border-radius: 4px;">
                    <h4 style="color: #ff3333; margin-bottom: 10px; font-size: 1.1rem; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-exclamation-triangle"></i> Important Note on "Problem Solving"
                    </h4>
                    <p style="color: #e0f4ff; margin-bottom: 0; line-height: 1.7; font-size: 0.95rem;">
                        Many clients confuse software development with algorithmic competitive programming. <strong>To be clear:</strong> I am highly skilled at debugging, fixing architectural errors, and resolving complex technical issues within web and mobile applications to ensure they run flawlessly. However, I am not a typical "problem solver" who spends all day cracking abstract algorithmic puzzles on coding platforms. <em>My focus is 100% on real-world development, fixing product issues, and delivering robust software solutions.</em>
                    </p>
                </div>

                <p style="margin-bottom: 1.5rem; line-height: 1.8;">
                    The path was never easy. Balancing my Diploma in Engineering studies while mastering full-stack development required immense sacrifice. I spent countless sleepless nights learning and coding, pushing my limits to ensure I never missed a deadline or a learning opportunity.
                </p>
                <p style="margin-bottom: 1.5rem; line-height: 1.8;">
                    There were moments of exhaustion when I thought about giving up. In those critical times, my mother was my pillar of strength. She simply told me, <em>"Baba, just try, you can do it."</em> Her belief in me, combined with my prayers, kept me grounded. I found my peace and discipline in performing my <strong>five daily prayers (Salah)</strong> and constantly asking Almighty Allah for guidance.
                </p>
                <p style="margin-bottom: 2rem; line-height: 1.8;">
                    Today, when I look back, I realize that every struggle was worth it. I can finally see the face of success, and I attribute it all to my hard work, my family's prayers, and the endless mercy of Almighty Allah.
                </p>

                <div style="border-left: 4px solid var(--neon-blue); padding-left: 1.5rem; margin-top: 2rem;">
                    <h4 style="color: var(--text-primary); margin-bottom: 0.5rem;">Core Tech Stack</h4>
                    <p style="color: var(--text-secondary);">
                        React.js, Next.js, Tailwind CSS, Python, Node.js, Flutter, Dart, Playwright and MongoDB.
                    </p>
                </div>

                <div style="border-left: 4px solid var(--neon-green); padding-left: 1.5rem; margin-top: 2rem;">
                    <h4 style="color: var(--text-primary); margin-bottom: 0.5rem;">Beyond the Code</h4>
                    <p style="color: var(--text-secondary); line-height: 1.8;">
                        When I'm not debugging APIs, you'll usually find me watching anime — <strong>Jujutsu Kaisen</strong> is a personal favorite. I enjoy the mix of storytelling and animation craft; it's the same attention to detail I try to bring into building clean, polished interfaces.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="experience">
        <div class="container">
            <h2>My Professional & Academic Journey</h2>
            <p>Blending formal education with practical, real-world development experiences:</p>
            
            <div class="timeline">
                <?php foreach($experiences as $exp): ?>
                <div class="timeline-item" style="border-left-color: <?php echo $exp['border']; ?>;"> 
                    <div class="timeline-content">
                        <div class="timeline-date">
                            <?php echo $exp['date']; ?>
                            <span class="timeline-badge timeline-badge-<?php echo strtolower($exp['type'] ?? 'education'); ?>"><?php echo $exp['type'] ?? 'Education'; ?></span>
                        </div>
                        <h3 class="timeline-title"><?php echo $exp['title']; ?></h3>
                        <h4><?php echo $exp['institution']; ?></h4>
                        <p class="timeline-desc"><?php echo $exp['desc']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="current-focus">
                <h3>Current Area of Specialization</h3>
                <p>
                    Currently mastering the <strong>Next.js</strong> ecosystem for building high-performance server-side rendered applications. 
                    Simultaneously transitioning into advanced App development using <strong>Flutter</strong>, and preparing for cloud-native DevOps practices.
                </p>
            </div>
        </div>
    </section>

    <section id="skills">
        <div class="container">
            <h2>Technical Arsenal</h2>
            <p>A comprehensive list of technologies I use to build scalable, secure, and high-performance applications:</p>
            
            <div class="skills-grid">
                <?php foreach($skillsCategories as $categoryName => $skillList): ?>
                <div class="skill-category">
                    <h3><?php echo $categoryName; ?></h3>
                    <?php foreach($skillList as $skill): ?>
                    <div class="skill-item">
                        <span class="skill-name"><?php echo $skill['name']; ?></span>
                        <div class="skill-bar" data-skill-level="<?php echo $skill['level']; ?>">
                            <div class="skill-progress" style="width: <?php echo $skill['width']; ?>"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
                
                <div class="skill-category">
                    <h3>DevOps & Deployment</h3>
                    <div class="skill-item">
                        <span class="skill-name">VPS (Linux) & Docker (Basics)</span>
                        <div class="skill-bar" data-skill-level="Intermediate"><div class="skill-progress" style="width: 60%"></div></div>
                    </div>
                    <div class="skill-item">
                        <span class="skill-name">Vercel, Netlify & GitHub Actions</span>
                        <div class="skill-bar" data-skill-level="Expert"><div class="skill-progress" style="width: 90%"></div></div>
                    </div>
                    <div class="skill-item">
                        <span class="skill-name">cPanel, hPanel & Cloudflare</span>
                        <div class="skill-bar" data-skill-level="Advanced"><div class="skill-progress" style="width: 85%"></div></div>
                    </div>
                </div>

                <div class="skill-category" style="grid-column: span 1; md:grid-column: span 2;">
                    <h3>Tools & AI Workflow</h3>
                    <div class="skill-tags" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">Git & GitHub</span>
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">VS Code Insiders</span>
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">PyCharm</span>
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">Postman</span>
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">Figma</span>
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">ChatGPT</span>
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">Gemini</span>
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">GitHub Copilot</span>
                        <span style="background: rgba(0, 255, 255, 0.1); padding: 5px 10px; border-radius: 5px; color: var(--neon-blue); border: 1px solid var(--neon-blue);">npm/yarn/pnpm</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="certificates">
        <div class="container">
            <h2>Certifications & Achievements</h2>
            <p>Formal validations of my skills and continuous learning journey:</p>
            
            <div style="max-width: 800px; margin-top: 2rem;">
                <?php foreach($certificates as $cert): ?>
                <div class="certificate-card">
                    <h3 class="cert-title"><i class="fas fa-certificate"></i> <?php echo $cert['title']; ?></h3>
                    <div class="cert-issuer">Issued by: <?php echo $cert['issuer']; ?></div>
                    <p class="cert-desc"><?php echo $cert['desc']; ?></p>
                    
                    <a href="<?php echo $cert['link']; ?>" target="_blank" class="cert-link-btn">
                        <i class="fas fa-external-link-alt"></i> View Certificate
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="projects">
        <div class="container">
            <h2>Notable Projects</h2>
            <p>Selected work demonstrating technical depth and innovation:</p> 
            
            <div class="projects-grid">
                <?php foreach($projects as $index => $project): ?>
                <div class="project-card">
                    <div class="project-image" style="width: 100%; height: 220px; overflow: hidden; border-bottom: 1px solid var(--terminal-border); position: relative;">
                        <iframe src="<?php echo $project['iframe']; ?>" title="<?php echo $project['title']; ?> Preview" style="width: 200%; height: 200%; border: none; transform: scale(0.5); transform-origin: 0 0; pointer-events: none;" loading="lazy"></iframe>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title"><?php echo $project['title']; ?></h3>
                        <p class="project-description"><?php echo $project['desc']; ?></p>

                        <div class="project-tech">
                            <?php foreach($project['tags'] as $tag): ?>
                                <span class="tech-tag"><?php echo $tag; ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="project-links">
                            <button type="button" class="project-link view-details-btn" onclick="openProjectModal(<?php echo $index; ?>)">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <a href="<?php echo $project['link']; ?>" class="project-link" target="_blank" rel="noopener">Live Demo</a>
                        </div>
                    </div> 
                </div>
                <?php endforeach; ?>
            </div> 

            <div class="special-projects-cta">
                <p>যদি আপনি আরো প্রোজেক্ট দেখতে চান, তাহলে কন্টাক্ট ফর্ম সাবমিট করুন।</p>
                <p>If you would like to see more projects, please submit the contact form.</p>
            </div>
        </div>
    </section>

    <!-- Project Details Modal -->
    <div class="project-modal-overlay" id="project-modal-overlay">
        <div class="project-modal" id="project-modal">
            <button class="project-modal-close" id="project-modal-close" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
            <div class="project-modal-preview">
                <iframe id="modal-iframe" src="" title="Project Preview" loading="lazy"></iframe>
            </div>
            <div class="project-modal-body">
                <h3 id="modal-title"></h3>
                <div class="project-modal-section">
                    <h4><i class="fas fa-layer-group"></i> Main Tech Stack</h4>
                    <div class="project-tech" id="modal-tech"></div>
                </div>
                <div class="project-modal-section">
                    <h4><i class="fas fa-align-left"></i> Description</h4>
                    <p id="modal-desc"></p>
                </div>
                <div class="project-modal-section">
                    <h4><i class="fas fa-exclamation-triangle"></i> Challenges Faced</h4>
                    <p id="modal-challenges"></p>
                </div>
                <div class="project-modal-section">
                    <h4><i class="fas fa-rocket"></i> Future Improvements</h4>
                    <p id="modal-future"></p>
                </div>
                <div class="project-modal-links">
                    <a id="modal-live-link" href="#" target="_blank" rel="noopener" class="submit-btn"><i class="fas fa-external-link-alt"></i> Live Project</a>
                    <a id="modal-github-link" href="#" target="_blank" rel="noopener" class="submit-btn modal-github-btn"><i class="fab fa-github"></i> GitHub Repo</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const PROJECTS_DATA = <?php echo json_encode($projects, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
        const CODE_SNIPPETS = <?php echo json_encode($devLanguages, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    </script>

    <section id="contact">
        <div class="container">
            <h2>Let's Collaborate</h2>
            <p>I'm currently available for consulting engagements and ambitious projects. Get in touch!</p>

            <div class="contact-info-grid">
                <a href="mailto:hello.smsamiulhasan@gmail.com" class="contact-info-card">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <span class="contact-info-label">Email</span>
                        <span class="contact-info-value">hello.smsamiulhasan@gmail.com</span>
                    </div>
                </a>
                <a href="tel:+8801866969660" class="contact-info-card">
                    <i class="fas fa-phone"></i>
                    <div>
                        <span class="contact-info-label">Phone</span>
                        <span class="contact-info-value">+880 1866969660</span>
                    </div>
                </a>
                <a href="https://wa.me/8801866969660" target="_blank" rel="noopener" class="contact-info-card">
                    <i class="fab fa-whatsapp"></i>
                    <div>
                        <span class="contact-info-label">WhatsApp</span>
                        <span class="contact-info-value">Chat on WhatsApp</span>
                    </div>
                </a>
            </div>
            
            <div class="code-container" style="max-width: 800px; margin: 3rem auto;">
                <div class="code-header">
                    <div class="code-dots">
                        <div class="code-dot dot-red"></div>
                        <div class="code-dot dot-yellow"></div>
                        <div class="code-dot dot-green"></div>
                    </div>
                    <div class="code-title">contact.sh</div>
                </div>
                <div class="code-block" style="height: auto;">
                    <pre><code class="language-bash"># Professional Inquiry
echo "Hello Samiul, I'd like to discuss a potential collaboration!"

# Define Contact Variables
NAME="Your Name"
EMAIL="client@example.com"
MESSAGE="Project details..."

# Send secure message to API
curl -X POST https://api.samiul.dev/v1/contact \
  -H "Content-Type: application/json" \
  -d '{"name": "'"$NAME"'", "email": "'"$EMAIL"'", "message": "'"$MESSAGE"'"}'</code></pre>
                </div>
            </div>

            <div id="form-response" style="display: none; margin: 2rem 0; padding: 1.5rem; border-radius: 8px;"></div>
            
            <form class="contact-form" id="contact-form">
                <input type="text" name="website" style="position:absolute; left:-9999px;" tabindex="-1" autocomplete="off">
                <div class="form-group">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" id="name" name="name" class="form-input" required placeholder="Enter your full name">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">
                        Phone Number <span style="color: var(--neon-red, #ff5555); font-weight: bold;">*</span>
                    </label>
                    <input type="tel" id="phone" name="phone" class="form-input" required 
                        pattern="^01[3-9]\d{8}$"
                        title="Please enter a valid 11-digit BD number (e.g., 017xxxxxxxx)"
                        maxlength="11"
                        placeholder="01866969660">
                    <small style="color: var(--text-secondary); display: block; margin-top: 5px; font-size: 0.85rem;">
                        <i class="fas fa-info-circle"></i> SMS verification may be sent to this number.
                    </small>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" required placeholder="name@example.com">
                </div>
                
                <div class="form-group">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" id="subject" name="subject" class="form-input" required placeholder="Project Inquiry / Job Offer">
                </div>
                
                <div class="form-group">
                    <label for="message" class="form-label">Your Message</label>
                    <textarea id="message" name="message" class="form-input" required placeholder="Tell me about your project requirements..." rows="5"></textarea>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </section>

    <footer>
        <div class="container footer-content" style="text-align: center; padding: 3rem 0; border-top: 1px solid rgba(255,255,255,0.05);">
            <div class="footer-logo" style="font-family: 'Courier New', monospace; font-size: 1.5rem; font-weight: bold; margin-bottom: 1rem; color: var(--text-primary);">
                samiul@portfolio:~$ <span class="blink-cursor">_</span>
            </div>
            <p class="footer-text" style="color: var(--text-secondary); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Engineering exceptional digital experiences with cutting-edge technology.
            </p>
            <div class="social-links" style="display: flex; justify-content: center; gap: 2rem; margin-bottom: 2rem; flex-wrap: wrap;">
                <a href="https://github.com/smsamiulhasansaim" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                    </svg>
                    <span>GitHub</span>
                </a>
                <a href="https://www.linkedin.com/in/samiulhasan-dev" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect x="2" y="9" width="4" height="12"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg>
                    <span>LinkedIn</span>
                </a>
                <a href="mailto:hello.smsamiulhasan@gmail.com" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <span>Email</span>
                </a>
            </div>
            <div class="copyright" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem; color: var(--text-secondary); font-size: 0.9rem;">
                <p style="margin-bottom: 0.5rem;">
                    &copy; <?php echo date("Y"); ?> <strong>S M Samiul Hasan</strong>. All rights reserved.
                </p>
                <p style="font-size: 0.8rem; opacity: 0.7;">
                    Developed with support from <a href="https://jamibd.com" target="_blank" style="color: var(--neon-blue); text-decoration: none; transition: 0.3s;">Jami Construction & Engineering Ltd</a>.
                </p>
            </div>
        </div>
    </footer>

    <style>
        .social-link { display: flex; align-items: center; gap: 0.5rem; color: var(--text-primary); text-decoration: none; transition: all 0.3s ease; padding: 0.5rem 1rem; border-radius: 5px; border: 1px solid transparent; }
        .social-link:hover { border-color: var(--neon-blue); color: var(--neon-blue); background: rgba(0, 255, 255, 0.05); transform: translateY(-3px); }
        .blink-cursor { display: inline-block; width: 10px; height: 3px; background-color: var(--neon-blue); animation: blink 1s infinite; vertical-align: middle; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/prism.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/components/prism-python.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/components/prism-dart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.9.1/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.9.1/ScrollTrigger.min.js"></script>
    <script src="Js/Index.js?v=<?= time(); ?>"></script>
    
    <script>
        function toggleDescription(btn) {
            const desc = btn.previousElementSibling;
            desc.classList.toggle('expanded');
            btn.textContent = desc.classList.contains('expanded') ? 'Read Less' : 'Read More';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contact-form');
            const responseDiv = document.getElementById('form-response');

            if(contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const submitBtn = contactForm.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerHTML;
                    
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.7';

                    fetch('send.php', {
                        method: 'POST',
                        body: new FormData(contactForm)
                    })
                    .then(async response => {
                        const text = await response.text();
                        try {
                            return JSON.parse(text);
                        } catch (error) {
                            console.warn("Server sent non-JSON output. Assume success if status is 200.", text);
                            if(response.ok) {
                                return { success: true, message: "Message sent successfully!" };
                            } else {
                                throw new Error("Server error. Please try again.");
                            }
                        }
                    })
                    .then(data => {
                        responseDiv.style.display = 'block';
                        
                        if(data.success) {
                            responseDiv.style.backgroundColor = 'rgba(0, 255, 170, 0.1)';
                            responseDiv.style.border = '1px solid #00ffaa';
                            responseDiv.style.color = '#00ffaa';
                            contactForm.reset(); 
                        } else {
                            throw new Error(data.message || 'Submission failed');
                        }
                        
                        responseDiv.innerHTML = `
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fas ${data.success ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i>
                                <span>${data.message}</span>
                            </div>
                        `;
                        
                        setTimeout(() => {
                            responseDiv.style.opacity = '0';
                            setTimeout(() => {
                                responseDiv.style.display = 'none';
                                responseDiv.style.opacity = '1';
                            }, 500);
                        }, 5000);
                    })
                    .catch(error => {
                        responseDiv.style.display = 'block';
                        responseDiv.style.backgroundColor = 'rgba(255, 85, 85, 0.1)';
                        responseDiv.style.border = '1px solid #ff5555';
                        responseDiv.style.color = '#ff5555';
                        responseDiv.innerHTML = `
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>${error.message || 'Something went wrong. Please try again.'}</span>
                            </div>
                        `;
                    })
                    .finally(() => {
                        submitBtn.innerHTML = originalBtnText;
                        submitBtn.disabled = false;
                        submitBtn.style.opacity = '1';
                        responseDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    });
                });
            }
        });
    </script>
</body>
</html>