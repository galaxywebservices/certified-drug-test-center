<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('products')
            ->where('specimen_type', 'hair')
            ->where('turnaround_time', '24-48 Hours Lab MRO')
            ->update([
                'turnaround_time' => '3-5 Business Days Lab MRO',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('products')
            ->where('specimen_type', 'hair')
            ->where('turnaround_time', '3-5 Business Days Lab MRO')
            ->update([
                'turnaround_time' => '24-48 Hours Lab MRO',
                'updated_at' => now(),
            ]);
    }
};
