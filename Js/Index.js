const gsapReady = typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined';
if (gsapReady) {
    gsap.registerPlugin(ScrollTrigger);
} else {
    console.warn('[nova.js] GSAP/ScrollTrigger failed to load from CDN — animations disabled, core UI (menu/modal) still works.');
}

const CONFIG = {
    mobileBreakpoint: 768,
    smallMobileBreakpoint: 480,
    verticalTypingPhrases: [
        "> Full-Stack Web & App Developer",
        "> Flutter & Dart Architecture",
        "> Scalable Backend Systems (Node/Python)",
        "> Automation & Web Scraping Expert",
        "> Open for Remote Projects"
    ],
    editorSpeed: { min: 10, max: 40 }, 
    animations: {
        scroll: { desktop: { y: 80, duration: 1 }, mobile: { y: 40, duration: 0.8 } },
        hero: {
            desktop: { title: { y: 80, duration: 1.2 }, subtitle: { y: 50, duration: 1 }, code: { y: 60, duration: 1 } },
            mobile: { title: { y: 40, duration: 1 }, subtitle: { y: 30, duration: 0.8 }, code: { y: 40, duration: 0.8 } }
        },
        floating: { desktop: { range: 30, duration: [4, 8] }, mobile: { range: 15, duration: [3, 6] } },
        particles: { counts: { desktop: 50, mobile: 25, smallMobile: 15 }, sizes: { desktop: { min: 1, max: 3 }, mobile: { min: 1, max: 2 } } }
    }
};

const isMobile = () => window.innerWidth <= CONFIG.mobileBreakpoint;
const isSmallMobile = () => window.innerWidth <= CONFIG.smallMobileBreakpoint;

// --- Vertical Sequence Animation ---
function initVerticalTyping() {
    const container = document.getElementById('vertical-typing');
    if (!container) return;

    CONFIG.verticalTypingPhrases.forEach((phrase, index) => {
        const line = document.createElement('div');
        line.className = 'vert-line';
        line.textContent = phrase;
        container.appendChild(line);

        setTimeout(() => {
            line.classList.add('visible');
        }, index * 500 + 500); 
    });
}

// --- Advanced Interactive Code Simulator & Terminal
function initAdvancedCodeSimulator() {
    if (typeof CODE_SNIPPETS === 'undefined' || CODE_SNIPPETS.length === 0) return;

    const codeEl = document.getElementById('typewriter-code');
    const filenameEl = document.getElementById('code-filename');
    const playPauseBtn = document.getElementById('editor-play-pause');
    const runBtn = document.getElementById('run-code-btn');
    const terminalOutput = document.getElementById('terminal-output');
    
    if (!codeEl || !filenameEl || !playPauseBtn || !runBtn || !terminalOutput) return;

    let currentLangIndex = 0;
    let isRotationPaused = false; 
    let rotationTimeout;
    let typingTimeout;
    let isTyping = false;
    let charIndex = 0;
    let rawCode = "";

    function typeNextBatch() {
        if (charIndex < rawCode.length) {
            isTyping = true;
            const charsToType = Math.floor(Math.random() * 4) + 1; 
            const snippet = rawCode.substring(charIndex, charIndex + charsToType);
            
            codeEl.textContent += snippet;
            charIndex += charsToType;

            if (snippet.includes('\n')) {
                Prism.highlightElement(codeEl);
            }

            const delay = Math.random() * (CONFIG.editorSpeed.max - CONFIG.editorSpeed.min) + CONFIG.editorSpeed.min;
            typingTimeout = setTimeout(typeNextBatch, delay);
        } else {
            isTyping = false;
            Prism.highlightElement(codeEl);
            runBtn.disabled = false; 

            if (!isRotationPaused) {
                rotationTimeout = setTimeout(goToNextLanguage, 10000);
            }
        }
    }

    function goToNextLanguage() {
        currentLangIndex = (currentLangIndex + 1) % CODE_SNIPPETS.length;
        startLanguage(currentLangIndex);
    }

    function startLanguage(index) {
        clearTimeout(typingTimeout);
        clearTimeout(rotationTimeout);
        charIndex = 0;
        
        rawCode = CODE_SNIPPETS[index].code;
        codeEl.className = `language-${CODE_SNIPPETS[index].lang}`;
        filenameEl.textContent = CODE_SNIPPETS[index].filename;
        codeEl.textContent = "";
        
        runBtn.disabled = true; 
        typeNextBatch();
    }

    // Controls Logic 
    playPauseBtn.addEventListener('click', () => {
        isRotationPaused = !isRotationPaused;
        
        if (isRotationPaused) {
            playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
            clearTimeout(rotationTimeout);
        } else {
            playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
            if (!isTyping) {
                rotationTimeout = setTimeout(goToNextLanguage, 10000);
            }
        }
    });

    // Terminal Run Execution Logic
    runBtn.addEventListener('click', () => {
        runBtn.disabled = true;
        runBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Executing...';
        
        terminalOutput.innerHTML = `
            <div><span class="term-prompt">samiul@portfolio:~$</span> <span class="term-text">node ${CODE_SNIPPETS[currentLangIndex].filename}</span></div>
            <div style="color: var(--text-secondary); margin-top: 5px;">[Processing compiler instructions...]</div>
        `;

        setTimeout(() => {
            runBtn.innerHTML = '<i class="fas fa-redo"></i> Re-Run';
            runBtn.disabled = false;
            
            terminalOutput.innerHTML += `
                <div class="term-output-success">
                    > Let's build something great together!<br>
                    > Profile execution completed successfully (0.18s).
                </div>
                <div style="margin-top: 10px;"><span class="term-prompt">samiul@portfolio:~$</span> <span class="term-text blink-cursor">_</span></div>
            `;
            terminalOutput.scrollTop = terminalOutput.scrollHeight;
        }, 1500);
    });

    setTimeout(() => {
        startLanguage(0);
    }, 1000);
}

