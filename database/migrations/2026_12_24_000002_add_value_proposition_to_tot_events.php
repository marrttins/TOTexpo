<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tot_events', function (Blueprint $table) {
            $table->text('value_proposition')->nullable()->after('highlights');
        });
    }

    public function down(): void
    {
        Schema::table('tot_events', function (Blueprint $table) {
            $table->dropColumn('value_proposition');
        });
    }
};
