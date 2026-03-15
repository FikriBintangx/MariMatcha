<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Stock info is now part of the products table
        Schema::dropIfExists('stocks');
    }

    public function down(): void
    {
        //
    }
};
