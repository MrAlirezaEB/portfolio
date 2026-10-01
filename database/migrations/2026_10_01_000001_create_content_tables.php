<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt');
            $table->longText('body');
            $table->string('cover_image')->nullable();
            $table->string('cover_alt')->nullable();
            $table->boolean('featured')->default(false);
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedSmallInteger('reading_time')->nullable();
            $table->json('tags')->nullable();
            $table->string('audio_url')->nullable();
            $table->json('reactions')->nullable();
            $this->seo($table);
            $table->timestamps();
            $table->index(['status', 'published_at']);
        });

        Schema::create('shows', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('topic');
            $table->text('description');
            $table->string('bg_color');
            $table->string('fg_color');
            $table->json('links')->nullable();
            $table->string('cover_image')->nullable();
            $table->integer('sort_order')->default(0);
            $this->seo($table);
            $table->timestamps();
        });

        Schema::create('episodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('show_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('duration');
            $table->date('published_on');
            $table->string('audio_path')->nullable();
            $table->string('audio_url')->nullable();
            $table->timestamps();
            $table->unique(['show_id', 'number']);
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('title_accent')->nullable();
            $table->string('tagline');
            $table->text('intro')->nullable();
            $table->string('year');
            $table->string('role');
            $table->string('kind');
            $table->string('color');
            $table->string('team')->nullable();
            $table->string('live_url')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('sections')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $this->seo($table);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('topic');
            $table->string('timing');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['subscribers', 'contact_messages', 'projects', 'episodes', 'shows', 'posts', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function seo(Blueprint $table): void
    {
        $table->string('meta_title')->nullable();
        $table->text('meta_description')->nullable();
        $table->string('og_image')->nullable();
    }
};
