<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('short_name', 80)->nullable();
        });

        foreach ([1 => 'CapeCod', 2 => 'AOO', 3 => 'C3'] as $clientId => $shortName) {
            DB::table('clients')->where('id', $clientId)->update(['short_name' => $shortName]);
        }
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('short_name');
        });
    }
};
