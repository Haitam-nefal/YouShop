<main class="max-h-screen bg-slate-50 p-4 md:p-8 overflow-y-hidden mx-auto max-w-6xl">
    <div class="mx-auto max-w-6xl">

        <header>
            <div
                class="mb-6 flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">

                <h1 class="text-lg font-semibold text-slate-800">Product Management</h1>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative">
                        <input type="text" name="search-bare" id="search-bare" placeholder="Search products..."
                            class="w-full rounded-lg border border-slate-300 bg-slate-50 py-2 pl-9 pr-4 text-sm text-slate-700 placeholder-slate-400 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 sm:w-64">
                        <svg class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <select name="category" id="category"
                        class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20">
                        <option value="">All Categories</option>
                        <option value="cat1">Category 1</option>
                        <option value="cat2">Category 2</option>
                    </select>
                </div>
            </div>
            <button
                class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700 active:scale-95 mb-4 cursor-pointer">Creer
                un Produit</button>

        </header>

        <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-y-auto scroll-auto">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm text-slate-600">
                    <thead
                        class="border-b border-slate-200 bg-slate-100/70 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-4">Product</th>
                            <th scope="col" class="px-6 py-4">Description</th>
                            <th scope="col" class="px-6 py-4">Quantity</th>
                            <th scope="col" class="px-6 py-4">Price</th>
                            <th scope="col" class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="/images/produit01.avif" alt="produit"
                                        class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 object-cover">
                                    <span class="font-medium text-slate-900">Lorem, ipsum dolor.</span>
                                </div>
                            </td>
                            <td class="max-w-xs truncate px-6 py-4 text-slate-500">
                                Lorem ipsum, dolor sit amet consectetur adipisicing.
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    10 in stock
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">
                                100 DH
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <button
                                    class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700 active:scale-95">
                                    Modifier
                                </button>
                                <button
                                    class="rounded-lg bg-red-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="/images/produit01.avif" alt="produit"
                                        class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 object-cover">
                                    <span class="font-medium text-slate-900">Lorem, ipsum dolor.</span>
                                </div>
                            </td>
                            <td class="max-w-xs truncate px-6 py-4 text-slate-500">
                                Lorem ipsum, dolor sit amet consectetur adipisicing.
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    10 in stock
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">
                                100 DH
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <button
                                    class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700 active:scale-95">
                                    Modifier
                                </button>
                                <button
                                    class="rounded-lg bg-red-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="/images/produit01.avif" alt="produit"
                                        class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 object-cover">
                                    <span class="font-medium text-slate-900">Lorem, ipsum dolor.</span>
                                </div>
                            </td>
                            <td class="max-w-xs truncate px-6 py-4 text-slate-500">
                                Lorem ipsum, dolor sit amet consectetur adipisicing.
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    10 in stock
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">
                                100 DH
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <button
                                    class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700 active:scale-95">
                                    Modifier
                                </button>
                                <button
                                    class="rounded-lg bg-red-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="/images/produit01.avif" alt="produit"
                                        class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 object-cover">
                                    <span class="font-medium text-slate-900">Lorem, ipsum dolor.</span>
                                </div>
                            </td>
                            <td class="max-w-xs truncate px-6 py-4 text-slate-500">
                                Lorem ipsum, dolor sit amet consectetur adipisicing.
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    10 in stock
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">
                                100 DH
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <button
                                    class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700 active:scale-95">
                                    Modifier
                                </button>
                                <button
                                    class="rounded-lg bg-red-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="/images/produit01.avif" alt="produit"
                                        class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 object-cover">
                                    <span class="font-medium text-slate-900">Lorem, ipsum dolor.</span>
                                </div>
                            </td>
                            <td class="max-w-xs truncate px-6 py-4 text-slate-500">
                                Lorem ipsum, dolor sit amet consectetur adipisicing.
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    10 in stock
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">
                                100 DH
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <button
                                    class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700 active:scale-95">
                                    Modifier
                                </button>
                                <button
                                    class="rounded-lg bg-red-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="/images/produit01.avif" alt="produit"
                                        class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 object-cover">
                                    <span class="font-medium text-slate-900">Lorem, ipsum dolor.</span>
                                </div>
                            </td>
                            <td class="max-w-xs truncate px-6 py-4 text-slate-500">
                                Lorem ipsum, dolor sit amet consectetur adipisicing.
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    10 in stock
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">
                                100 DH
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <button
                                    class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700 active:scale-95">
                                    Modifier
                                </button>
                                <button
                                    class="rounded-lg bg-red-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="/images/produit01.avif" alt="produit"
                                        class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 object-cover">
                                    <span class="font-medium text-slate-900">Lorem, ipsum dolor.</span>
                                </div>
                            </td>
                            <td class="max-w-xs truncate px-6 py-4 text-slate-500">
                                Lorem ipsum, dolor sit amet consectetur adipisicing.
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    10 in stock
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">
                                100 DH
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <button
                                    class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-indigo-700 active:scale-95">
                                    Modifier
                                </button>
                                <button
                                    class="rounded-lg bg-red-600 px-3.5 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-red-700 active:scale-95">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>