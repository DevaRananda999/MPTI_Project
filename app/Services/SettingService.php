<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\SettingRepository;

class SettingService
{
    protected SettingRepository $settingRepo;

    public function __construct(SettingRepository $settingRepo)
    {
        $this->settingRepo = $settingRepo;
    }

    public function getSettings(): array
    {
        return $this->settingRepo->getSettings();
    }

    public function updateSettings(array $data): void
    {
        $current = $this->getSettings();

        // Handle logo upload
        if (isset($data['logo']) && $data['logo'] instanceof \Illuminate\Http\UploadedFile) {
            $filename = 'logo_' . time() . '.' . $data['logo']->getClientOriginalExtension();
            $data['logo']->move(public_path('uploads'), $filename);
            $data['logo'] = '/uploads/' . $filename;
        } elseif (isset($data['logo']) && empty($data['logo'])) {
            // Keep existing logo if no new file uploaded
            $data['logo'] = $current['logo'] ?? '';
        }

        $merged = array_merge($current, $data);

        // Remove any non-serializable data
        unset($merged['_token'], $merged['_method']);

        $this->settingRepo->updateSettings($merged);
    }
}
