<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['classique' => 'Classique', 'moderne' => 'Moderne'] as $slug => $name) {
            DB::table('templates')->updateOrInsert(
                ['slug' => $slug],
                ['name' => $name, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        DB::table('templates')->whereIn('slug', ['classique', 'moderne'])->delete();
    }
};
