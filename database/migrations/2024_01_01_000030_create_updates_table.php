<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('updates', function (Blueprint $table) {
            $table->id();
            $table->string('title_ur');
            $table->string('title_en');
            $table->string('slug')->unique();
            $table->text('excerpt_ur')->nullable();
            $table->text('excerpt_en')->nullable();
            $table->longText('body_ur')->nullable();
            $table->longText('body_en')->nullable();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('block_no')->nullable()->index();
            $table->unsignedSmallInteger('photo_count')->default(0);
            $table->string('status')->default('published')->index();
            $table->date('published_at')->index();
            $table->timestamps();
        });

        Schema::create('update_union_committee', function (Blueprint $table) {
            $table->foreignId('update_id')->constrained()->cascadeOnDelete();
            $table->foreignId('union_committee_id')->constrained()->cascadeOnDelete();
            $table->primary(['update_id', 'union_committee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('update_union_committee');
        Schema::dropIfExists('updates');
    }
};
