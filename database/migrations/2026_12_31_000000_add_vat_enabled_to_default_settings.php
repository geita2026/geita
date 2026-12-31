<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('default_settings', function (Blueprint $table) {
            $table->boolean('vat_enabled')->default(true);
        });
    }

    public function down()
    {
        Schema::table('default_settings', function (Blueprint $table) {
            $table->dropColumn('vat_enabled');
        });
    }
};
