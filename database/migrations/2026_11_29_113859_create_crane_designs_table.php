<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crane_designs', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 255);
            $table->decimal('capacity_tonnes', 6, 2);
            $table->decimal('span_meters', 6, 2);
            $table->decimal('lifting_height_meters', 6, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crane_designs');
    }
};
