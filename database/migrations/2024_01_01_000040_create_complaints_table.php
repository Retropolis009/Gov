<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no')->unique();
            $table->string('name');
            $table->string('mobile', 20)->index();
            $table->string('problem_type');
            $table->unsignedTinyInteger('block_no')->index();
            $table->foreignId('union_committee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('address');
            $table->text('description');
            $table->string('photo_path')->nullable();
            $table->string('status')->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
