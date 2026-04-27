<?php

declare(strict_types=1);

namespace Proovit\FilamentPluginManager\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('managed_plugins', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('version');
            $table->string('status'); // uploaded, installed, enabled, disabled, failed
            $table->string('namespace');
            $table->string('entry_class');
            $table->string('current_path');
            $table->string('previous_path')->nullable();
            $table->json('manifest');
            $table->timestamp('enabled_at')->nullable();
            $table->timestamp('installed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('managed_plugins');
    }
};