// --- Scroll to Section ---
function scrollToSection(id) {
    closeMobileMenu();
    const element = document.getElementById(id);
    if (element) {
        const yOffset = isMobile() ? -80 : -100;
        const y = element.getBoundingClientRect().top + window.pageYOffset + yOffset;
        window.scrollTo({ top: y, behavior: 'smooth' });
    }
}

// --- Mobile Menu Toggle ---
function openMobileMenu() {
    const menu = document.getElementById('terminal-commands');
    const overlay = document.getElementById('nav-overlay');
    const toggleBtn = document.getElementById('menu-toggle');
    const icon = document.getElementById('menu-icon');
    if (!menu) return;
    menu.classList.add('active');
    if (overlay) overlay.classList.add('active');
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
    if (icon) { icon.classList.remove('fa-bars'); icon.classList.add('fa-times'); }
    document.body.style.overflow = 'hidden';
}

function closeMobileMenu() {
    const menu = document.getElementById('terminal-commands');
    const overlay = document.getElementById('nav-overlay');
    const toggleBtn = document.getElementById('menu-toggle');
    const icon = document.getElementById('menu-icon');
    if (!menu) return;
    menu.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
    if (icon) { icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); }
    document.body.style.overflow = '';
}

function initMobileMenu() {
    const toggleBtn = document.getElementById('menu-toggle');
    const overlay = document.getElementById('nav-overlay');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const menu = document.getElementById('terminal-commands');
            if (menu && menu.classList.contains('active')) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });
    }
    if (overlay) {
        overlay.addEventListener('click', closeMobileMenu);
    }
    window.addEventListener('resize', () => {
        if (!isMobile()) closeMobileMenu();
    });
}

// --- Scroll Animations ---
function initScrollAnimations() {
    if (!gsapReady) return;
    const settings = isMobile() ? CONFIG.animations.scroll.mobile : CONFIG.animations.scroll.desktop;

    gsap.utils.toArray('.skill-category, .project-card, .timeline-item, .certificate-card').forEach(el => {
        gsap.fromTo(el, 
            { opacity: 0, y: settings.y },
            {
                scrollTrigger: { trigger: el, start: "top 95%", toggleActions: "play none none none" },
                opacity: 1, y: 0, duration: settings.duration, ease: "power3.out"
            }
        );
    });

    document.querySelectorAll('.skill-progress').forEach(bar => {
        ScrollTrigger.create({
            trigger: bar, start: "top 95%",
            onEnter: () => {
                const width = bar.style.width; bar.style.width = '0';
                gsap.to(bar, { width: width, duration: isMobile() ? 1.5 : 2, ease: "power3.out" });
            }, once: true
        });
    });
}

// --- Hero GSAP Entry Animation ---
function initHeroAnimation() {
    if (!gsapReady) {
        document.querySelectorAll('.hero-title, .vertical-typing-container, .code-container, .hero-side').forEach(el => {
            el.style.opacity = '1';
        });
        return;
    }
    const heroTimeline = gsap.timeline();
    const settings = isMobile() ? CONFIG.animations.hero.mobile : CONFIG.animations.hero.desktop;

    heroTimeline
        .from('.hero-title', { opacity: 0, y: settings.title.y, duration: settings.title.duration, ease: "power3.out", delay: 0.3 })
        .from('.vertical-typing-container', { opacity: 0, y: settings.subtitle.y, duration: settings.subtitle.duration, ease: "power3.out" }, "-=0.8")
        .from('.interactive-dev-env', { opacity: 0, y: settings.code.y, duration: settings.code.duration, ease: "power3.out" }, "-=0.6")
        .from('.hero-side', { opacity: 0, x: 50, duration: 1, ease: "power3.out" }, "-=1");
}

