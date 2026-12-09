<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('union_committees', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('uc_no')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('name_ur');
            $table->string('chairman')->nullable();
            $table->string('vice_chairman')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('union_committees');
    }
};
