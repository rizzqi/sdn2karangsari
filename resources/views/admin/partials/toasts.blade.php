@php
    $initialToasts = [];

    // Deteksi session('success')
    if (session('success')) {
        $msg = (string) session('success');
        $isDelete = (bool) preg_match('/hapus|delete/i', $msg);
        $isCreate = (bool) preg_match('/tambah|buat|import/i', $msg);
        $isUpdate = (bool) preg_match('/perbarui|ubah|update|simpan|verifikasi/i', $msg);
        $isLogin  = (bool) preg_match('/login|berhasil masuk|selamat datang/i', $msg);
        $isLogout = (bool) preg_match('/logout|berhasil keluar/i', $msg);

        $type = 'success';
        $title = 'Berhasil!';
        $badge = 'Sukses';
        $icon = 'fa-solid fa-circle-check';

        if ($isDelete) {
            $type = 'delete';
            $title = 'Berhasil Dihapus!';
            $badge = 'Hapus Data';
            $icon = 'fa-solid fa-trash-can';
        } elseif ($isCreate) {
            $type = 'create';
            $title = 'Berhasil Ditambahkan!';
            $badge = 'Tambah Data';
            $icon = 'fa-solid fa-circle-plus';
        } elseif ($isUpdate) {
            $type = 'update';
            $title = 'Berhasil Diperbarui!';
            $badge = 'Perbarui Data';
            $icon = 'fa-solid fa-pen-to-square';
        } elseif ($isLogin) {
            $type = 'login';
            $title = 'Berhasil Masuk!';
            $badge = 'Login Berhasil';
            $icon = 'fa-solid fa-right-to-bracket';
        } elseif ($isLogout) {
            $type = 'logout';
            $title = 'Berhasil Keluar!';
            $badge = 'Logout Berhasil';
            $icon = 'fa-solid fa-arrow-right-from-bracket';
        }

        $initialToasts[] = [
            'id' => 'toast-' . uniqid(),
            'type' => $type,
            'title' => $title,
            'badge' => $badge,
            'icon' => $icon,
            'message' => $msg,
            'duration' => 4500,
        ];
    }

    // Deteksi session('error')
    if (session('error')) {
        $initialToasts[] = [
            'id' => 'toast-' . uniqid(),
            'type' => 'error',
            'title' => 'Terjadi Kendala!',
            'badge' => 'Gagal',
            'icon' => 'fa-solid fa-circle-xmark',
            'message' => (string) session('error'),
            'duration' => 6000,
        ];
    }

    // Deteksi session('warning')
    if (session('warning')) {
        $initialToasts[] = [
            'id' => 'toast-' . uniqid(),
            'type' => 'warning',
            'title' => 'Pemberitahuan!',
            'badge' => 'Perhatian',
            'icon' => 'fa-solid fa-triangle-exclamation',
            'message' => (string) session('warning'),
            'duration' => 5000,
        ];
    }

    // Deteksi session('info')
    if (session('info')) {
        $initialToasts[] = [
            'id' => 'toast-' . uniqid(),
            'type' => 'info',
            'title' => 'Informasi!',
            'badge' => 'Info',
            'icon' => 'fa-solid fa-circle-info',
            'message' => (string) session('info'),
            'duration' => 4500,
        ];
    }

    // Deteksi session('status')
    if (session('status')) {
        $statusMsg = (string) session('status');
        $isLogout = (bool) preg_match('/logout|keluar/i', $statusMsg);
        $initialToasts[] = [
            'id' => 'toast-' . uniqid(),
            'type' => $isLogout ? 'logout' : 'info',
            'title' => $isLogout ? 'Berhasil Keluar!' : 'Status Sistem',
            'badge' => $isLogout ? 'Logout Berhasil' : 'Status',
            'icon' => $isLogout ? 'fa-solid fa-arrow-right-from-bracket' : 'fa-solid fa-bell',
            'message' => $statusMsg,
            'duration' => 4500,
        ];
    }
@endphp