// --- Floating Elements ---
function initFloatingElements() {
    if (!gsapReady) return;
    const { range, duration } = isMobile() ? CONFIG.animations.floating.mobile : CONFIG.animations.floating.desktop;
    document.querySelectorAll('.floating-element').forEach(el => {
        gsap.to(el, { y: gsap.utils.random(-range, range), x: gsap.utils.random(-range, range), duration: gsap.utils.random(...duration), repeat: -1, yoyo: true, ease: "sine.inOut" });
    });
}

// --- Particle Background ---
function createParticles() {
    const particlesContainer = document.getElementById('particles');
    if (!particlesContainer) return;
    particlesContainer.innerHTML = '';

    const particleCount = isSmallMobile() ? CONFIG.animations.particles.counts.smallMobile : isMobile() ? CONFIG.animations.particles.counts.mobile : CONFIG.animations.particles.counts.desktop;
    const sizeRange = isMobile() ? CONFIG.animations.particles.sizes.mobile : CONFIG.animations.particles.sizes.desktop;
    const colors = ['rgba(0, 255, 170, 0.7)', 'rgba(0, 170, 255, 0.7)', 'rgba(170, 0, 255, 0.7)', 'rgba(255, 0, 170, 0.7)'];

    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        const size = Math.random() * (sizeRange.max - sizeRange.min) + sizeRange.min;
        particle.style.width = `${size}px`; particle.style.height = `${size}px`;
        particle.style.left = `${Math.random() * 100}%`; particle.style.top = `${Math.random() * 100}%`;
        particle.style.animationDuration = `${Math.random() * (isMobile() ? 10 : 20) + (isMobile() ? 5 : 10)}s`;
        particle.style.animationDelay = `${Math.random() * 5}s`;
        particle.style.background = colors[Math.floor(Math.random() * colors.length)];
        particlesContainer.appendChild(particle);
    }
}

// --- Project Details Modal ---
function openProjectModal(index) {
    if (typeof PROJECTS_DATA === 'undefined' || !PROJECTS_DATA[index]) return;
    const project = PROJECTS_DATA[index];
    const overlay = document.getElementById('project-modal-overlay');
    if (!overlay) return;

    document.getElementById('modal-title').textContent = project.title;
    document.getElementById('modal-desc').textContent = project.desc;
    document.getElementById('modal-challenges').textContent = project.challenges || 'Details coming soon.';
    document.getElementById('modal-future').textContent = project.future || 'Details coming soon.';
    document.getElementById('modal-iframe').src = project.iframe;

    const techContainer = document.getElementById('modal-tech');
    techContainer.innerHTML = '';
    (project.tags || []).forEach(tag => {
        const span = document.createElement('span');
        span.className = 'tech-tag';
        span.textContent = tag;
        techContainer.appendChild(span);
    });

    const liveLink = document.getElementById('modal-live-link');
    liveLink.href = project.link;

    const githubLink = document.getElementById('modal-github-link');
    if (project.github && project.github.trim() !== '') {
        githubLink.href = project.github;
        githubLink.classList.remove('disabled-link');
        githubLink.innerHTML = '<i class="fab fa-github"></i> GitHub Repo';
    } else {
        githubLink.href = '#';
        githubLink.classList.add('disabled-link');
        githubLink.innerHTML = '<i class="fab fa-github"></i> Repo Private / On Request';
    }

    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeProjectModal() {
    const overlay = document.getElementById('project-modal-overlay');
    if (!overlay) return;
    overlay.classList.remove('active');
    document.body.style.overflow = '';
    const iframe = document.getElementById('modal-iframe');
    if (iframe) iframe.src = '';
}

function initProjectModal() {
    const closeBtn = document.getElementById('project-modal-close');
    const overlay = document.getElementById('project-modal-overlay');
    if (closeBtn) closeBtn.addEventListener('click', closeProjectModal);
    if (overlay) {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeProjectModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeProjectModal();
    });
    if (overlay) {
        overlay.querySelector('.project-modal-links').addEventListener('click', (e) => {
            if (e.target.closest('.disabled-link')) e.preventDefault();
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initProjectModal();
    
    initVerticalTyping();
    initAdvancedCodeSimulator();

    try { initHeroAnimation(); } catch (e) { console.warn('[nova.js] initHeroAnimation failed:', e); }
    try { initScrollAnimations(); } catch (e) { console.warn('[nova.js] initScrollAnimations failed:', e); }
    try { initFloatingElements(); } catch (e) { console.warn('[nova.js] initFloatingElements failed:', e); }
    try { createParticles(); } catch (e) { console.warn('[nova.js] createParticles failed:', e); }
    
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => { createParticles(); }, 250); 
    });
});

window.addEventListener('load', () => {
    if (!gsapReady) return;
    ScrollTrigger.refresh();
    
    document.querySelectorAll('iframe').forEach(iframe => {
        iframe.addEventListener('load', () => {
            ScrollTrigger.refresh();
        });
    });
});

if (gsapReady) {
    const resizeObserver = new ResizeObserver(() => {
        ScrollTrigger.refresh();
    });
    resizeObserver.observe(document.body);
}