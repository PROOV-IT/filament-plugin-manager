<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plugin_settings', static function (Blueprint $table): void {
            $table->id();
            $table->string('plugin_slug')->index();
            $table->string('key');
            $table->json('value');
            $table->timestamps();

            $table->unique(['plugin_slug', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plugin_settings');
    }
};
