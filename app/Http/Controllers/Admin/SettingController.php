<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::map();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:150'],
            'site_short_name' => ['required', 'string', 'max:30'],
            'site_tagline' => ['required', 'string', 'max:150'],
            'hero_badge' => ['nullable', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_subtitle' => ['required', 'string', 'max:500'],
            'leader_name' => ['required', 'string', 'max:150'],
            'leader_title' => ['required', 'string', 'max:150'],
            'leader_greeting' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'contact_address' => ['required', 'string', 'max:300'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:80'],
            'service_hours' => ['required', 'string', 'max:120'],
            'footer_about' => ['required', 'string', 'max:400'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'leader_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $groups = [
            'site_name' => 'general',
            'site_short_name' => 'general',
            'site_tagline' => 'general',
            'hero_badge' => 'hero',
            'hero_title' => 'hero',
            'hero_subtitle' => 'hero',
            'leader_name' => 'greeting',
            'leader_title' => 'greeting',
            'leader_greeting' => 'greeting',
            'vision' => 'profile',
            'mission' => 'profile',
            'contact_address' => 'footer',
            'contact_email' => 'footer',
            'contact_phone' => 'footer',
            'service_hours' => 'footer',
            'footer_about' => 'footer',
        ];

        foreach ($groups as $key => $group) {
            SiteSetting::setValue($key, $validated[$key] ?? '', $group);
        }

        if ($request->hasFile('hero_image')) {
            MediaStorage::delete(SiteSetting::getValue('hero_image_url'));
            $path = MediaStorage::store($request->file('hero_image'), 'settings');
            SiteSetting::setValue('hero_image_url', $path, 'hero');
        }

        if ($request->hasFile('leader_photo')) {
            MediaStorage::delete(SiteSetting::getValue('leader_photo_url'));
            $path = MediaStorage::store($request->file('leader_photo'), 'settings');
            SiteSetting::setValue('leader_photo_url', $path, 'greeting');
        }

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan portal berhasil disimpan.');
    }
}
