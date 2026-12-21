<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Content of the site. Every text a visitor reads is stored in three languages
 * as JSON: {"en": "...", "de": "...", "ko": "..."} (see App\Models\Concerns\HasTranslations).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
        });

        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();     // short text for cards and the page description
            $table->json('overview')->nullable();    // rich text before the itinerary
            $table->json('details')->nullable();     // rich text after the itinerary
            $table->json('categories');              // ["top","central",...]
            $table->json('places')->nullable();      // [{"en":..,"de":..,"ko":..}]
            $table->json('activities')->nullable();  // ["naadam","horse",...]
            $table->json('stays')->nullable();       // ["ger","hotel",...]
            $table->json('price_options')->nullable(); // group size x comfort level table
            $table->unsignedInteger('price_from')->default(0); // euro
            $table->unsignedSmallInteger('days')->default(1);
            $table->unsignedSmallInteger('nights')->default(0);
            $table->string('hero_image')->nullable();
            $table->json('gallery')->nullable();     // ["/storage/..", ...]
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('tour_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->string('label', 20);             // "1", "2-3"
            $table->json('title')->nullable();
            $table->json('body')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // about pages, seasons, kinds of stay, legal texts and blog posts
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index();     // page | season | stay | legal | blog
            $table->string('slug');
            $table->json('title');
            $table->json('excerpt')->nullable();
            $table->json('body')->nullable();
            $table->string('hero_image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
            $table->unique(['type', 'slug']);
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->json('group');
            $table->json('question');
            $table->json('answer');
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // contact details, social links, home page texts ...; value is JSON (translated or not)
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        // short interface texts (buttons, labels); empty columns fall back to lang/*.json
        Schema::create('ui_strings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 500);
            $table->text('en')->nullable();
            $table->text('de')->nullable();
            $table->text('ko')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tour_name')->nullable();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedSmallInteger('travellers')->default(1);
            $table->string('option')->nullable();
            $table->text('message')->nullable();
            $table->string('locale', 5)->default('en');
            $table->string('status', 20)->default('new'); // new | contacted | confirmed | cancelled
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('body');
            $table->string('locale', 5)->default('en');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('ui_strings');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('tour_days');
        Schema::dropIfExists('tours');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
