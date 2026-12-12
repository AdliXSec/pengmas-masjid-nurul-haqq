<?php

namespace App\Models\Concerns;

trait HasVisionMission
{
    /**
     * Pecah teks misi per baris menjadi daftar poin yang rapi.
     * Penomoran atau tanda peluru di awal baris (mis. "1. ", "- ", "• ") otomatis dibersihkan.
     *
     * @return list<string>
     */
    public function missionItems(): array
    {
        if (blank($this->mission)) {
            return [];
        }

        $lines = preg_split('/\R+/', trim((string) $this->mission)) ?: [];
        $items = [];

        foreach ($lines as $line) {
            $clean = trim(preg_replace('/^\s*(?:\d+[.)]|[-•*])\s*/u', '', trim($line)) ?? '');

            if ($clean !== '') {
                $items[] = $clean;
            }
        }

        return $items;
    }

    public function hasVisionMission(): bool
    {
        return filled($this->vision) || $this->missionItems() !== [];
    }
}
