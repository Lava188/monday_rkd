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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('company');
            $table->string('size', 20)->nullable();
            $table->string('role', 50)->nullable();
            $table->text('message')->nullable();
            $table->string('source', 50)->default('footer')->comment('footer, modal, popup');
            $table->enum('status', ['new', 'contacted', 'closed', 'spam'])->default('new');
            $table->timestamp('contacted_at')->nullable();
            $table->text('notes')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
