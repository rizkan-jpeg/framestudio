<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('category');
            $t->string('tagline');
            $t->text('description');
            $t->unsignedTinyInteger('hours');
            $t->unsignedInteger('price');
            $t->unsignedSmallInteger('edited_photos');
            $t->json('includes');
            $t->json('photos');
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('photographers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('specialty');
            $t->string('bio');
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('package_id')->constrained()->restrictOnDelete();
            $t->foreignId('photographer_id')->constrained()->restrictOnDelete();
            $t->date('date');
            $t->string('start', 5);
            $t->string('end', 5);
            $t->string('location');
            $t->string('notes')->nullable();
            $t->unsignedInteger('total');
            $t->unsignedInteger('dp_amount');
            $t->string('status')->default('pending');
            $t->timestamp('dp_paid_at')->nullable();
            $t->timestamp('paid_off_at')->nullable();
            $t->string('gallery_url')->nullable();
            $t->string('admin_note')->nullable();
            $t->timestamps();
            $t->index(['photographer_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('photographers');
        Schema::dropIfExists('packages');
    }
};
