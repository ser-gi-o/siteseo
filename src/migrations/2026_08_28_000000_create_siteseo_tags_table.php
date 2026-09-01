<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Srg\SiteSeo\Tag;

class CreateSiteSeoTagsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('siteseo_tags', function (Blueprint $table) {
            $table->id();
            $table->string('page')->unique();
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->string('canonical', 2000)->nullable();

            $table->string('feature_image', 2000)->nullable();

            $table->string('og_image', 2000)->nullable();
            $table->string('og_title', 120)->nullable();
            $table->string('og_description', 300)->nullable();

            $table->string('twitter_image', 2000)->nullable();
            $table->string('twitter_title')->nullable();
            $table->string('twitter_description')->nullable();

            $table->text('jsonld')->nullable();

            $table->timestamps();
        });

        DB::table('siteseo_tags')->insert([
            'page' => Tag::MASTER_PAGE,
            'title' => config('app.name'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('siteseo_tags');
    }
}
