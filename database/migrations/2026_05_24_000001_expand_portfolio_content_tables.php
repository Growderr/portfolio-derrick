<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('category')->nullable()->after('slug');
            $table->string('summary', 300)->nullable()->after('category');
            $table->string('role')->nullable()->after('description');
            $table->string('client')->nullable()->after('role');
            $table->string('year')->nullable()->after('client');
            $table->string('status')->default('Published')->after('year');
        });

        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Derrick');
            $table->string('headline')->default('Pelajar SMKN 2 Banjarmasin jurusan Pengembangan Perangkat Lunak dan Gim yang berfokus pada Front-End dan UI/UX.');
            $table->string('tagline')->nullable();
            $table->text('story')->nullable();
            $table->text('approach')->nullable();
            $table->string('email')->nullable();
            $table->string('location')->nullable();
            $table->string('availability')->nullable();
            $table->string('avatar_url')->nullable();
            $table->json('social_links')->nullable();
            $table->json('experience')->nullable();
            $table->json('tech_stack')->nullable();
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('issuer');
            $table->string('slug')->unique();
            $table->date('issued_at')->nullable();
            $table->text('description')->nullable();
            $table->string('credential_url')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt', 400)->nullable();
            $table->longText('body');
            $table->string('cover_url')->nullable();
            $table->string('category')->nullable();
            $table->json('tags')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('profiles');

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['category', 'summary', 'role', 'client', 'year', 'status']);
        });
    }
};
