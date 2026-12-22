<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>YouShop - Admin Dashboard</title>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Container kaml fixed f la taille dyal l'écran (h-screen + overflow-hidden) -->
    <div class="flex h-screen w-full overflow-hidden">

        <!-- Sidebar (Fixed f l-yssar) -->
        <aside class="hidden w-64 shrink-0 flex-col border-r border-slate-200 bg-white md:flex">
            <!-- Logo / Brand -->
            <div class="flex h-16 items-center gap-2.5 border-b border-slate-200 px-6">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 font-bold text-white shadow-sm">
                    Y
                </div>
                <span class="text-lg font-bold tracking-tight text-slate-900">YouShop</span>
            </div>

            <!-- Navigation Links (les 3 pages) -->
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Gestion
                </p>

                <!-- Produits (Active example: bg-indigo-50 text-indigo-700) -->
                <a href="/admin"
                    class="flex items-center gap-3 rounded-lg bg-indigo-50 px-3 py-2.5 text-sm font-medium text-indigo-700 transition">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Produits
                </a>

                <!-- Catégories -->
                <a href="/admin/categories"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Catégories
                </a>

                <!-- Tags -->
                <a href="/admin/tags"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Tags
                </a>
            </nav>

            <!-- Bottom Admin Info -->
            <div class="border-t border-slate-200 p-4">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold text-slate-700">
                        AD
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-slate-900">Admin</p>
                        <p class="truncate text-xs text-slate-500">admin@youshop.ma</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Right Side (Topbar + Scrollable Content) -->
        <div class="flex flex-1 flex-col overflow-hidden">

            <!-- Topbar -->
            <header
                class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 md:px-6">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-slate-800 md:hidden">YouShop Admin</span>
                    <h2 class="hidden text-sm font-medium text-slate-500 md:block">
                        Tableau de bord / <span class="font-semibold text-slate-800">Backoffice</span>
                    </h2>
                </div>

                <a href="/"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Voir le site
                </a>
            </header>

            <!-- Scrollable Content Zone: Hna fin kayt-injecta -->
            <div class="flex-1 overflow-y-auto p-4 md:p-8">
                {{content}}
            </div>

        </div>
    </div>

</body>

</html>