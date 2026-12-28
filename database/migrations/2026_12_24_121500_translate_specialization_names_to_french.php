<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('specialization_translations')) {
            return;
        }

        foreach ($this->frenchNames() as $english => $french) {
            $ids = DB::table('specialization_translations')
                ->where('locale', 'en')
                ->where('name', $english)
                ->pluck('specialization_id');

            if ($ids->isEmpty()) {
                $ids = DB::table('specializations')->where('name', $english)->pluck('id');
            }

            foreach ($ids as $id) {
                $updated = DB::table('specialization_translations')
                    ->where('specialization_id', $id)
                    ->where('locale', 'fr_CH')
                    ->where(function ($query) use ($english) {
                        $query->where('name', $english)->orWhere('name', '');
                    })
                    ->update([
                        'name' => $french,
                        'updated_at' => now(),
                    ]);

                if ($updated === 0 && ! DB::table('specialization_translations')->where('specialization_id', $id)->where('locale', 'fr_CH')->exists()) {
                    DB::table('specialization_translations')->insert([
                        'specialization_id' => $id,
                        'locale' => 'fr_CH',
                        'name' => $french,
                        'description' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('specialization_translations')) {
            return;
        }

        foreach ($this->frenchNames() as $english => $french) {
            DB::table('specialization_translations')
                ->where('locale', 'fr_CH')
                ->where('name', $french)
                ->update([
                    'name' => $english,
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * @return array<string, string>
     */
    private function frenchNames(): array
    {
        return [
            'Relationship Counseling' => 'Accompagnement relationnel',
            'Family Therapy' => 'Thérapie familiale',
            'Adolescent Psychology' => 'Psychologie de l’adolescent',
            'Anxiety' => 'Anxiété',
            'Stress Management' => 'Gestion du stress',
            'Depression' => 'Dépression',
            'Cognitive Behavioral Therapy' => 'Thérapie cognitivo-comportementale',
            'OCD' => 'TOC',
            'Trauma & PTSD' => 'Traumatisme et TSPT',
            'Grief Counseling' => 'Accompagnement du deuil',
            'Family & Relationship Counseling' => 'Accompagnement familial et relationnel',
        ];
    }
};
