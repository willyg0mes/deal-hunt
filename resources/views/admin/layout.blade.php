<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - DealHunt</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="admin-body bg-stone-950 text-stone-100">
    <div class="flex min-h-screen">
        <!-- Sidebar Desktop - Parte do layout normal -->
        <aside class="sidebar w-64 flex flex-col hidden lg:block h-screen overflow-y-auto shadow-2xl">
            <!-- Logo -->
            <div class="p-6 border-b border-rose-500/20">
                <div class="flex items-center">
                    <img src="{{ asset('images/brand/icon.png') }}" alt="" class="h-10 w-10 rounded-xl object-cover ring-1 ring-white/15 shadow-lg" width="40" height="40" />
                    <div class="ml-3">
                        <h1 class="text-xl font-bold text-white">Deal<span class="text-rose-300">Hunt</span></h1>
                        <p class="text-sm text-stone-400">Painel Admin</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            @include('admin.partials.nav', ['variant' => 'desktop'])
            
            <!-- User Info -->
            <div class="p-4 border-t border-rose-500/20 bg-stone-950/40">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-r from-rose-500 to-rose-700 rounded-full flex items-center justify-center text-white text-lg font-bold shadow-lg">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-stone-400 truncate">Administrador</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit" class="p-2 text-stone-400 hover:text-white hover:bg-rose-900/40 rounded-lg transition" title="Sair do painel">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Overlay (for mobile sidebar) -->
        <div id="admin-sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden transition-opacity duration-300"></div>

        <!-- Admin Mobile Sidebar (Fixed, off-canvas) -->
        <div id="admin-mobile-sidebar" class="fixed top-0 left-0 bottom-0 z-50 w-[85%] max-w-sm h-full min-h-screen shadow-2xl -translate-x-full transition-transform duration-300 ease-in-out lg:hidden rounded-r-2xl border-r border-rose-500/25 flex flex-col" style="transform: translateX(-100%); height: 100vh; max-height: 100vh;">
            <div class="p-4 sm:p-6 border-b border-rose-500/20 flex items-center justify-between flex-shrink-0">
                <div class="flex items-center">
                    <img src="{{ asset('images/brand/icon.png') }}" alt="" class="h-10 w-10 rounded-xl object-cover ring-1 ring-white/15" width="40" height="40" />
                    <div class="ml-3">
                        <h1 class="text-xl font-bold text-white">Deal<span class="text-rose-300">Hunt</span></h1>
                        <p class="text-sm text-stone-400">Painel Admin</p>
                    </div>
                </div>
                <button id="admin-sidebar-close" class="p-2 text-stone-400 hover:text-white hover:bg-rose-900/40 rounded-lg transition" type="button">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            @include('admin.partials.nav', ['variant' => 'mobile'])

            <div class="mt-auto p-4 border-t border-rose-500/20 bg-stone-950/40 flex-shrink-0 rounded-br-2xl">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-r from-rose-500 to-rose-700 rounded-full flex items-center justify-center text-white text-lg font-bold shadow-lg">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-stone-400 truncate">Administrador</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit" class="p-2 text-stone-400 hover:text-white hover:bg-rose-900/40 rounded-lg transition" title="Sair do painel">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content - Scrollable -->
        <main class="main-content flex-1 lg:ml-64 min-h-screen transition-all duration-300 relative z-10">
            <header class="admin-header sticky top-0 z-20">
                <div class="px-4 sm:px-6 py-3.5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <button id="admin-sidebar-toggle" type="button" class="lg:hidden flex p-2 text-stone-400 hover:text-white hover:bg-rose-900/40 rounded-lg transition" title="Abrir menu">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                            </button>
                            <div class="min-w-0">
                                <h1 class="text-lg sm:text-2xl font-bold text-white truncate">@yield('header', 'Dashboard')</h1>
                                <p class="text-xs sm:text-sm text-stone-400 mt-0.5 truncate">@yield('description', 'Painel de controle administrativo')</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="hidden lg:flex items-center gap-2 text-sm text-stone-400 bg-stone-950/50 border border-rose-500/15 px-3 py-2 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ now()->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="lg:hidden relative" x-data="{ open: false }">
                                <button @click="open = !open" type="button" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-rose-500">
                                    <div class="w-8 h-8 bg-gradient-to-r from-rose-500 to-rose-700 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                </button>
                                <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 mt-2 w-48 rounded-xl shadow-xl border border-rose-500/20 bg-stone-950 py-2 z-50">
                                    <div class="px-4 py-2 text-sm text-stone-300 border-b border-rose-500/15">
                                        <div class="font-medium text-white">{{ auth()->user()->name }}</div>
                                        <div class="text-xs text-stone-500">Administrador</div>
                                    </div>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-stone-300 hover:bg-rose-950/50">Meu perfil</a>
                                    <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-stone-300 hover:bg-rose-950/50">Voltar ao site</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-stone-300 hover:bg-rose-950/50">Sair</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="admin-page-pad p-4 sm:p-6">
                @if(session('success'))
                    <div class="admin-alert admin-alert-success mb-6">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="admin-alert admin-alert-error mb-6">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Fetch deals functionality with improved UX (legado — botões removidos da nav)
        const fetchDealsBtnLegacy = document.getElementById('fetch-deals-btn');
        if (!fetchDealsBtnLegacy) { /* nav sem botões manuais */ } else
        fetchDealsBtnLegacy.addEventListener('click', function() {
            const btn = this;
            const spinner = document.getElementById('loading-spinner');
            const originalText = btn.innerHTML;
            
            btn.disabled = true;
            spinner.classList.remove('hidden');
            btn.classList.add('bg-red-700', 'scale-95');
            
            fetch('/admin/fetch-deals', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ limit: 50 })
            })
            .then(response => {
                if (!response.ok && !response.headers.get('content-type')?.includes('application/json')) {
                    throw new Error('Resposta inválida do servidor. Tente recarregar a página.');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Show success toast
                    showToast('✅ ' + data.message, 'success');
                    
                    // Add success animation
                    btn.classList.add('bg-green-600');
                    setTimeout(() => {
                        btn.classList.remove('bg-green-600');
                    }, 2000);
                } else {
                    showToast('❌ Erro: ' + (data.message || 'Falha na busca'), 'error');
                }
            })
            .catch(error => {
                showToast('❌ Erro de conexão: ' + error.message, 'error');
            })
            .finally(() => {
                btn.disabled = false;
                spinner.classList.add('hidden');
                btn.classList.remove('bg-red-700', 'scale-95');
            });
        });

        // Buscar apenas jogos gratuitos permanentes (RAWG)
        function runFetchFreeGames(btn, spinnerId) {
            const spinner = document.getElementById(spinnerId);
            if (!btn || btn.disabled) return;
            btn.disabled = true;
            if (spinner) spinner.classList.remove('hidden');
            fetch('{{ route("admin.fetch-free-games") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ limit: 80 })
            })
            .then(response => {
                if (!response.ok && !response.headers.get('content-type')?.includes('application/json')) {
                    throw new Error('Resposta inválida do servidor.');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast('✅ ' + data.message, 'success');
                } else {
                    showToast('❌ ' + (data.message || 'Falha na busca'), 'error');
                }
            })
            .catch(err => showToast('❌ Erro: ' + err.message, 'error'))
            .finally(() => {
                btn.disabled = false;
                if (spinner) spinner.classList.add('hidden');
            });
        }
        const fetchFreeBtn = document.getElementById('fetch-free-games-btn');
        if (fetchFreeBtn) {
            fetchFreeBtn.addEventListener('click', function() { runFetchFreeGames(this, 'loading-spinner-free'); });
        }
        const fetchFreeBtnMobile = document.getElementById('fetch-free-games-btn-mobile');
        if (fetchFreeBtnMobile) {
            fetchFreeBtnMobile.addEventListener('click', function() { runFetchFreeGames(this, 'loading-spinner-free-mobile'); });
        }

        // Toast notification system
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-green-600' : type === 'error' ? 'bg-red-600' : 'bg-blue-600';
            
            toast.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-4 rounded-lg shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-out max-w-sm`;
            toast.innerHTML = `
                <div class="flex items-center">
                    <span class="mr-2">${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white/80 hover:text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
            }, 100);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.remove();
                    }
                }, 300);
            }, 5000);
        }
    </script>

    <!-- Admin Sidebar Control Script -->
    <script>
        // Admin sidebar toggle
        const adminSidebarToggle = document.getElementById('admin-sidebar-toggle');
        const adminSidebar = document.getElementById('admin-mobile-sidebar');
        const adminSidebarClose = document.getElementById('admin-sidebar-close');
        const adminSidebarOverlay = document.getElementById('admin-sidebar-overlay');

        function openAdminSidebar() {
            if (adminSidebar) {
                adminSidebar.style.transform = 'translateX(0)';
                adminSidebar.classList.remove('-translate-x-full');
            }
            if (adminSidebarOverlay) {
                adminSidebarOverlay.classList.remove('hidden');
            }
            document.body.style.overflow = 'hidden';
        }

        function closeAdminSidebar() {
            if (adminSidebar) {
                adminSidebar.style.transform = 'translateX(-100%)';
                adminSidebar.classList.add('-translate-x-full');
            }
            if (adminSidebarOverlay) {
                adminSidebarOverlay.classList.add('hidden');
            }
            document.body.style.overflow = '';
        }

        // Garantir que o sidebar esteja fechado ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            closeAdminSidebar();
        });

        if (adminSidebarToggle) {
            adminSidebarToggle.addEventListener('click', openAdminSidebar);
        }

        if (adminSidebarClose) {
            adminSidebarClose.addEventListener('click', closeAdminSidebar);
        }

        if (adminSidebarOverlay) {
            adminSidebarOverlay.addEventListener('click', closeAdminSidebar);
        }

        // Fetch deals functionality for mobile
        const fetchDealsBtnMobile = document.getElementById('fetch-deals-btn-mobile');
        if (fetchDealsBtnMobile) {
            fetchDealsBtnMobile.addEventListener('click', function() {
                const btn = this;
                const spinner = document.getElementById('loading-spinner-mobile');
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                spinner.classList.remove('hidden');
                btn.classList.add('bg-red-700', 'scale-95');
                
                fetch('/admin/fetch-deals', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ limit: 50 })
                })
                .then(response => {
                    if (!response.ok && !response.headers.get('content-type')?.includes('application/json')) {
                        throw new Error('Resposta inválida do servidor. Tente recarregar a página.');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast('✅ ' + data.message, 'success');
                        btn.classList.add('bg-green-600');
                        setTimeout(() => {
                            btn.classList.remove('bg-green-600');
                        }, 2000);
                    } else {
                        showToast('❌ Erro: ' + (data.message || 'Falha na busca'), 'error');
                    }
                })
                .catch(error => {
                    showToast('❌ Erro de conexão: ' + error.message, 'error');
                })
                .finally(() => {
                    btn.disabled = false;
                    spinner.classList.add('hidden');
                    btn.classList.remove('bg-red-700', 'scale-95');
                    closeAdminSidebar();
                });
            });
        }

        // Close sidebar when clicking on a link
        const adminSidebarLinks = adminSidebar?.querySelectorAll('a');
        if (adminSidebarLinks) {
            adminSidebarLinks.forEach(link => {
                link.addEventListener('click', () => {
                    closeAdminSidebar();
                });
            });
        }
    </script>

    <!-- Scripts adicionais das páginas -->
    @stack('scripts')
</body>
</html>
