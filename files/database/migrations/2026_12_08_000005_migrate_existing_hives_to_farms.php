<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Find hives that have no entry in hive_assignment
        $unlinked_hives = DB::table('hives')
            ->leftJoin('hive_assignment', 'hive_assignment.hive_id', '=', 'hives.id')
            ->whereNull('hive_assignment.hive_id')
            ->select('hives.id')
            ->get();

        if ($unlinked_hives->isEmpty()) {
            return;
        }

        // Get the first farm to assign unlinked hives to
        $default_farm = DB::table('farms')->orderBy('id')->first();

        if (!$default_farm) {
            // No farms exist yet — skip; hives will be assigned when farms are created
            return;
        }

        $today = date('Y-m-d');
        foreach ($unlinked_hives as $hive) {
            DB::table('hive_assignment')->insert([
                'hive_id' => $hive->id,
                'farm_id' => $default_farm->id,
                'date_assigned' => $today,
                'status' => 'Active',
            ]);
        }
    }

    public function down(): void
    {
        // Not reversible — do not remove hive assignments on rollback
    }
};
