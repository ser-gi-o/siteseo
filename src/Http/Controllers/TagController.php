<?php

namespace Srg\SiteSeo\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;
use Srg\SiteSeo\Http\Middleware\EnsureSiteSeoAdmin;
use Srg\SiteSeo\Tag;

class TagController extends BaseController
{
    /**
     * Base path for admin views
     */
    const BASE_VIEW_PATH = 'siteseo::admin.tags.';

    public function __construct()
    {
        $this->middleware(['web', 'auth', EnsureSiteSeoAdmin::class]);
    }

    /**
     * @return View
     */
    public function index()
    {
        $tags = Tag::orderBy('page')->get();

        return view(self::BASE_VIEW_PATH.'index')
            ->with(['tags' => $tags]);
    }

    /**
     * @return View
     */
    public function create(Request $request)
    {
        $tag = new Tag;
        $tag->page = $request->query('page');

        return view(self::BASE_VIEW_PATH.'create')
            ->with(['tag' => $tag]);
    }

    /**
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $this->validateTag($request);
        $validated = $this->resolveImageFields($request, $validated, new Tag);

        (new Tag)->store($validated['page'], $validated);

        return redirect()->route('siteseo.index')
            ->with('success', 'Tag created.');
    }

    /**
     * @return View
     */
    public function edit(Tag $tag)
    {
        return view(self::BASE_VIEW_PATH.'edit')
            ->with(['tag' => $tag]);
    }

    /**
     * @return RedirectResponse
     */
    public function update(Request $request, Tag $tag)
    {
        $validated = $this->validateTag($request, $tag);
        $validated = $this->resolveImageFields($request, $validated, $tag);

        $tag->store($validated['page'], $validated);

        return redirect()->route('siteseo.index')
            ->with('success', 'Tag updated.');
    }

    /**
     * @return RedirectResponse
     */
    public function destroy(Tag $tag)
    {
        if ($tag->page === Tag::MASTER_PAGE) {
            abort(403, 'The default site-wide tag cannot be deleted.');
        }

        $tag->delete();

        return redirect()->route('siteseo.index')
            ->with('success', 'Tag deleted.');
    }

    private function validateTag(Request $request, ?Tag $tag = null): array
    {
        return $request->validate([
            'page' => ['required', 'string', 'max:255', 'unique:siteseo_tags,page'.($tag ? ','.$tag->id : '')],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'canonical' => ['nullable', 'string', 'max:2000'],
            'feature_image' => ['nullable', 'image', 'max:5120'],
            'feature_image_remove' => ['nullable', 'boolean'],
            'og_title' => ['nullable', 'string', 'max:120'],
            'og_description' => ['nullable', 'string', 'max:300'],
            'og_image' => ['nullable', 'image', 'max:5120'],
            'og_image_remove' => ['nullable', 'boolean'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string', 'max:1000'],
            'twitter_image' => ['nullable', 'image', 'max:5120'],
            'twitter_image_remove' => ['nullable', 'boolean'],
            'jsonld' => ['nullable', 'string'],
        ]);
    }

    /**
     * Resolves the feature/og/twitter image fields down to a final URL, null, or removes the key
     * entirely so the existing stored value is left untouched. When a field is replaced with a new
     * upload or explicitly removed, the previously stored file (if any) is deleted from disk.
     */
    private function resolveImageFields(Request $request, array $validated, Tag $tag): array
    {
        foreach (['feature_image', 'og_image', 'twitter_image'] as $key) {
            if ($request->hasFile($key)) {
                $validated[$key] = $this->storeUploadedImage($request->file($key));
                $this->deleteStoredImage($tag->$key);
            } elseif ($request->boolean($key.'_remove')) {
                $validated[$key] = null;
                $this->deleteStoredImage($tag->$key);
            } else {
                unset($validated[$key]);
            }
        }

        return $validated;
    }

    /**
     * Stores an uploaded image on the public disk, preserving its original filename. If a file
     * with that name already exists, appends an incrementing number until the name is unique.
     */
    private function storeUploadedImage(UploadedFile $file): string
    {
        $disk = Storage::disk('public');

        $fileInfo = pathinfo($file->getClientOriginalName());
        $baseName = $fileInfo['filename'];
        $extension = isset($fileInfo['extension']) ? '.'.$fileInfo['extension'] : '';

        $fileName = $baseName.$extension;
        $count = 0;
        while ($disk->exists('siteseo/'.$fileName)) {
            $fileName = $baseName.'-'.++$count.$extension;
        }

        $path = $file->storeAs('siteseo', $fileName, 'public');

        return $disk->url($path);
    }

    /**
     * Deletes a previously stored image from the public disk, given its public URL. No-ops if the
     * URL is empty or doesn't point at a file that still exists.
     */
    private function deleteStoredImage(?string $url): void
    {
        if (empty($url)) {
            return;
        }

        $disk = Storage::disk('public');
        $path = ltrim(parse_url($url, PHP_URL_PATH) ?? '', '/');
        $prefix = ltrim(parse_url($disk->url(''), PHP_URL_PATH) ?? '', '/');

        if ($prefix && str_starts_with($path, $prefix)) {
            $path = ltrim(substr($path, strlen($prefix)), '/');
        }

        if ($path && $disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