<script>
    function adminToasts(initial) {
        return {
            toasts: initial || [],
            init() {
                // Siap menerima trigger baru dari browser event
            },
            add(data) {
                const id = 'toast-' + Date.now() + '-' + Math.random().toString(36).substr(2, 5);
                let type = data.type || 'info';
                let message = data.message || '';
                let title = data.title;
                let badge = data.badge;
                let icon = data.icon;
                
                // Auto detect tipe aksi jika tidak eksplisit
                if (type === 'success' || !type) {
                    if (/hapus|delete/i.test(message)) type = 'delete';
                    else if (/tambah|buat|import/i.test(message)) type = 'create';
                    else if (/perbarui|ubah|update|simpan|verifikasi/i.test(message)) type = 'update';
                    else if (/login|berhasil masuk|selamat datang/i.test(message)) type = 'login';
                    else if (/logout|berhasil keluar/i.test(message)) type = 'logout';
                }

                this.toasts.push({
                    id,
                    type,
                    title,
                    badge,
                    icon,
                    message,
                    duration: data.duration || 4500
                });
            },
            remove(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }
        };
    }

    function adminToastItem(toast, parent) {
        return {
            visible: true,
            progress: 100,
            interval: null,
            duration: toast.duration || 4500,
            start() {
                const step = 50;
                const stepPercent = (step / this.duration) * 100;
                this.interval = setInterval(() => {
                    this.progress = Math.max(0, this.progress - stepPercent);
                    if (this.progress <= 0) {
                        this.dismiss();
                    }
                }, step);
            },
            pause() {
                clearInterval(this.interval);
            },
            resume() {
                if (this.progress <= 0) return;
                const step = 50;
                const stepPercent = (step / this.duration) * 100;
                this.interval = setInterval(() => {
                    this.progress = Math.max(0, this.progress - stepPercent);
                    if (this.progress <= 0) {
                        this.dismiss();
                    }
                }, step);
            },
            dismiss() {
                clearInterval(this.interval);
                this.visible = false;
                setTimeout(() => {
                    parent.remove(toast.id);
                }, 280);
            },
            cardClasses(type) {
                switch (type) {
                    case 'delete':
                        return 'border-rose-200/90 shadow-rose-500/10 ring-1 ring-rose-500/10';
                    case 'create':
                        return 'border-emerald-200/90 shadow-emerald-500/10 ring-1 ring-emerald-500/10';
                    case 'update':
                        return 'border-sky-200/90 shadow-sky-500/10 ring-1 ring-sky-500/10';
                    case 'login':
                        return 'border-emerald-200/90 shadow-emerald-500/10 ring-1 ring-emerald-500/10';
                    case 'logout':
                        return 'border-sky-200/90 shadow-sky-500/10 ring-1 ring-sky-500/10';
                    case 'error':
                        return 'border-red-200/90 shadow-red-500/10 ring-1 ring-red-500/10';
                    case 'warning':
                        return 'border-amber-200/90 shadow-amber-500/10 ring-1 ring-amber-500/10';
                    default:
                        return 'border-slate-200/90 shadow-slate-900/10 ring-1 ring-slate-900/5';
                }
            },
            iconClasses(type) {
                switch (type) {
                    case 'delete':
                        return 'bg-gradient-to-br from-rose-500 to-red-600 shadow-rose-500/30 ring-rose-500/20';
                    case 'create':
                        return 'bg-gradient-to-br from-emerald-500 to-teal-600 shadow-emerald-500/30 ring-emerald-500/20';
                    case 'update':
                        return 'bg-gradient-to-br from-sky-500 to-blue-600 shadow-sky-500/30 ring-sky-500/20';
                    case 'login':
                        return 'bg-gradient-to-br from-emerald-500 to-teal-600 shadow-emerald-500/30 ring-emerald-500/20';
                    case 'logout':
                        return 'bg-gradient-to-br from-sky-500 to-indigo-600 shadow-sky-500/30 ring-sky-500/20';
                    case 'error':
                        return 'bg-gradient-to-br from-red-500 to-rose-600 shadow-red-500/30 ring-red-500/20';
                    case 'warning':
                        return 'bg-gradient-to-br from-amber-500 to-orange-500 shadow-amber-500/30 ring-amber-500/20';
                    default:
                        return 'bg-gradient-to-br from-indigo-500 to-blue-600 shadow-indigo-500/30 ring-indigo-500/20';
                }
            },
            badgeClasses(type) {
                switch (type) {
                    case 'delete':
                        return 'bg-rose-50 text-rose-700 border border-rose-200';
                    case 'create':
                        return 'bg-emerald-50 text-emerald-700 border border-emerald-200';
                    case 'update':
                        return 'bg-sky-50 text-sky-700 border border-sky-200';
                    case 'login':
                        return 'bg-emerald-50 text-emerald-700 border border-emerald-200';
                    case 'logout':
                        return 'bg-sky-50 text-sky-700 border border-sky-200';
                    case 'error':
                        return 'bg-red-50 text-red-700 border border-red-200';
                    case 'warning':
                        return 'bg-amber-50 text-amber-700 border border-amber-200';
                    default:
                        return 'bg-indigo-50 text-indigo-700 border border-indigo-200';
                }
            },
            barClasses(type) {
                switch (type) {
                    case 'delete':
                        return 'bg-gradient-to-r from-rose-500 to-red-600';
                    case 'create':
                        return 'bg-gradient-to-r from-emerald-500 to-teal-600';
                    case 'update':
                        return 'bg-gradient-to-r from-sky-500 to-blue-600';
                    case 'login':
                        return 'bg-gradient-to-r from-emerald-500 to-teal-600';
                    case 'logout':
                        return 'bg-gradient-to-r from-sky-500 to-indigo-600';
                    case 'error':
                        return 'bg-gradient-to-r from-red-500 to-rose-600';
                    case 'warning':
                        return 'bg-gradient-to-r from-amber-500 to-orange-500';
                    default:
                        return 'bg-gradient-to-r from-indigo-500 to-blue-600';
                }
            },
            defaultTitle(type) {
                switch (type) {
                    case 'delete': return 'Berhasil Dihapus!';
                    case 'create': return 'Berhasil Ditambahkan!';
                    case 'update': return 'Berhasil Diperbarui!';
                    case 'login': return 'Berhasil Masuk!';
                    case 'logout': return 'Berhasil Keluar!';
                    case 'error': return 'Terjadi Kesalahan!';
                    case 'warning': return 'Pemberitahuan!';
                    default: return 'Berhasil!';
                }
            },
            defaultBadge(type) {
                switch (type) {
                    case 'delete': return 'Hapus Data';
                    case 'create': return 'Tambah Data';
                    case 'update': return 'Perbarui Data';
                    case 'login': return 'Login Berhasil';
                    case 'logout': return 'Logout Berhasil';
                    case 'error': return 'Gagal';
                    case 'warning': return 'Perhatian';
                    default: return 'Sukses';
                }
            },
            defaultIcon(type) {
                switch (type) {
                    case 'delete': return 'fa-solid fa-trash-can';
                    case 'create': return 'fa-solid fa-circle-plus';
                    case 'update': return 'fa-solid fa-pen-to-square';
                    case 'login': return 'fa-solid fa-right-to-bracket';
                    case 'logout': return 'fa-solid fa-arrow-right-from-bracket';
                    case 'error': return 'fa-solid fa-circle-xmark';
                    case 'warning': return 'fa-solid fa-triangle-exclamation';
                    default: return 'fa-solid fa-circle-check';
                }
            }
        };
    }

    // Helper global untuk memanggil notifikasi floating dari JavaScript mana saja
    window.showToast = function(type, message, title = null, badge = null) {
        window.dispatchEvent(new CustomEvent('admin-toast', {
            detail: { type, message, title, badge }
        }));
    };
