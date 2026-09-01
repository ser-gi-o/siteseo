<?php

namespace Srg\SiteSeo;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class Tag extends Model
{
    /**
     * Reserved page identifier for the site-wide fallback record.
     */
    const MASTER_PAGE = '_default';

    protected $table = 'siteseo_tags';

    protected $fillable = [
        'page',
        'title',
        'description',
        'canonical',
        'feature_image',
        'og_title',
        'og_description',
        'og_image',
        'twitter_image',
        'twitter_title',
        'twitter_description',
        'jsonld',
    ];

    /**
     * Saves or updates all setting data.
     *
     * @return mixed
     */
    public function store($page, $data)
    {
        $fields = $this->getFillable();
        $prep = [];

        foreach ($fields as $field) {
            if (array_key_exists($field, $data)) {
                $prep[$field] = $data[$field];
            }
        }

        $model = $this->updateOrCreate(['page' => $page], $prep);

        return $model;
    }

    /**
     * Returns the setting based on key
     *
     * @return mixed
     */
    public function findByPage($page)
    {
        $model = null;

        $collection = $this->where('page', $page)
            ->get();

        if (! $collection->isEmpty()) {
            $model = $collection->first();
        }

        return $model;
    }

    /**
     * Returns the site-wide fallback record, if one has been configured
     *
     * @return mixed
     */
    public function findMaster()
    {
        return $this->findByPage(self::MASTER_PAGE);
    }

    /**
     * Route name prefixes that are excluded from publicRouteNames(). These are framework/auth-flow
     * routes (login, registration, password reset, two-factor, email verification, Sanctum, local
     * storage) that are technically public but are never content pages worth tagging.
     */
    const EXCLUDED_ROUTE_PREFIXES = [
        'login',
        'register',
        'password.',
        'two-factor.',
        'verification.',
        'sanctum.',
        'storage.',
    ];

    /**
     * Returns the names of registered GET routes that are not behind auth middleware and are not
     * framework/auth-flow routes, for use as selectable page identifiers.
     *
     * @return array
     */
    public static function publicRouteNames()
    {
        return collect(Route::getRoutes())
            ->filter(fn ($route) => in_array('GET', $route->methods())
                && $route->getName()
                && ! in_array('auth', $route->gatherMiddleware())
                && ! self::isExcludedRouteName($route->getName()))
            ->map(fn ($route) => $route->getName())
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    /**
     * Returns whether a route name matches one of the excluded framework/auth-flow prefixes.
     *
     * @return bool
     */
    private static function isExcludedRouteName($name)
    {
        foreach (self::EXCLUDED_ROUTE_PREFIXES as $prefix) {
            if ($name === $prefix || str_starts_with($name, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns if field has valid value
     *
     * @return bool
     */
    private function has($field)
    {
        $value = $this->$field;

        return ! (is_null($value) || $value == '');
    }

    /**
     * Returns tag has title
     *
     * @return bool
     */
    public function hasTitle()
    {
        return $this->has('title');
    }

    /**
     * Returns tag has description
     *
     * @return bool
     */
    public function hasDescription()
    {
        return $this->has('description');
    }

    /**
     * Returns tag has feature image
     *
     * @return bool
     */
    public function hasFeatureImage()
    {
        return $this->has('feature_image');
    }

    /**
     * Returns tag has opengraph field covered
     *
     * @return bool
     */
    public function hasOpenGraph()
    {
        $title = $this->hasTitle() || $this->has('og_title');
        $description = $this->hasDescription() || $this->has('og_description');
        $image = $this->hasFeatureImage() || $this->has('og_image');

        return $title && $description && $image;
    }

    /**
     * Returns tag has twitter field covered
     *
     * @return bool
     */
    public function hasTwitter()
    {
        $title = $this->hasTitle() || $this->has('twitter_title');
        $description = $this->hasDescription() || $this->has('twitter_description');
        $image = $this->hasFeatureImage() || $this->has('twitter_image');

        return $title && $description && $image;
    }

    /**
     * Wrapper to quickly set a value in a field and save record
     */
    public function set($field, $value)
    {
        $this->$field = $value;
        $this->save();
    }
}
