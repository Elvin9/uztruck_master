<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fault_codes', function (Blueprint $table) {
            $table->id();
            $table->enum('brand', ['Howo', 'Shacman', 'FAW', 'Foton', 'Sitrak', 'Weichai']);
            $table->string('code', 64)->comment('Qidiruv kaliti: P0101, 1-4-1, 639-9');
            $table->enum('code_type', ['SPN', 'P-Code', 'Blink']);
            $table->string('engine_model', 64)->comment('WP12, MC11, ISG, ...');
            $table->string('title_uz');
            $table->json('fix_steps_uz')->comment('1, 2, 3 — ta\'mirlash qadamlari');
            $table->text('location_uz')->nullable()->comment('Datchik / qism joylashuvi');
            $table->timestamps();

            $table->unique(['brand', 'code', 'code_type', 'engine_model'], 'fault_codes_lookup_unique');
            $table->index('code');
            $table->index(['brand', 'code_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fault_codes');
    }
};
