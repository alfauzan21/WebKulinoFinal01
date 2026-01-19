<!DOCTYPE html>
<html lang="id" x-data="kulinoApp(
    {{ isset($gamesData) ? Js::from($gamesData) : 'null' }},
    {{ isset($categoriesData) ? Js::from($categoriesData) : 'null' }},
    {{ isset($productsData) ? Js::from($productsData) : 'null' }},
    {{ isset($newsData) ? Js::from($newsData) : 'null' }}
)" x-init="init()" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kulino House')</title>
    <meta name="description" content="@yield('meta_description', 'Kulino House - Crypto & Gaming Ecosystem')" />

    <!-- Tailwind CSS v4 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Google Fonts: Inter & Space Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Web3 & Solana -->
    <script src="https://cdn.jsdelivr.net/npm/web3@1.10.0/dist/web3.min.js"></script>
    <script src="https://unpkg.com/@solana/web3.js@latest/lib/index.iife.min.js"></script>

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            color-scheme: dark;
        }

        body {
            font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #1e293b 0, #020617 45%, #000 100%);
        }

        .font-display {
            font-family: "Space Grotesk", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        /* Custom scrollbars */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.9);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #6366f1, #3b82f6);
            border-radius: 999px;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen text-slate-100 antialiased overflow-x-hidden relative selection:bg-indigo-500/30">
    <!-- Animated Background -->
    <!-- Animated Canvas Background -->
    <canvas id="crypto-bg" class="fixed inset-0 z-[-1] pointer-events-none opacity-40"></canvas>

    <!-- Fallback Gradient (for depth) -->
    <div class="fixed inset-0 z-[-2] bg-gradient-to-b from-slate-950 via-[#0f172a] to-black"></div>

    <!-- Loading Screen -->
    <div x-data="{ pageLoading: false }" x-init="setTimeout(() => pageLoading = false, 10000)" x-show="pageLoading"
        x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-[#020617] text-white">

        <div class="relative flex flex-col items-center gap-8">
            <!-- Logo -->
            <div class="relative h-24 w-24">
                <div class="absolute inset-0 animate-ping rounded-full bg-indigo-500/20 duration-1000"></div>
                <img src="{{ asset('images/logo.png') }}"
                    class="relative h-full w-full object-contain drop-shadow-[0_0_25px_rgba(99,102,241,0.3)]"
                    alt="Loading">
            </div>

            <!-- Text -->
            <div class="text-center space-y-2">
                <h1
                    class="font-display text-3xl font-bold tracking-[0.2em] text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">
                    KULINO HOUSE
                </h1>
                <p class="text-[10px] text-slate-500 font-mono tracking-widest uppercase animate-pulse">Establishing
                    Secure Connection...</p>
            </div>

            <!-- Crypto Progress Bar -->
            <div
                class="w-64 h-1 bg-slate-800/50 rounded-full overflow-hidden relative backdrop-blur-sm border border-white/5">
                <div class="absolute inset-y-0 left-0 bg-gradient-to-r from-indigo-500 via-purple-500 to-cyan-500 h-full rounded-full"
                    style="width: 0%; animation: cryptoLoad 10s cubic-bezier(0.4, 0, 0.2, 1) forwards;">
                    <div class="absolute right-0 top-0 bottom-0 w-2 bg-white/50 blur-[2px]"></div>
                </div>
            </div>
        </div>
    </div>
    <style>
        @keyframes cryptoLoad {
            0% {
                width: 0%;
            }

            50% {
                width: 45%;
            }

            70% {
                width: 60%;
            }

            100% {
                width: 100%;
            }
        }

        @keyframes scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        .marquee-track {
            animation: scroll 20s linear infinite;
        }

        .marquee-track:hover {
            animation-play-state: paused;
        }

        .bg-grid-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
    @yield('content')

    <script src="{{ asset('js/alpine-app.js') }}"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic',
        });

        // Crypto Background Animation (Constellation Effect)
        (function() {
            const canvas = document.getElementById('crypto-bg');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];

            // Configuration
            const particleCount = window.innerWidth < 768 ? 30 : 60;
            const connectionDistance = 150;
            const mouseDistance = 200;

            let mouse = {
                x: null,
                y: null
            };

            window.addEventListener('mousemove', (e) => {
                mouse.x = e.x;
                mouse.y = e.y;
            });

            window.addEventListener('mouseleave', () => {
                mouse.x = null;
                mouse.y = null;
            });

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resize);
            resize();

            class Particle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.vx = (Math.random() - 0.5) * 0.5;
                    this.vy = (Math.random() - 0.5) * 0.5;
                    this.size = Math.random() * 2 + 1;
                    this.color = Math.random() > 0.5 ? '#6366f1' : '#a855f7'; // Indigo or Purple
                }

                update() {
                    this.x += this.vx;
                    this.y += this.vy;

                    // Bounce off edges
                    if (this.x < 0 || this.x > width) this.vx *= -1;
                    if (this.y < 0 || this.y > height) this.vy *= -1;

                    // Mouse interaction
                    if (mouse.x != null) {
                        let dx = mouse.x - this.x;
                        let dy = mouse.y - this.y;
                        let distance = Math.sqrt(dx * dx + dy * dy);
                        if (distance < mouseDistance) {
                            const forceDirectionX = dx / distance;
                            const forceDirectionY = dy / distance;
                            const force = (mouseDistance - distance) / mouseDistance;
                            const directionX = forceDirectionX * force * 0.6;
                            const directionY = forceDirectionY * force * 0.6;
                            this.vx += directionX;
                            this.vy += directionY;
                        }
                    }
                }

                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = this.color;
                    ctx.fill();
                }
            }

            function initParticles() {
                particles = [];
                for (let i = 0; i < particleCount; i++) {
                    particles.push(new Particle());
                }
            }
            initParticles();

            function animate() {
                ctx.clearRect(0, 0, width, height);

                for (let i = 0; i < particles.length; i++) {
                    particles[i].update();
                    particles[i].draw();

                    // Connect particles
                    for (let j = i; j < particles.length; j++) {
                        let dx = particles[i].x - particles[j].x;
                        let dy = particles[i].y - particles[j].y;
                        let distance = Math.sqrt(dx * dx + dy * dy);

                        if (distance < connectionDistance) {
                            ctx.beginPath();
                            ctx.strokeStyle = `rgba(139, 92, 246, ${1 - distance/connectionDistance})`; // Purple fade
                            ctx.lineWidth = 0.5;
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(animate);
            }
            animate();
        })();
    </script>
    @stack('scripts')
</body>

</html>
