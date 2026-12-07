<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\Group;

class UpdateGroupDokumentasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $files = Storage::disk('public')->files('group');
        $basenames = array_map('basename', $files);

        $updated = 0;
        $notFound = 0;

        foreach (Group::cursor() as $group) {
            $exact = "group-{$group->slug}.png";

            $matched = in_array($exact, $basenames)
                ? $exact
                : collect($basenames)->first(
                    fn ($f) => str_contains($f, $group->slug)
                );

            if (!$matched) {
                $notFound++;
                continue;
            }

            $group->gambar = "{$matched}";

            if ($group->save()) {
                $updated++;
            }
        }

        $this->command->info("Berhasil update gambar: {$updated} Group");
        $this->command->info("Gambar tidak ditemukan: {$notFound} Group");
    }
}