<?php

declare(strict_types=1);

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        $settings = $this->settingService->getSettings();
        return view('owner.setting.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:200',
            'alamat' => 'nullable|string|max:500',
            'telepon' => 'nullable|string|max:20',
            'footer' => 'nullable|string|max:500',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('_token', '_method');
        $this->settingService->updateSettings($data);

        return back()->with('success', 'Pengaturan toko berhasil diperbarui!');
    }
}
