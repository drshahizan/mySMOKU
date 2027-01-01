<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('bk_status')->where('kod_status', 1)->where('status', 'DERAF')
            ->update(['status' => 'DRAF']);
    }

    public function down(): void
    {
        DB::table('bk_status')->where('kod_status', 1)->where('status', 'DRAF')
            ->update(['status' => 'DERAF']);
    }
};
