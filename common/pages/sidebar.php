<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hermon Baptist Church</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --brand-surface: #0f172a;
            --brand-accent: #1e293b;
            --brand-gold: #fbbf24;
            --brand-subtext: #94a3b8;
        }

        .bg-brand-surface {
            background-color: var(--brand-surface);
        }

        .bg-brand-accent {
            background-color: var(--brand-accent);
        }

        .text-brand-gold {
            color: var(--brand-gold);
        }

        .text-brand-subtext {
            color: var(--brand-subtext);
        }

        .border-brand-accent {
            border-color: rgba(148, 163, 184, 0.3);
        }

        .shadow-brand-gold {
            box-shadow: 0 10px 25px rgba(251, 191, 36, 0.2);
        }
    </style>
</head>

<body class="bg-slate-950 text-white">

    <!-- Mobile Overlay -->
    <div id="mobileOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden backdrop-blur-sm"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed top-0 left-0 z-50 h-full w-64 bg-brand-surface border-r border-brand-accent shadow-2xl transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0">
        <div class="flex flex-col h-full">

            <!-- Logo Area -->
            <div class="flex items-center gap-3 p-6 border-b border-brand-accent">
                <div class="p-2 bg-brand-accent rounded-lg">
                    <i data-lucide="church" class="w-6 h-6 text-brand-gold"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white leading-tight">Hermon</h1>
                    <p class="text-xs text-brand-gold font-medium tracking-wide">BAPTIST CHURCH</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="#" class="nav-item active flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group">
                    <i data-lucide="users" class="w-5 h-5 icon-subtext group-hover:text-white"></i>
                    <span>Members</span>
                </a>
                <a href="#" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group">
                    <i data-lucide="dollar-sign" class="w-5 h-5 icon-subtext group-hover:text-white"></i>
                    <span>Donations</span>
                </a>
                <a href="#" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group">
                    <i data-lucide="calendar" class="w-5 h-5 icon-subtext group-hover:text-white"></i>
                    <span>Events</span>
                </a>
                <a href="#" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group">
                    <i data-lucide="settings" class="w-5 h-5 icon-subtext group-hover:text-white"></i>
                    <span>Settings</span>
                </a>
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-brand-accent">
                <button class="w-full flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-xl transition-colors">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Sign Out</span>
                </button>
            </div>
        </div>
    </aside>

    <!-- Mobile Toggle Button (Top Left) -->
    <button id="mobileToggle" class="fixed top-4 left-4 z-50 lg:hidden bg-brand-accent p-3 rounded-lg shadow-lg hover:bg-brand-gold transition-colors">
        <i data-lucide="menu" class="w-6 h-6 text-white"></i>
    </button>

    <!-- Main Content Area (so you can see sidebar offset) -->

    <!-- Initialize Lucide Icons + Mobile Toggle Script -->
    <script>
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobileOverlay');
        const toggleBtn = document.getElementById('mobileToggle');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Active state handling (click to activate)
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');

                // Auto-close on mobile
                if (window.innerWidth < 1024) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            });
        });

        // Active class styling
        const style = document.createElement('style');
        style.innerHTML = `
      .nav-item { 
        color: var(--brand-subtext); 
      }
      .nav-item .icon-subtext { 
        color: var(--brand-subtext); 
        transition: color 0.2s;
      }
      .nav-item:hover { 
        background-color: rgba(30, 41, 59, 0.5); 
        color: white; 
      }
      .nav-item:hover .icon-subtext { 
        color: white; 
      }
      .nav-item.active {
        background-color: #fbbf24 !important;
        color: #0f172a !important;
        font-weight: 600;
        box-shadow: 0 10px 25px rgba(251, 191, 36, 0.2);
      }
      .nav-item.active i {
        color: #0f172a !important;
      }
    `;
        document.head.appendChild(style);
    </script>
</body>

</html>