<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // PRIX À DÉFINIR : 0 DA pour l'instant. Remplace-les avant de migrer, ou modifie-les ensuite dans la base.
        $packages = [
            ['slug' => 'gratuit', 'name' => 'Gratuit', 'price' => 0, 'description' => 'Créer un CV et le voir en aperçu.', 'features' => ['cv_builder', 'template_classique', 'preview']],
            ['slug' => 'professionnel', 'name' => 'Professionnel', 'price' => 0, 'description' => 'Modèles premium, export PDF et lettre de motivation.', 'features' => ['cv_builder', 'premium_templates', 'pdf_export', 'cover_letter']],
            ['slug' => 'career-pack', 'name' => 'Career Pack', 'price' => 0, 'description' => 'Tout le pack Professionnel, plus plusieurs langues et analyse ATS.', 'features' => ['cv_builder', 'premium_templates', 'pdf_export', 'cover_letter', 'multi_language', 'ats_analysis', 'job_matching']],
        ];

        foreach ($packages as $p) {
            DB::table('packages')->updateOrInsert(
                ['slug' => $p['slug']],
                ['name' => $p['name'], 'description' => $p['description'], 'price' => $p['price'], 'currency' => 'DZD',
                 'features' => json_encode($p['features']), 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        DB::table('packages')->whereIn('slug', ['gratuit', 'professionnel', 'career-pack'])->delete();
    }
};
