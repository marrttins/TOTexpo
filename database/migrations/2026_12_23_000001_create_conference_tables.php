<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('speakers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->string('organization');
            $table->string('category')->default('speaker'); // keynote, panelist, guest, speaker
            $table->text('bio')->nullable();
            $table->string('image_path');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('conference_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('track');
            $table->string('start_time');
            $table->string('end_time');
            $table->string('speaker_name')->nullable();
            $table->string('speaker_role')->nullable();
            $table->string('stage')->default('Main Ballroom, Oriental Hotel');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('sponsors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tier')->default('partner'); // headline, platinum, gold, partner, media
            $table->string('logo_path');
            $table->string('website_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('award_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sector');
            $table->text('description')->nullable();
            $table->string('past_winner')->nullable();
            $table->string('year')->default('2026');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('organization');
            $table->string('job_title')->nullable();
            $table->string('ticket_type')->default('delegate'); // delegate, vip, exhibitor, sponsor, awards_gala
            $table->text('notes')->nullable();
            $table->string('reference_code')->unique();
            $table->string('status')->default('confirmed');
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('organization')->nullable();
            $table->string('inquiry_type')->default('general'); // sponsorship, exhibition, speaking, awards, general
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('award_categories');
        Schema::dropIfExists('sponsors');
        Schema::dropIfExists('conference_sessions');
        Schema::dropIfExists('speakers');
    }
};
