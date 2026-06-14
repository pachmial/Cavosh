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
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('temperature')->nullable()->after('qty');
            $table->string('size')->nullable()->after('temperature');
            $table->string('sugar')->nullable()->after('size');
            $table->integer('spicy_level')->nullable()->after('sugar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['temperature', 'size', 'sugar', 'spicy_level']);
        });
    }
};
