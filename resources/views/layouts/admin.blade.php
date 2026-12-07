<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Portal Layanan & E-Tracking') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('image/icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/multiple-file-upload.js') }}?v={{ filemtime(public_path('js/multiple-file-upload.js')) }}" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <script>
        // Kunci state sidebar instan sebelum DOM dirender agar tidak ada layout shift saat pindah halaman.
        (function () {
            try {
                if (localStorage.getItem('sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('sidebar-is-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        body { font-family: 'Outfit', sans-serif; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Kunci lebar sidebar instan saat collapsed, tanpa menunggu JS */
        @media (min-width: 1024px) {
            body.sidebar-collapsed #adminSidebar {
                width: 5rem !important;
            }
        }

        /* Matikan semua transisi selama initial load agar tidak ada animasi shrink/flash */
        .preload *,
        .preload *::before,
        .preload *::after {
            -webkit-transition: none !important;
            -moz-transition: none !important;
            -ms-transition: none !important;
            -o-transition: none !important;
            transition: none !important;
        }

        /* Sidebar collapsible - hanya berlaku pada layar desktop (lg ke atas) */
        @media (min-width: 1024px) {
            body.sidebar-collapsed #adminSidebar .sidebar-label,
            body.sidebar-collapsed #adminSidebar .sidebar-sub,
            body.sidebar-collapsed #adminSidebar .sidebar-group-text,
            body.sidebar-collapsed #adminSidebar .sidebar-chevron,
            body.sidebar-collapsed #adminSidebar .menu-section-title,
            body.sidebar-collapsed #adminSidebar .logo-text,
            body.sidebar-collapsed #adminSidebar .logout-label {
                display: none !important;
            }

            body.sidebar-collapsed #adminSidebar .sidebar-link,
            body.sidebar-collapsed #adminSidebar #toggleTeknisDigital {
                justify-content: center !important;
                gap: 0 !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            body.sidebar-collapsed #adminSidebar .sidebar-icon {
                margin: 0 !important;
            }

            body.sidebar-collapsed #adminSidebar a,
            body.sidebar-collapsed #adminSidebar #toggleTeknisDigital {
                transform: none !important;
            }

            /* Grup akordeon: tampilkan submenu sebagai ikon terpusat saat tertutup */
            body.sidebar-collapsed #adminSidebar #submenuTeknisDigital {
                display: block !important;
                padding: 6px 0 10px;
            }

            body.sidebar-collapsed #adminSidebar #submenuTeknisDigital .sidebar-link {
                justify-content: center !important;
                gap: 0 !important;
            }

            /* Header logo: hanya tampilkan ikon, pusatkan */
            body.sidebar-collapsed #adminSidebar .sidebar-header {
                justify-content: center !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
        }
    </style>
