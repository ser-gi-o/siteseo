@php
    $selectedPage = old('page', $tag->page);
    $publicRoutes = \Srg\SiteSeo\Tag::publicRouteNames();
    $isOrphanedPage = $selectedPage
        && $selectedPage !== \Srg\SiteSeo\Tag::MASTER_PAGE
        && ! in_array($selectedPage, $publicRoutes);

    $inputClass = 'w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500';
    $labelClass = 'block text-sm font-medium text-gray-700 mb-1';
    $errorClass = 'text-red-600 text-xs mt-1';

    $ogHasOverrides = $tag->og_title || $tag->og_description || $tag->og_image;
    $twitterHasOverrides = $tag->twitter_title || $tag->twitter_description || $tag->twitter_image;
@endphp

@csrf

<div>
    <label for="page" class="{{ $labelClass }}">Page identifier</label>
    <select id="page" class="{{ $inputClass }} bg-gray-100 text-gray-500 cursor-not-allowed" disabled>
        <option value="{{ \Srg\SiteSeo\Tag::MASTER_PAGE }}" @selected($selectedPage === \Srg\SiteSeo\Tag::MASTER_PAGE)>
            Site Default (Homepage)
        </option>
        @if ($isOrphanedPage)
            <option value="{{ $selectedPage }}" selected>{{ $selectedPage }} (no longer a public route)</option>
        @endif
        @foreach ($publicRoutes as $routeName)
            <option value="{{ $routeName }}" @selected($selectedPage === $routeName)>{{ $routeName }}</option>
        @endforeach
    </select>
    <input type="hidden" name="page" value="{{ $selectedPage }}">
    @error('page') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
</div>

<div>
    <label for="title" class="{{ $labelClass }}">Title</label>
    <input type="text" id="title" name="title" value="{{ old('title', $tag->title) }}" class="{{ $inputClass }}">
</div>

<div>
    <label for="description" class="{{ $labelClass }}">Description</label>
    <textarea id="description" name="description" rows="3" class="{{ $inputClass }}">{{ old('description', $tag->description) }}</textarea>
</div>

@unless ($selectedPage === \Srg\SiteSeo\Tag::MASTER_PAGE)
    <div>
        <label for="canonical" class="{{ $labelClass }}">Canonical URL</label>
        <input type="text" id="canonical" name="canonical" value="{{ old('canonical', $tag->canonical) }}" class="{{ $inputClass }}" placeholder="https://example.com/page">
    </div>
@endunless

<div>
    <label for="feature_image" class="{{ $labelClass }}">Feature image</label>
    @if ($tag->feature_image)
        <div class="flex items-center gap-3 mb-2">
            <img src="{{ $tag->feature_image }}" alt="" class="h-16 w-16 object-cover rounded-lg border border-gray-200">
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="feature_image_remove" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                Remove image
            </label>
        </div>
    @endif
    <input type="file" id="feature_image" name="feature_image" accept="image/*"
           class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
    @error('feature_image') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
</div>

<details class="group border border-gray-200 rounded-xl bg-gray-50/50" @if ($ogHasOverrides) open @endif>
    <summary class="flex items-center justify-between cursor-pointer select-none px-4 py-3 text-sm font-semibold text-gray-800 list-none [&::-webkit-details-marker]:hidden">
        <span>Open Graph</span>
        <svg class="h-4 w-4 text-gray-400 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </summary>
    <div class="px-4 pb-4 space-y-4">
        <p class="text-xs text-gray-500">Blank fields fall back to the title, description, and feature image above.</p>
        <div>
            <label for="og_title" class="{{ $labelClass }}">OG Title</label>
            <input type="text" id="og_title" name="og_title" value="{{ old('og_title', $tag->og_title) }}" class="{{ $inputClass }} bg-white">
        </div>
        <div>
            <label for="og_description" class="{{ $labelClass }}">OG Description</label>
            <textarea id="og_description" name="og_description" rows="2" class="{{ $inputClass }} bg-white">{{ old('og_description', $tag->og_description) }}</textarea>
        </div>
        <div>
            <label for="og_image" class="{{ $labelClass }}">OG Image</label>
            @if ($tag->og_image)
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ $tag->og_image }}" alt="" class="h-16 w-16 object-cover rounded-lg border border-gray-200">
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="og_image_remove" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        Remove image
                    </label>
                </div>
            @endif
            <input type="file" id="og_image" name="og_image" accept="image/*"
                   class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            @error('og_image') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
        </div>
    </div>
</details>

<details class="group border border-gray-200 rounded-xl bg-gray-50/50" @if ($twitterHasOverrides) open @endif>
    <summary class="flex items-center justify-between cursor-pointer select-none px-4 py-3 text-sm font-semibold text-gray-800 list-none [&::-webkit-details-marker]:hidden">
        <span>Twitter</span>
        <svg class="h-4 w-4 text-gray-400 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </summary>
    <div class="px-4 pb-4 space-y-4">
        <p class="text-xs text-gray-500">Blank fields fall back to the title, description, and feature image above.</p>
        <div>
            <label for="twitter_title" class="{{ $labelClass }}">Twitter Title</label>
            <input type="text" id="twitter_title" name="twitter_title" value="{{ old('twitter_title', $tag->twitter_title) }}" class="{{ $inputClass }} bg-white">
        </div>
        <div>
            <label for="twitter_description" class="{{ $labelClass }}">Twitter Description</label>
            <textarea id="twitter_description" name="twitter_description" rows="2" class="{{ $inputClass }} bg-white">{{ old('twitter_description', $tag->twitter_description) }}</textarea>
        </div>
        <div>
            <label for="twitter_image" class="{{ $labelClass }}">Twitter Image</label>
            @if ($tag->twitter_image)
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ $tag->twitter_image }}" alt="" class="h-16 w-16 object-cover rounded-lg border border-gray-200">
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="twitter_image_remove" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        Remove image
                    </label>
                </div>
            @endif
            <input type="file" id="twitter_image" name="twitter_image" accept="image/*"
                   class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            @error('twitter_image') <p class="{{ $errorClass }}">{{ $message }}</p> @enderror
        </div>
    </div>
</details>

<div>
    <label for="jsonld" class="{{ $labelClass }}">JSON-LD (raw JSON string)</label>
    <textarea id="jsonld" name="jsonld" rows="4" class="{{ $inputClass }} font-mono text-xs">{{ old('jsonld', $tag->jsonld) }}</textarea>
</div>

<div class="flex gap-3 pt-2 border-t border-gray-100">
    <button type="submit" class="px-4 py-2 rounded-lg bg-black/90 text-white text-sm font-medium shadow-sm hover:bg-black/70 transition-colors">Save</button>
    <a href="{{ route('siteseo.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Cancel</a>
</div>
