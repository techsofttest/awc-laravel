<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AWC Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        awc: {
                            dark: '#25282A',
                            orange: '#E46A2A',
                            orangeHover: '#C95720',
                            sand: '#F4F2ED',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F4F2ED] text-[#25282A] antialiased">
<div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#25282A] text-white flex flex-col shrink-0">
        <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
            <div>
                <span class="text-xl font-bold tracking-tight text-white">AWC <span class="text-[#E46A2A]">CMS</span></span>
                <p class="text-[11px] text-gray-400 mt-0.5">Frontend & API Admin</p>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-md transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Dashboard</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[10px] font-semibold uppercase tracking-wider text-gray-400">CMS & Contact</div>
            <a href="{{ route('admin.banners.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.banners.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Home Banner</span>
            </a>
            <a href="{{ route('admin.why-awc.edit') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.why-awc.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Why AWC</span>
            </a>
            <a href="{{ route('admin.cms.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.cms.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>CMS Sections</span>
            </a>
            <a href="{{ route('admin.seo.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.seo.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>SEO Manager</span>
            </a>
            <a href="{{ route('admin.settings.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Contact & Site Settings</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Catalogue</div>
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.products.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Products</span>
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Categories</span>
            </a>
            <a href="{{ route('admin.brands.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.brands.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Brands</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Content & Media</div>
            <a href="{{ route('admin.news.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.news.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>News & Updates</span>
            </a>
            <a href="{{ route('admin.videos.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.videos.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Instructional Videos</span>
            </a>
            <a href="{{ route('admin.resources.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.resources.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Safety Standards</span>
            </a>
            <a href="{{ route('admin.services.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.services.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Lifecycle Services</span>
            </a>
            <a href="{{ route('admin.industries.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.industries.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Industries Served</span>
            </a>

            <div class="pt-3 pb-1 px-3 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Customers</div>
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Orders</span>
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-md transition {{ request()->routeIs('admin.users.*') ? 'bg-[#E46A2A] text-white font-medium' : 'text-gray-300 hover:bg-white/10' }}">
                <span>Registered Users</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 text-xs text-gray-400">
            <div class="mb-2 truncate text-white">{{ auth()->user()->name ?? 'Admin' }}</div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full text-left text-red-400 hover:text-red-300 transition">Sign out</button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-[#25282A]">@yield('heading', 'Dashboard')</h1>
            <div class="flex items-center gap-4 text-xs">
                <a href="{{ url('/api/v1/home') }}" target="_blank" class="px-3 py-1.5 rounded border border-gray-300 hover:border-[#E46A2A] text-gray-700 transition">
                    Test API JSON &rarr;
                </a>
            </div>
        </header>

        <main class="p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script>
document.addEventListener('change', function (e) {
    const input = e.target;
    if (!input.matches('input[type="file"][data-preview-target]')) return;
    const targetId = input.getAttribute('data-preview-target');
    const preview = document.getElementById(targetId);
    const label = document.getElementById(targetId + '_name');
    const file = input.files && input.files[0];
    if (!file) return;
    if (label) label.textContent = file.name;
    if (preview && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function (ev) {
            preview.src = ev.target.result;
            preview.classList.remove('hidden');
            const emptyState = document.getElementById(targetId + '_empty');
            if (emptyState) emptyState.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
</body>
</html>

