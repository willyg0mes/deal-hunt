<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.LARAVEL_DEBUG = @json(config('app.debug'));
        (function () {
            try {
                var saved = localStorage.getItem('darkMode');
                var dark = saved === null ? true : saved === 'true';
                document.documentElement.classList.toggle('dark', dark);
            } catch (e) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @php
        $seoTitle = trim($__env->yieldContent('title')) ?: config('app.name', 'DealHunt');
        $seoDescription = trim($__env->yieldContent('meta_description'))
            ?: 'Ofertas de jogos em tempo real — Steam, Epic e mais lojas. Wishlist e alertas no DealHunt.';
        $seoCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
        $seoImage = trim($__env->yieldContent('og_image')) ?: asset('images/brand/og.png');
        $seoRobots = trim($__env->yieldContent('meta_robots')) ?: 'index,follow';
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($seoDescription), 160) }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    @include('partials.brand-head')
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ config('app.name', 'DealHunt') }}">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($seoDescription), 160) }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($seoDescription), 160) }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet" />
    <!-- Toastify CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <style>
        body { padding-top: 64px; }
        .notification-toast {
            background: linear-gradient(135deg, #be123c 0%, #e11d48 100%);
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 8px 32px rgba(0,0,0,0.28);
            max-width: 320px;
            min-width: 260px;
            border-radius: 0.75rem;
            pointer-events: auto;
            transform: translateX(100%);
            transition: transform 0.25s cubic-bezier(0.16,1,0.3,1), opacity 0.25s ease;
            overflow: hidden;
        }
        .notification-toast.show { transform: translateX(0); }
        .notification-toast.hide { transform: translateX(100%); opacity: 0; }
        #toast-container {
            position: fixed;
            bottom: 1.25rem;
            right: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            z-index: 9999;
            pointer-events: none;
            max-height: 90vh;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="dh-shell font-sans">
    <div class="relative flex min-h-screen flex-col overflow-x-hidden">
        @include('layouts.navigation')
        <main class="flex-1 overflow-x-hidden">
            @yield('content')
        </main>
    </div>

    <!-- Toastify JS -->
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <!-- Notification Sound -->
    <script src="{{ asset('js/notification-sound.js') }}"></script>

    @auth
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.LARAVEL_DEBUG) console.log('🔔 Inicializando sistema de notificações para usuário {{ auth()->id() }}...');
            
            // Sistema de controle de silenciamento
            let isSilenced = false;
            let silenceUntil = null;
            
            // Verificar se está silenciado
            const checkSilence = () => {
                const silenceData = localStorage.getItem('notificationSilence');
                if (silenceData) {
                    const data = JSON.parse(silenceData);
                    if (Date.now() < data.until) {
                        isSilenced = true;
                        silenceUntil = data.until;
                        return true;
                    } else {
                        localStorage.removeItem('notificationSilence');
                        isSilenced = false;
                        silenceUntil = null;
                    }
                }
                return false;
            };
            
            // Silenciar por tempo específico
            const silenceNotifications = (minutes) => {
                const until = Date.now() + (minutes * 60 * 1000);
                localStorage.setItem('notificationSilence', JSON.stringify({ until }));
                isSilenced = true;
                silenceUntil = until;
                if (window.LARAVEL_DEBUG) console.log(`Notificações silenciadas por ${minutes} minutos`);
            };
            
            // Criar ou obter o container de toasts
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.className = 'fixed bottom-5 right-5 flex flex-col gap-3 z-[9999] pointer-events-none max-w-xs sm:max-w-sm overflow-hidden';
                toastContainer.style.maxHeight = '80vh'; // Limita altura máxima
                toastContainer.style.overflowY = 'visible'; // Evita scroll interno
                document.body.appendChild(toastContainer);
            }
            
            // Controle de notificações já exibidas (persistente durante a sessão)
            const sessionKey = 'shownNotifications_{{ auth()->id() }}';
            let shownToastIds = new Set();
            
            // Recuperar IDs já mostrados nesta sessão
            try {
                const stored = sessionStorage.getItem(sessionKey);
                if (stored) {
                    shownToastIds = new Set(JSON.parse(stored));
                }
            } catch (e) {
                console.warn('Erro ao recuperar notificações da sessão:', e);
            }
            
            // Salvar IDs no sessionStorage
            function saveShownIds() {
                try {
                    sessionStorage.setItem(sessionKey, JSON.stringify([...shownToastIds]));
                } catch (e) {
                    console.warn('Erro ao salvar notificações na sessão:', e);
                }
            }

            // Tocar som de notificação
            function playNotificationSound() {
                if (isSilenced) return;
                
                // Primeiro tentar Web Audio API para garantir que funcione
                try {
                    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);
                    
                    // Som de notificação discreto
                    oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                    oscillator.type = 'sine';
                    
                    // Envelope de volume para som suave
                    gainNode.gain.setValueAtTime(0, audioContext.currentTime);
                    gainNode.gain.linearRampToValueAtTime(0.1, audioContext.currentTime + 0.01);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
                    
                    oscillator.start(audioContext.currentTime);
                    oscillator.stop(audioContext.currentTime + 0.2);
                    
                    if (window.LARAVEL_DEBUG) console.log('🔊 Som de notificação reproduzido via Web Audio API');
                } catch (err) {
                    // Fallback para arquivo MP3
                    try {
                        const audio = new Audio('/sounds/notify.mp3');
                        audio.volume = 0.3;
                        audio.play().then(() => {
                            if (window.LARAVEL_DEBUG) console.log('🔊 Som de notificação reproduzido via MP3');
                        }).catch(() => {
                            if (window.LARAVEL_DEBUG) console.log('⚠️ Não foi possível reproduzir o som');
                        });
                    } catch (audioErr) {
                        if (window.LARAVEL_DEBUG) console.log('⚠️ Nenhum método de áudio funcionou');
                    }
                }
            }

            function showToast(notification) {
                // Verificar se já foi mostrada nesta sessão
                if (shownToastIds.has(notification.id)) {
                    if (window.LARAVEL_DEBUG) console.log('Notificação já exibida nesta sessão:', notification.id);
                    return;
                }
                
                // Verificar se está silenciado
                if (checkSilence()) {
                    if (window.LARAVEL_DEBUG) console.log('Notificações silenciadas até:', new Date(silenceUntil));
                    return;
                }
                
                // Adicionar ao controle de exibidas
                shownToastIds.add(notification.id);
                saveShownIds();

                const toast = document.createElement('div');
                toast.className = 'notification-toast text-white px-4 py-3 rounded-xl shadow-lg cursor-pointer hover:scale-105 transition-all duration-200 pointer-events-auto';
                
                // Garantir que não há overflow
                toast.style.overflow = 'hidden';
                toast.style.boxSizing = 'border-box';
                toast.style.maxWidth = '320px';
                toast.style.minWidth = '280px';
                
                const closeToast = () => {
                    if (toast.parentElement) {
                        toast.classList.add('hide');
                        setTimeout(() => {
                            if (toast.parentElement) {
                                toast.remove();
                            }
                        }, 300);
                    }
                };

                toast.innerHTML = `
                    <div class="flex items-start justify-between gap-3" style="overflow: hidden;">
                        <div class="flex-1" style="overflow: hidden;">
                            <p class="text-sm font-medium break-words" style="word-wrap: break-word; overflow-wrap: break-word;">${notification.message}</p>
                            ${notification.game ? `<p class="text-xs text-red-200 mt-1 break-words" style="word-wrap: break-word;">${notification.game.title}</p>` : ''}
                        </div>
                        <div class="flex gap-1 ml-2">
                            <button type="button" class="notification-btn silence-btn text-red-200 hover:text-white text-xs px-2 py-1 bg-red-700/30 hover:bg-red-600/50 rounded" title="Silenciar por 1h">
                                🔕
                            </button>
                            <button type="button" class="notification-btn close-btn text-red-200 hover:text-white text-lg leading-none w-6 h-6 flex items-center justify-center hover:bg-red-600/30 rounded">×</button>
                        </div>
                    </div>
                `;

                // Eventos dos botões
                const closeButton = toast.querySelector('.close-btn');
                const silenceButton = toast.querySelector('.silence-btn');
                
                closeButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    closeToast();
                });
                
                silenceButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    silenceNotifications(60); // 1 hora
                    closeToast();
                    
                    // Mostrar feedback visual
                    const feedbackToast = document.createElement('div');
                    feedbackToast.className = 'notification-toast text-white px-4 py-2 rounded-xl shadow-lg pointer-events-auto bg-gray-700';
                    feedbackToast.innerHTML = '<p class="text-sm">🔕 Notificações silenciadas por 1 hora</p>';
                    toastContainer.appendChild(feedbackToast);
                    
                    setTimeout(() => {
                        feedbackToast.classList.add('show');
                    }, 50);
                    
                    setTimeout(() => {
                        feedbackToast.classList.add('hide');
                        setTimeout(() => feedbackToast.remove(), 300);
                    }, 3000);
                });

                // Adicionar ao container
                toastContainer.appendChild(toast);
                
                // Animação de entrada
                setTimeout(() => {
                    toast.classList.add('show');
                }, 50);

                // Auto remove after 8 seconds (aumentado para dar tempo de ler)
                const autoCloseTimeout = setTimeout(closeToast, 8000);

                // Mark as read when clicked (exceto nos botões)
                toast.addEventListener('click', function(e) {
                    if (!e.target.closest('.notification-btn')) {
                        if (notification.id) {
                            fetch(`/api/notifications/${notification.id}/mark-as-read`, {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            }).catch(err => console.warn('Erro ao marcar como lida:', err));
                        }
                        clearTimeout(autoCloseTimeout);
                        closeToast();
                    }
                });
                
                // Tocar som
                playNotificationSound();
                
                if (window.LARAVEL_DEBUG) console.log('✅ Nova notificação exibida:', notification.message);
            }

            // Configurar Laravel Echo para notificações em tempo real
            let isEchoConnected = false;
            let lastNotificationCheck = Date.now();
            
            // Tentativa de configurar Echo/WebSocket
            if (window.Echo) {
                if (window.LARAVEL_DEBUG) console.log('🔌 Tentando conectar Echo...');
                
                try {
                    const channel = window.Echo.private(`user.{{ auth()->id() }}`);
                    
                    channel.listen('.notification.new', (e) => {
                        if (window.LARAVEL_DEBUG) console.log('📨 Nova notificação via WebSocket:', e);
                        // O som será tocado automaticamente dentro de showToast()
                        showToast(e);
                        updateNotificationDropdown();
                    });
                    
                    // Verificar conexão (com checagem segura para evitar erro se Echo/socket não existir)
                    setTimeout(() => {
                        if (window.Echo?.connector?.socket?.connected) {
                            isEchoConnected = true;
                            if (window.LARAVEL_DEBUG) console.log('✅ Echo conectado com sucesso!');
                        } else {
                            if (window.LARAVEL_DEBUG) console.log('⚠️ Echo não conectou, usando polling');
                        }
                    }, 2000);
                    
                } catch (error) {
                    if (window.LARAVEL_DEBUG) console.log('❌ Erro no Echo, usando polling:', error);
                }
            } else {
                if (window.LARAVEL_DEBUG) console.log('⚠️ Echo não disponível, usando polling');
            }
            
            // Sistema de polling agressivo como principal método
            if (window.LARAVEL_DEBUG) console.log('🔄 Iniciando sistema de polling para notificações...');
            
            let pollingInterval;
            
            function startPolling() {
                // Polling a cada 5 segundos (mais razoável)
                pollingInterval = setInterval(() => {
                    if (!checkSilence()) {
                        checkNotifications();
                    }
                }, 5000);
                
                // Verificação imediata
                checkNotifications();
            }
            
            function stopPolling() {
                if (pollingInterval) {
                    clearInterval(pollingInterval);
                }
            }
            
            // Função para verificar notificações com melhor controle
            function checkNotifications() {
                const now = Date.now();
                
                // Não fazer polling se estiver silenciado
                if (checkSilence()) {
                    if (window.LARAVEL_DEBUG) console.log('🔕 Polling pausado - notificações silenciadas');
                    return;
                }
                
                // Evitar muitas requisições simultâneas
                if (now - lastNotificationCheck < 2000) {
                    return;
                }
                
                lastNotificationCheck = now;
                if (window.LARAVEL_DEBUG) console.log('🔍 Verificando novas notificações...');
                
                fetch('/notifications/check-new-web', {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.hasNew && data.notifications) {
                        if (window.LARAVEL_DEBUG) console.log('🎉 Novas notificações encontradas:', data.notifications.length);
                        
                        data.notifications.forEach(notification => {
                            if (window.LARAVEL_DEBUG) console.log('📨 Mostrando notificação:', notification);
                            // O som será tocado automaticamente dentro de showToast()
                            showToast(notification);
                        });
                    } else if (data.success && !data.hasNew) {
                        if (window.LARAVEL_DEBUG) console.log('👍 Nenhuma nova notificação');
                    }
                })
                .catch(error => {
                    console.error('❌ Erro ao verificar notificações:', error);
                });
            }
            
            // Verificação inicial e início do polling
            if (window.LARAVEL_DEBUG) console.log('🚀 Iniciando sistema de notificações...');
            checkNotifications();
            startPolling();
            
            // Funções globais para controle
            window.silenceNotifications = silenceNotifications;
            window.unsilenceNotifications = () => {
                localStorage.removeItem('notificationSilence');
                isSilenced = false;
                silenceUntil = null;
                if (window.LARAVEL_DEBUG) console.log('Notificações reativadas');
            };
            window.checkNotifications = checkNotifications;
            window.showToast = showToast; // Tornar showToast globalmente acessível
            window.playNotificationSound = playNotificationSound; // Tornar função de som acessível
        });

        
        // Função global para limpar todas as notificações (para debug)
        window.clearAllNotifications = function() {
            const container = document.getElementById('toast-container');
            if (container) {
                container.innerHTML = '';
            }
            const allToasts = document.querySelectorAll('.notification-toast, .toastify');
            allToasts.forEach(toast => toast.remove());
            if (window.LARAVEL_DEBUG) console.log('Todas as notificações foram removidas');
        };
        
        // Função para resetar o controle de notificações (para debug)
        window.resetNotificationControl = function() {
            const sessionKey = 'shownNotifications_{{ auth()->id() }}';
            sessionStorage.removeItem(sessionKey);
            if (window.LARAVEL_DEBUG) console.log('Controle de notificações resetado - notificações poderão aparecer novamente');
        };
    </script>
    @endauth
    
    <div id="loginModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex min-h-screen items-center justify-center px-4 py-8">
            <div class="fixed inset-0 bg-black/60" onclick="closeLoginModal()"></div>
            <div class="dh-panel relative z-10 w-full max-w-md p-5 sm:p-6">
                <h3 class="text-lg font-bold" style="color: var(--dh-text)">Login necessário</h3>
                <p class="mt-2 text-sm" style="color: var(--dh-text-muted)">
                    Entre na sua conta para usar wishlist e alertas. Criar conta é grátis.
                </p>
                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" onclick="closeLoginModal()" class="dh-btn-ghost">Cancelar</button>
                    <a href="{{ route('register') }}" class="dh-btn-ghost text-center">Criar conta</a>
                    <a href="{{ route('login') }}" class="dh-btn-primary text-center">Entrar</a>
                </div>
            </div>
        </div>
    </div>
    
    {{-- JavaScript para modal de login --}}
    <script>
        function showLoginPrompt() {
            document.getElementById('loginModal').classList.remove('hidden');
        }
        
        function closeLoginModal() {
            document.getElementById('loginModal').classList.add('hidden');
        }
        
        // Fechar modal ao pressionar Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLoginModal();
            }
        });
    </script>
    
    {{-- Wishlist AJAX --}}
    <script src="{{ asset('js/wishlist-ajax.js') }}"></script>
    <script src="{{ asset('js/pwa-install.js') }}" defer></script>
</body>
</html>