</script>

<!-- Floating Toast Notifications Container -->
<div 
    x-data="adminToasts({{ json_encode($initialToasts) }})" 
    x-init="init()"
    @admin-toast.window="add($event.detail)"
    aria-live="assertive" 
    class="fixed top-4 right-4 sm:top-6 sm:right-6 z-[999999] flex flex-col gap-3 pointer-events-none w-full max-w-[calc(100vw-2rem)] sm:max-w-[400px]">
    
    <template x-for="(toast, index) in toasts" :key="toast.id">
        <div 
            x-data="adminToastItem(toast, $data)"
            x-init="start()"
            x-show="visible"
            x-transition:enter="transition ease-out duration-350 transform"
            x-transition:enter-start="opacity-0 translate-y-3 sm:translate-y-0 sm:translate-x-12 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
            x-transition:leave="transition ease-in duration-250 transform"
            x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 sm:translate-x-12 scale-95"
            @mouseenter="pause()"
            @mouseleave="resume()"
            class="pointer-events-auto relative overflow-hidden bg-white/95 backdrop-blur-md rounded-2xl shadow-xl p-4 transition-all duration-300 hover:shadow-2xl"
            :class="cardClasses(toast.type)"
        >
            <div class="flex items-start gap-3.5">
                <!-- Icon badge -->
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 text-white text-base shadow-sm ring-4"
                     :class="iconClasses(toast.type)">
                    <i :class="toast.icon || defaultIcon(toast.type)"></i>
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0 pr-1">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                              :class="badgeClasses(toast.type)"
                              x-text="toast.badge || defaultBadge(toast.type)"></span>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 leading-snug" x-text="toast.title || defaultTitle(toast.type)"></h4>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed break-words font-normal" x-text="toast.message"></p>
                </div>

                <!-- Close Button -->
                <button 
                    type="button"
                    @click="dismiss()" 
                    class="text-slate-400 hover:text-slate-700 hover:bg-slate-100 w-7 h-7 rounded-lg flex items-center justify-center transition-colors flex-shrink-0 -mr-1 -mt-1"
                    title="Tutup Notifikasi">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Progress Bar -->
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-100/90 overflow-hidden">
                <div class="h-full transition-all duration-75 ease-linear rounded-r-full"
                     :class="barClasses(toast.type)"
                     :style="`width: ${progress}%`"></div>
            </div>
        </div>
    </template>
</div>
