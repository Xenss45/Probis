<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('phone_normalized')->index();
            $table->string('email')->index();
            $table->string('prodi');
            $table->string('source');
            $table->string('status')->default('baru')->index();
            $table->timestamp('validated_at')->nullable();
            $table->timestamp('contacted_at')->nullable()->index();
            $table->foreignId('contacted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('response_minutes')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
