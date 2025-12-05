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
    
            if (!Schema::hasColumn('businesses', 'category')) {
                $table->string('category')->nullable()->after('name');
            }
    
            if (!Schema::hasColumn('businesses', 'welcome_message')) {
                $table->text('welcome_message')->nullable()->after('brand_color');
            }
    
            if (!Schema::hasColumn('businesses', 'thank_you_message')) {
                $table->text('thank_you_message')->nullable()->after('welcome_message');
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