</head>
<body class="preload bg-[#f4f7f6] text-gray-800 h-screen flex overflow-hidden selection:bg-cyan-300 selection:text-[#071E3D]">

    <script>
        // Sinkronkan state dari <html> ke <body> sebelum sidebar pertama kali dirender.
        if (document.documentElement.classList.contains('sidebar-is-collapsed')) {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>

    <div id="sidebarBackdrop" onclick="closeSidebar()" class="fixed inset-0 bg-[#071E3D]/60 backdrop-blur-sm z-30 hidden lg:hidden transition-opacity duration-300 opacity-0 pointer-events-none"></div>

    @include('admin.partials.sidebar')

    <main class="flex-1 flex flex-col h-full relative overflow-hidden transition-all duration-300 ease-in-out">
    
        @include('admin.partials.navbar')

        <div class="flex-1 overflow-y-auto p-8 space-y-6">
            @if(session('sukses'))
            <div id="flash-sukses" class="flex items-center justify-between gap-3 p-4 rounded-2xl border-2 border-emerald-200 bg-emerald-50 text-emerald-800 shadow-sm">
                <p class="text-[13px] font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i> {{ session('sukses') }}
                </p>
                <button type="button" onclick="document.getElementById('flash-sukses').remove()" class="text-emerald-500 hover:text-emerald-800 transition-colors cursor-pointer" aria-label="Tutup notifikasi">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div id="flash-error" class="flex items-center justify-between gap-3 p-4 rounded-2xl border-2 border-rose-200 bg-rose-50 text-rose-800 shadow-sm">
                <p class="text-[13px] font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </p>
                <button type="button" onclick="document.getElementById('flash-error').remove()" class="text-rose-500 hover:text-rose-800 transition-colors cursor-pointer" aria-label="Tutup notifikasi">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            @endif
            @if($errors->any())
            <div class="p-4 rounded-2xl border-2 border-rose-200 bg-rose-50 text-rose-800 shadow-sm" role="alert">
                <p class="text-[13px] font-bold mb-1">Data belum dapat disimpan. Periksa kembali:</p>
                <ul class="text-[13px] list-disc list-inside">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </div>

    </main>

    <div id="modal-logout" class="fixed inset-0 z-50 hidden items-center justify-center">
        <div onclick="tutupModalLogout()" class="absolute inset-0 bg-[#071E3D]/60 backdrop-blur-sm transition-opacity"></div>
        <div class="relative bg-white rounded-2xl p-6 shadow-2xl w-full max-w-sm mx-4 z-10">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </div>
                <h3 class="text-[16px] font-extrabold text-[#071E3D] mb-1">Konfirmasi Keluar</h3>
                <p class="text-[13px] text-gray-500 font-medium mb-6">Apakah Anda yakin ingin mengakhiri sesi admin saat ini?</p>
                <div class="flex gap-3 w-full">
                    <button onclick="tutupModalLogout()" class="flex-1 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-[13px] transition-colors cursor-pointer">Batal</button>
                    <button onclick="document.getElementById('form-logout').submit()" class="flex-1 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-[13px] transition-colors cursor-pointer">Ya, Keluar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        function isDesktopSidebar() {
            return window.innerWidth >= 1024;
        }

        function setSidebarCollapsed(collapsed, persist) {
            document.body.classList.toggle('sidebar-collapsed', collapsed);
            document.documentElement.classList.toggle('sidebar-is-collapsed', collapsed);
            sidebar.classList.toggle('lg:w-20', collapsed);
            sidebar.classList.toggle('lg:w-64', !collapsed);
            if (persist) {
                try { localStorage.setItem('sidebar_collapsed', collapsed ? 'true' : 'false'); } catch (e) {}
            }
        }

        function toggleSidebar() {
            if (isDesktopSidebar()) {
                setSidebarCollapsed(!document.body.classList.contains('sidebar-collapsed'), true);
            } else {
                const isOpen = sidebar.classList.contains('translate-x-0') || sidebar.classList.contains('lg:translate-x-0');
                if (isOpen) { closeSidebar(); } else { openSidebar(); }
            }
        }

        function openSidebar() {
            if (isDesktopSidebar()) return;
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            backdrop.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            if (isDesktopSidebar()) return;
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            backdrop.classList.remove('opacity-100');
            setTimeout(() => { backdrop.classList.add('hidden'); }, 300);
            document.body.style.overflow = '';
        }

        (function () {
            // State diambil langsung dari localStorage (selaras dengan script <head>),
            // bukan default 'true' lalu di-override — mencegah flash/glitch saat pindah halaman.
            let collapsed = document.documentElement.classList.contains('sidebar-is-collapsed');
            if (!collapsed) {
                try { collapsed = localStorage.getItem('sidebar_collapsed') === 'true'; } catch (e) {}
            }
            setSidebarCollapsed(collapsed, false);

            // Aktifkan kembali transisi setelah halaman selesai diload.
            window.addEventListener('load', function () {
                document.body.classList.remove('preload');
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    document.body.style.overflow = '';
                    backdrop.classList.add('hidden', 'opacity-0', 'pointer-events-none');
                }
            });
        })();

        (function () {
            let sidebarTooltip = null;

            function showSidebarTooltip(el) {
                if (!document.body.classList.contains('sidebar-collapsed') || window.innerWidth < 1024) return;
                const txt = el.getAttribute('data-tooltip');
                if (!txt) return;
                hideSidebarTooltip();
                sidebarTooltip = document.createElement('span');
                sidebarTooltip.className = 'fixed z-[60] px-3 py-1.5 rounded-lg bg-[#16324F] text-white text-[12px] font-bold shadow-xl whitespace-nowrap pointer-events-none border border-white/10';
                sidebarTooltip.textContent = txt;
                document.body.appendChild(sidebarTooltip);
                const r = el.getBoundingClientRect();
                let left = r.right + 12;
                const maxLeft = window.innerWidth - sidebarTooltip.offsetWidth - 12;
                if (left > maxLeft) left = r.left - sidebarTooltip.offsetWidth - 12;
                sidebarTooltip.style.left = left + 'px';
                sidebarTooltip.style.top = (r.top + r.height / 2 - sidebarTooltip.offsetHeight / 2) + 'px';
            }

            function hideSidebarTooltip() {
                if (sidebarTooltip) {
                    sidebarTooltip.remove();
                    sidebarTooltip = null;
                }
            }

            document.addEventListener('mouseover', (e) => {
                const link = e.target.closest('#adminSidebar [data-tooltip]');
                if (link) showSidebarTooltip(link);
            });

            document.addEventListener('mouseout', (e) => {
                if (e.target.closest('#adminSidebar [data-tooltip]')) hideSidebarTooltip();
            });
        })();

        function copyTiket(tiket) {
            navigator.clipboard.writeText(tiket).then(() => {
                const toast = document.createElement('div');
                toast.className = 'fixed bottom-6 right-6 z-50 px-4 py-2.5 bg-[#071E3D] text-white text-[12px] font-bold rounded-xl shadow-lg transition-opacity';
                toast.innerHTML = '<i class="fa-solid fa-check mr-1.5 text-emerald-400"></i>Nomor tiket disalin';
                document.body.appendChild(toast);
                setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 1500);
            });
        }

        function bukaModalLogout() {
            const m = document.getElementById('modal-logout');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function tutupModalLogout() {
            const m = document.getElementById('modal-logout');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const m = document.getElementById('modal-logout');
                if (!m.classList.contains('hidden')) { tutupModalLogout(); }
            }
        });

        (function () {
            var _chatPollTimer = null;

            window.stopChatPolling = function () {
                if (_chatPollTimer) {
                    clearInterval(_chatPollTimer);
                    _chatPollTimer = null;
                }
            };

            function isAnyChatModalOpen() {
                var modals = document.querySelectorAll('[id^="modal-"]:not(#modal-logout):not(#modal-create)');
                for (var i = 0; i < modals.length; i++) {
                    if (!modals[i].classList.contains('hidden')) return true;
                }
                return false;
            }

            function getChatUrl(id) {
                return '{{ url("/admin/pengajuan") }}/' + id + '/chat';
            }

            function pollVisibleModals() {
                if (!isAnyChatModalOpen()) return;

                document.querySelectorAll('[id^="modal-"]:not(#modal-logout):not(#modal-create)').forEach(function (modal) {
                    if (modal.classList.contains('hidden')) return;
                    var id = modal.id.replace('modal-', '');
                    var chatBox = modal.querySelector('[id^="admin-chat-box-"]');
                    if (!chatBox) return;
                    var currentCount = chatBox.querySelectorAll('.flex.flex-col:not(.chat-empty-state)').length;

                    fetch(getChatUrl(id), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.status !== 'success') return;
                        var pesan = data.pesan || [];
                        if (pesan.length <= currentCount) return;

                        var newMessages = pesan.slice(currentCount);
                        if (newMessages.length) {
                            var emptyState = chatBox.querySelector('.chat-empty-state');
                            if (emptyState) emptyState.remove();
                        }
                        newMessages.forEach(function (msg) {
                            var isUser = msg.role === 'user';
                            var wrapper = document.createElement('div');
                            wrapper.className = 'flex flex-col ' + (isUser ? 'items-start' : 'items-end');

                            var bubble = document.createElement('div');
                            bubble.className = 'max-w-[85%] px-3 py-1.5 rounded-xl text-[11.5px] ' +
                                (isUser ? 'bg-white border border-slate-200 text-[#101828] rounded-bl-none shadow-sm' : 'bg-[#16324F] text-white rounded-br-none');

                            var sender = document.createElement('p');
                            sender.className = 'font-bold text-[9.5px] opacity-80 mb-0.5';
                            sender.textContent = msg.pengirim || '';

                            var isi = document.createElement('p');
                            isi.className = 'leading-relaxed';
                            isi.textContent = msg.isi || '';

                            bubble.append(sender, isi);

                            var waktu = document.createElement('span');
                            waktu.className = 'text-[9px] text-[#667085] mt-0.5';
                            waktu.textContent = msg.waktu || '';

                            wrapper.append(bubble, waktu);
                            chatBox.appendChild(wrapper);
                        });

                        chatBox.scrollTop = chatBox.scrollHeight;
                    })
                    .catch(function () {});
                });
            }

            _chatPollTimer = setInterval(pollVisibleModals, 6000);

            document.addEventListener('submit', function () {
                window.stopChatPolling();
            }, true);
        })();

        (function () {
            var _ajaxAbort = null;
            var _debounceTimer = null;

            function buildUrl(form, page) {
                var url = new URL(form.action, window.location.origin);
                var fd = new FormData(form);
                var entries = fd.entries();
                var pair = entries.next();
                while (!pair.done) {
                    if (pair.value[1]) {
                        url.searchParams.set(pair.value[0], pair.value[1]);
                    }
                    pair = entries.next();
                }
                if (page) {
                    url.searchParams.set('page', page);
                }
                return url.toString();
            }

            function fetchTable(form, page) {
                if (_ajaxAbort) {
                    _ajaxAbort.abort();
                }
                _ajaxAbort = new AbortController();

                var card = form.closest('[data-ajax-table]');
                if (!card) return;

                var tbody = card.querySelector('#admin-tbody');
                if (tbody) {
                    tbody.style.opacity = '0.5';
                    tbody.style.transition = 'opacity 0.15s ease';
                }

                var url = buildUrl(form, page);

                fetch(url, {
                    signal: _ajaxAbort.signal,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json, text/html, */*'
                    }
                })
                .then(function (r) {
                    if (!r.ok) throw new Error(r.statusText);
                    return r.json();
                })
                .then(function (data) {
                    if (!data.html) return;
                    var doc = new DOMParser().parseFromString(data.html, 'text/html');
                    var newCard = doc.querySelector('[data-ajax-table]');
                    if (newCard) {
                        card.outerHTML = newCard.outerHTML;
                    }
                })
                .catch(function (e) {
                    if (e.name !== 'AbortError') {
                        if (tbody) {
                            tbody.style.opacity = '1';
                        }
                    }
                });
            }

            document.addEventListener('input', function (e) {
                if (!e.target.matches('[data-ajax-table] input[name="search"]')) return;
                clearTimeout(_debounceTimer);
                var input = e.target;
                _debounceTimer = setTimeout(function () {
                    var form = input.closest('form');
                    if (form) fetchTable(form);
                }, 400);
            }, { passive: true });

            document.addEventListener('submit', function (e) {
                if (!e.target.closest('[data-ajax-table]')) return;
                if (e.target.hasAttribute('data-no-ajax') || e.target.closest('[data-no-ajax]')) return;
                e.preventDefault();
                e.stopPropagation();
                fetchTable(e.target);
            }, true);

            document.addEventListener('click', function (e) {
                var link = e.target.closest('[data-ajax-table] #admin-pagination a');
                if (!link) return;
                e.preventDefault();
                e.stopPropagation();
                var href = link.getAttribute('href');
                if (!href) return;
                var urlObj = new URL(href, window.location.origin);
                var page = urlObj.searchParams.get('page');
                var form = document.querySelector('[data-ajax-table] form');
                if (form) fetchTable(form, page);
            }, true);
        })();

        function handleAsnSelected(inputElem, prefix) {
            var hidden = document.getElementById('user_id_hidden_' + prefix);
            if (!hidden) return;
            var val = inputElem.value.trim();
            if (!val) { hidden.value = ''; return; }
            var datalist = document.getElementById('list-asn-' + prefix);
            if (!datalist) return;
            var matched = null;
            var opts = datalist.options;
            for (var i = 0; i < opts.length; i++) {
                if (opts[i].value === val) { matched = opts[i]; break; }
            }
            if (!matched) { hidden.value = ''; return; }
            hidden.value = matched.getAttribute('data-id') || '';
            var modal = inputElem.closest('[id^="modal-"]');
            if (!modal) return;
            var fields = { nama: 'data-name', nip: 'data-nip', instansi: 'data-instansi', no_hp: 'data-hp', email: 'data-email', email_dinas: 'data-email', jabatan: 'data-jabatan' };
            Object.keys(fields).forEach(function (key) {
                var el = modal.querySelector('[name="data_pengajuan[' + key + ']"]');
                if (el && matched.getAttribute(fields[key])) el.value = matched.getAttribute(fields[key]);
            });
        }

        function toggleHasilUpload(select, id) {
            var box = document.getElementById('hasil-upload-' + id);
            if (!box) return;
            box.classList.toggle('hidden', select.value !== 'Selesai');
        }

        function toggleNipKetat(cb, prefix) {
            var val = document.getElementById('nip-ketat-val-' + prefix);
            var nip = document.getElementById('nip-field-' + prefix);
            if (!val || !nip) return;
            val.value = cb.checked ? '1' : '0';
            nip.required = cb.checked;
            nip.maxLength = 18;
            nip.placeholder = cb.checked ? 'Masukkan NIP 18 digit...' : 'Masukkan NIP (opsional, maksimal 18 digit)...';
        }
    </script>
</body>
</html>