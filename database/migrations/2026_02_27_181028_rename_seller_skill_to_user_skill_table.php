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
        Schema::rename('seller_skill', 'user_skill');
    }

    public function down(): void
    {
        Schema::rename('user_skill', 'seller_skill');
    }
};
