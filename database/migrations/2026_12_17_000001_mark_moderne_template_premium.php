<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('templates')->where('slug', 'moderne')->update(['is_premium' => true]);
    }

    public function down(): void
    {
        DB::table('templates')->where('slug', 'moderne')->update(['is_premium' => false]);
    }
};
