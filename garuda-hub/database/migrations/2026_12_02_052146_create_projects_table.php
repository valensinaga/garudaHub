<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
        $table->string('title');
        $table->text('description');
        $table->string('category');
        $table->decimal('budget', 12, 2);
        $table->dateTime('bid_deadline');
        $table->enum('status', ['open', 'awarded', 'closed'])->default('open');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('projects');
}
};
