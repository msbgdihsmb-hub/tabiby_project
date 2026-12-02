<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->string('phone')->nullable()->change();
            $table->string('price')->nullable();
            $table->integer('reviews')->default(0);
            $table->string('wait')->nullable();
            $table->string('color')->nullable();
            $table->string('letter')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn([
                'price',
                'reviews',
                'wait',
                'color',
                'letter'
            ]);
        });
    }
};