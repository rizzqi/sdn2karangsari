@php
    $contentTabs = [
        [
            'label' => 'Berita Sekolah',
            'icon' => 'fa-newspaper',
            'route' => route('admin.articles.index'),
            'active' => request()->routeIs('admin.articles.*'),
            'count' => \App\Models\Article::count(),
        ],
        [
            'label' => 'Pengumuman',
            'icon' => 'fa-bullhorn',
            'route' => route('admin.announcements.index'),
            'active' => request()->routeIs('admin.announcements.*'),
            'count' => \App\Models\Announcement::count(),
        ],
        [
            'label' => 'Galeri Foto & Video',
            'icon' => 'fa-images',
            'route' => route('admin.galleries.index'),
            'active' => request()->routeIs('admin.galleries.*'),
            'count' => \App\Models\Gallery::count(),
        ],
        [
            'label' => 'Sarana & Fasilitas',
            'icon' => 'fa-building',
            'route' => route('admin.facilities.index'),
            'active' => request()->routeIs('admin.facilities.*'),
            'count' => \App\Models\Facility::count(),
        ],
    ];
@endphp

<div class="mb-6 bg-white rounded-2xl border border-slate-200/80 p-1.5 shadow-xs overflow-x-auto custom-scrollbar">
    <nav class="flex items-center gap-1.5 min-w-max" aria-label="Sub-menu Berita dan Informasi">
        @foreach($contentTabs as $tab)
            <a href="{{ $tab['route'] }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $tab['active'] ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <i class="fas {{ $tab['icon'] }} text-[11px] {{ $tab['active'] ? 'text-blue-100' : 'text-slate-400' }}"></i>
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold tabular-nums {{ $tab['active'] ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </nav>
</div>
