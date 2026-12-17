<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('url')->unique();
            $table->string('title');
            $table->string('section')->nullable()->index();   // Buhalterinė dalis / ERP dalis
            $table->string('category')->nullable()->index();  // pvz. Prekyba, Finansai
            $table->longText('content');
            $table->longText('search_text');                  // mažosiomis raidėmis, paieškai
            $table->string('content_hash', 40)->nullable();
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
