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
    Schema::table('galleries', function (Blueprint $table) {

        $table->string('slug')->nullable()->after('title');

        $table->text('excerpt')->nullable()->after('slug');

        $table->longText('content')->nullable()->after('excerpt');

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            //
        });
    }
};
