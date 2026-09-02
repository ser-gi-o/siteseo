<?php

namespace Srg\SiteSeo;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class Seo
{
    /**
     * Text for title element
     */
    protected $title;

    /**
     * Text for site_name element
     */
    protected $siteName;

    /**
     * Image url
     */
    protected $image;

    /**
     * Array for element tags like: title, description
     */
    protected $tags;

    /**
     * Array for json ld structure
     */
    protected $jsonld;

    /**
     * String can be used instead of the jsonld array. jsonldString has precedence
     */
    protected $jsonldString;

    /**
     * Sets the page siteName
     */
    public function siteName($siteName)
    {
        $this->siteName = $siteName;
    }

    /**
     * Sets the page title
     */
    public function title($title)
    {
        $this->title = $title;
    }

    public function image($image)
    {
        $this->image = $image;
    }

    /**
     * Meta tag for description
     *
     * @throws \Exception
     */
    public function description($content)
    {
        $this->addTag('description', 'meta', ['name' => 'description', 'content' => $content]);
    }

    /**
     * Meta tag for canonical
     *
     * @return $this
     *
     * @throws \Exception
     */
    public function canonical($url)
    {
        $this->addTag('link', 'link', ['rel' => 'canonical', 'href' => $url]);

        return $this;
    }

    /**
     * Sets opengraph tags
     *
     * @throws \Exception
     */
    public function opengraph($property, $content)
    {
        $prop = 'og:'.$property;
        $this->addTag($prop, 'meta', ['property' => $prop, 'content' => $content]);
    }

    /**
     * Sets opengraph image tags
     *
     * @throws \Exception
     */
    public function opengraphImage($url)
    {
        $this->opengraph('image', $url);

        if ($dimensions = self::imageDimensions($url)) {
            $this->opengraph('image:width', $dimensions['width']);
            $this->opengraph('image:height', $dimensions['height']);
        }
    }

    /**
     * Sets twitter tags
     *
     * @throws \Exception
     */
    public function twitter($property, $content)
    {
        $prop = 'twitter:'.$property;
        $this->addTag($prop, 'meta', ['property' => $prop, 'content' => $content]);
    }

    /**
     * Sets jsonld json
     *
     * @throws \Exception
     */
    public function jsonld($property, $content)
    {
        $this->jsonld[$property] = $content;
    }

    /**
     * Sets jsonldString json
     *
     * @throws \Exception
     */
    public function jsonldString($jsonString)
    {
        $this->jsonldString = $jsonString;
    }

    /**
     * Adds tag elements
     *
     * @param  $identifier  allows for overriding tag
     *
     * @throws \Exception
     */
    public function addTag($identifier, $type, array $attributes)
    {
        $validTypes = ['meta', 'link'];

        if (array_search($type, $validTypes) === false) {
            throw new \Exception('Invalid Seo Tag: '.$type);
        }

        $this->tags[$type][$identifier] = $attributes;
    }

    /**
     * Renders all formatted HTML tags for the given type.  To render all tags user render()
     *
     * @return string
     */
    public function renderTags($type)
    {
        $tagsString = '';
        $attributes = isset($this->tags[$type]) ? $this->tags[$type] : null;

        if (isset($attributes)) {
            foreach ($attributes as $attribute) {
                $attributeString = '';

                foreach ($attribute as $name => $value) {
                    if (! (is_null($value) || $value == '')) {
                        $cleanValue = str_replace(["\n", "\r", "\t", '  '], '', $value);
                        $attributeString .= ' '.$name.'='.'"'.htmlspecialchars($cleanValue, ENT_QUOTES, 'UTF-8').'"';
                    }
                }

                $tag = '<'.$type.$attributeString.'>';

                $tagsString .= "\n\t".$tag;
            }
        }

        return $tagsString;
    }

    /**
     * @return string
     */
    public function renderJsonLd()
    {
        // if not set returns empty string
        $html = '';

        if (! is_null($this->jsonldString) || (! is_null($this->jsonld) && count($this->jsonld))) {
            $schema = $this->jsonldString ?? json_encode($this->jsonld, JSON_UNESCAPED_SLASHES);
            $schema = str_replace('</script>', '<\/script>', $schema);
            $html = '<script type=application/ld+json>'
                .$schema
                .'</script>';
        }

        return $html;
    }

    /**
     * Renders all formatted HTML tags
     *
     * @return string
     */
    public function render()
    {
        $title = htmlspecialchars((string) $this->title, ENT_QUOTES, 'UTF-8');
        $html = "<title>{$title}</title>\n\t";

        if ($this->tags) {
            foreach ($this->tags as $type => $attributes) {
                $html .= $this->renderTags($type);
            }
        }

        $html .= "\n\t".$this->renderJsonLd();

        return $html;
    }

