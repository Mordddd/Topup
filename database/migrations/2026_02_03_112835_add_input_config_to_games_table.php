<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->string('input_type')->default('server')->after('currency'); // server, zone_id, user_id_only
            $table->string('input_label')->default('Server')->after('input_type');
            $table->string('input_placeholder')->default('Contoh: Asia')->after('input_label');
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn(['input_type', 'input_label', 'input_placeholder']);
        });
    }
};
