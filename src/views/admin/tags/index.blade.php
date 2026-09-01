<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>SiteSeo - Tags</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans min-h-screen bg-gray-50 text-gray-900 antialiased">
    <div class="max-w-6xl mx-auto px-6 py-10">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight mt-2">SiteSeo Tags</h1>
            <p class="text-sm text-gray-600 mt-1">Manage per-page SEO and social meta tags.</p>
            <p class="text-sm text-gray-600 mt-2">
                The system is based on fallback logic so any public page will have at least the _default tags.
                The system will first look for a tag value on for the page and if blank it will fallback to the _default tag value.
                Make sure your _default has the title, description and feature_image all tags can be based on these values.
                You can further customize canonical, open graph and twitter tags per page.
            </p>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm px-4 py-3 mb-6">
                {{ session('success') }}
            </div>
        @endif

        @php
            $taggedPages = $tags->pluck('page')->all();
            $availablePages = collect([\Srg\SiteSeo\Tag::MASTER_PAGE, ...\Srg\SiteSeo\Tag::publicRouteNames()])
                ->reject(fn ($page) => in_array($page, $taggedPages))
                ->values();
            $totalCoverablePages = $availablePages->count() + count($taggedPages);
        @endphp

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-6">
            <form action="{{ route('siteseo.create') }}" method="GET" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[220px]">
                    <label for="new-page" class="block text-xs font-medium text-gray-600 uppercase tracking-wide mb-1">Create tags for page</label>
                    <select id="new-page" name="page"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black/70 focus:border-black/70 disabled:bg-gray-100 disabled:text-gray-400"
                            @disabled($availablePages->isEmpty())>
                        @forelse ($availablePages as $page)
                            <option value="{{ $page }}">{{ $page === \Srg\SiteSeo\Tag::MASTER_PAGE ? 'Site Default (Homepage)' : $page }}</option>
                        @empty
                            <option value="">All pages already have a tag</option>
                        @endforelse
                    </select>
                </div>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-black/90 text-white text-sm font-medium shadow-sm hover:bg-black/70 transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-600"
                        @disabled($availablePages->isEmpty())>
                    Create
                </button>
            </form>
        </div>

        <p class="text-right text-sm text-gray-600 mb-2 mr-4">
            {{ count($taggedPages) }} / {{ $totalCoverablePages }} pages covered
        </p>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-600 uppercase tracking-wide">
                            <th class="px-4 py-3 text-left font-medium">Page</th>
                            <th class="px-4 py-3 text-left font-medium">Feature Image</th>
                            <th class="px-4 py-3 text-left font-medium">Title</th>
                            <th class="px-4 py-3 text-left font-medium">Description</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tags as $tag)
                            <tr class="hover:bg-gray-50 transition-colors cursor-pointer"
                                onclick="window.location = '{{ route('siteseo.edit', $tag) }}'">
                                <td class="px-4 py-3 align-top">
                                    <span class="font-medium">{{ $tag->page }}</span>
                                    @if ($tag->page === \Srg\SiteSeo\Tag::MASTER_PAGE)
                                        <span class="inline-block ml-2 px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Site Default</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @if ($tag->feature_image)
                                        <img src="{{ $tag->feature_image }}" alt="" class="h-12 w-26 object-cover rounded-lg border border-gray-200">
                                    @else
                                        <div class="h-12 w-20 rounded-lg border border-dashed border-gray-200 bg-gray-50"></div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top text-gray-700">{{ $tag->title ?: '—' }}</td>
                                <td class="px-4 py-3 align-top text-gray-600 max-w-xs">{{ \Illuminate\Support\Str::limit($tag->description ?? '', 80) ?: '—' }}</td>
                                <td class="px-4 py-3 align-top text-right whitespace-nowrap">
                                    @unless ($tag->page === \Srg\SiteSeo\Tag::MASTER_PAGE)
                                        <form action="{{ route('siteseo.destroy', $tag) }}" method="POST" class="inline" onclick="event.stopPropagation()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete" onclick="return confirm('Delete this tag?')"
                                                    class="inline-flex items-center justify-center h-8 w-8 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 transition-colors">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-gray-400">No tags yet. Create one above to get started.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