    /**
     * Returns an image dimensions
     *
     * @return null|array
     */
    public static function imageDimensions($url)
    {
        $dimensions = null;
        try {
            $size = getimagesize($url);
            $dimensions['width'] = $size[0];
            $dimensions['height'] = $size[1];

        } catch (\Exception $e) {
            Log::error('Seo::imageDimensions. '.$e->getMessage());
        }

        return $dimensions;
    }

    /**
     * For manually created seo. Falls back field-by-field to the site-wide.
     *
     * @throws \Exception
     */
    public function fallback()
    {
        $title = $this->title ?? '';
        $description = $this->tags['meta']['description']['content'] ?? '';
        $canonical = $this->tags['link']['link']['href'] ?? '';
        $image = $this->image ?? '';

        $this->opengraph('type', 'website');
        $this->opengraph('site_name', $this->siteName);
        $this->opengraph('title', $title);
        $this->opengraph('description', $description);
        $this->opengraph('url', $canonical);

        if ($image) {
            $this->opengraphImage($image);
            $this->twitter('image', $image);
        }

        $this->twitter('card', 'summary_large_image');
        $this->twitter('title', $title);
        $this->twitter('description',  $description);
        $this->twitter('url', $canonical);
    }

    /**
     * Fills seo tags to be rendered with Tag data. Falls back field-by-field to the site-wide
     * master record (Tag::MASTER_PAGE) for any value not set on the page's own tag.
     *
     * @throws \Exception
     */
    public function fill($pageIdentifier)
    {
        $tag = (new Tag)->findByPage($pageIdentifier);
        $master = (new Tag)->findMaster();

        if (is_null($tag) && is_null($master)) {
            Log::error('SiteSeo: no tag or master default found for page: "'.$pageIdentifier.'"');

            return;
        }

        $title = $this->firstAvailable($tag?->title, $master?->title);
        $description = $this->firstAvailable($tag?->description, $master?->description);
        $canonical = $tag?->canonical ?? url()->current();
        $siteName = $this->firstAvailable($this?->siteName, config('app.name', ''));

        $this->title($title);
        $this->description($description);
        $this->canonical($canonical);

        $this->opengraph('type', 'website');
        $this->opengraph('site_name', $siteName);
        $this->opengraph('title', $this->firstAvailable($tag?->og_title, $tag?->title, $master?->og_title, $master?->title));
        $this->opengraph('description', $this->firstAvailable($tag?->og_description, $tag?->description, $master?->og_description, $master?->description));
        $this->opengraph('url', $canonical);

        if ($ogImage = $this->firstAvailable($tag?->og_image, $tag?->feature_image, $master?->og_image, $master?->feature_image)) {
            $this->opengraphImage($ogImage);
        }

        $this->twitter('card', 'summary_large_image');
        $this->twitter('title', $this->firstAvailable($tag?->twitter_title, $tag?->title, $master?->twitter_title, $master?->title));
        $this->twitter('description', $this->firstAvailable($tag?->twitter_description, $tag?->description, $master?->twitter_description, $master?->description));
        $this->twitter('url', $canonical);

        if ($twitterImage = $this->firstAvailable($tag?->twitter_image, $tag?->feature_image, $master?->twitter_image, $master?->feature_image)) {
            $this->twitter('image', $twitterImage);
        }

        // jsonld
        $this->jsonldString($this->firstAvailable($tag?->jsonld, $master?->jsonld));
    }

    /**
     * Resolves the current route name, fills a new Seo instance from it (falling back to the
     * master record per fill()), and returns the rendered HTML in one call. Intended for use
     * directly in a shared root view (e.g. `{!! Seo::fillAndRender() !!}` in app.blade.php) so
     * individual routes don't need to build/fill/share a Seo instance themselves.
     *
     * This is purely additive — fill()/render() on a manually constructed Seo instance keep
     * working exactly as before for callers that need to customize fields per request.
     *
     * @param  string|null  $siteName
     * @return string
     */
    public static function fillAndRender($siteName = null)
    {
        $seo = new self;
        $seo->siteName($siteName);
        $seo->fill(Route::currentRouteName());

        // safety net: if neither a page tag nor the master record exists (e.g. it was deleted),
        // fill() leaves the title unset — fall back to the site name so <title> is never empty.
        if (empty($seo->title)) {
            $seo->title($siteName);
        }

        return $seo->render();
    }

    /**
     * Returns the first non-empty value from the given arguments
     *
     * @return string|null
     */
    private function firstAvailable(...$values)
    {
        foreach ($values as $value) {
            if (! empty($value)) {
                return $value;
            }
        }

        return null;
    }
}
