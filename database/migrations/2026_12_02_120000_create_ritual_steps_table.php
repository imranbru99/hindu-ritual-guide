<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ritual_steps', function (Blueprint $table) {
            $table->id();
            $table->string('step_name');
            $table->string('samskara');
            $table->date('done_on')->nullable();
            $table->string('performer');
            $table->boolean('completed')->default(false);
            $table->string('family_name');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ritual_steps');
    }
};
