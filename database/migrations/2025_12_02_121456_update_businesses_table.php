<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('businesses', function (Blueprint $table) {
    
            if (!Schema::hasColumn('businesses', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
    
            if (!Schema::hasColumn('businesses', 'name')) {
                $table->string('name')->nullable()->after('user_id');
            }
    
            if (!Schema::hasColumn('businesses', 'brand_color')) {
                $table->string('brand_color')->default('#0d6efd')->after('name');
            }
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            //
        });
    }
};
