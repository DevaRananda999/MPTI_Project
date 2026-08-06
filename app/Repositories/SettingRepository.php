<?php

declare(strict_types=1);

namespace App\Repositories;

class SettingRepository extends BaseRepository
{
    protected string $path = 'settings';

    /**
     * Get store settings (nested under settings/store).
     */
    public function getSettings(): array
    {
        $data = $this->firebase->get($this->path, 'store');
        return $data ?: [
            'nama_toko' => 'Toko Sembako Nurbaya',
            'alamat' => '',
            'telepon' => '',
            'logo' => '',
            'footer' => 'Terima kasih telah berbelanja di Toko Sembako Nurbaya',
        ];
    }

    /**
     * Update store settings.
     */
    public function updateSettings(array $data): void
    {
        $this->firebase->set("{$this->path}/store", $data);
    }
}
