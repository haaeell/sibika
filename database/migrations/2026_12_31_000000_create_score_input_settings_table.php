<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('score_input_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('enabled')->default(true);
            $table->string('message', 500)->nullable();
            $table->timestamps();
        });

        DB::table('score_input_settings')->insert(['id' => 1, 'enabled' => true]);
    }

    public function down(): void
    {
        Schema::dropIfExists('score_input_settings');
    }
};
