<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // First, ensure the column exists
        if (!Schema::hasColumn('tickets', 'available_quantity')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->unsignedInteger('available_quantity')
                      ->after('quantity')
                      ->default(0);
            });
        }

        // Then update the values
        DB::table('tickets')->update([
            'available_quantity' => DB::raw('quantity')
        ]);
    }

    public function down()
    {
        // No need to do anything in down as we don't want to lose data
    }
};