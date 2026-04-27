<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plugin_update_logs', static function (Blueprint $table): void {
            $table->id();
            $table->string('plugin_slug')->index();
            $table->string('from_version')->nullable();
            $table->string('to_version');
            $table->string('status')->index();
            $table->text('error')->nullable();
            $table->json('steps')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plugin_update_logs');
    }
};
