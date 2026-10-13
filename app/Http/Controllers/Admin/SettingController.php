<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteSettingRequest;
use App\Models\SiteSetting;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        protected ImageOptimizationService $imageService
    ) {}

    public function index(): View
    {
        $settings = SiteSetting::allKeyed();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Handle Avatar update
        if ($request->hasFile('avatar_file')) {
            $oldAvatar = SiteSetting::get('avatar_path');
            if ($oldAvatar && Storage::disk('public')->exists($oldAvatar)) {
                Storage::disk('public')->delete($oldAvatar);
            }
            $avatarPath = $this->imageService->processAvatar($request->file('avatar_file'));
            SiteSetting::set('avatar_path', $avatarPath, 'profile');
        }

        // Handle PDF Portfolio replacement
        if ($request->hasFile('portfolio_pdf')) {
            $oldPdf = SiteSetting::get('portfolio_pdf_path');
            if ($oldPdf && Storage::disk('public')->exists($oldPdf)) {
                Storage::disk('public')->delete($oldPdf);
            }
            $pdfPath = $request->file('portfolio_pdf')->store('documents', 'public');
            SiteSetting::set('portfolio_pdf_path', $pdfPath, 'profile');
        }

        // Save textual settings
        $fields = [
            'architect_name',
            'architect_title',
            'hero_title',
            'bio_short',
            'bio_long',
            'specialty_tags',
            'email',
            'phone',
            'whatsapp',
            'studio_address',
            'instagram',
            'behance',
            'linkedin',
            'years_experience',
            'projects_completed',
            'awards_count',
        ];

        foreach ($fields as $field) {
            if (array_key_exists($field, $data)) {
                SiteSetting::set($field, $data[$field] ?? '', 'profile');
            }
        }

        // Keep logged-in admin user's display name in sync
        if (!empty($data['architect_name']) && auth()->check()) {
            auth()->user()->update(['name' => $data['architect_name']]);
        }

        return back()->with('success', 'Profile and studio settings updated successfully.');
    }

    public function updateSecurity(\Illuminate\Http\Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
            'name' => ['nullable', 'string', 'max:255'],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // If new password requested, verify current password
        if (!empty($validated['new_password'])) {
            if (empty($validated['current_password']) || !\Illuminate\Support\Facades\Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => __('The provided current password does not match our records.')])->withInput();
            }
            $user->password = \Illuminate\Support\Facades\Hash::make($validated['new_password']);
        }

        if (!empty($validated['email'])) {
            $user->email = $validated['email'];
        }

        if (!empty($validated['name'])) {
            $user->name = $validated['name'];
            SiteSetting::set('architect_name', $validated['name'], 'profile');
        }

        $user->save();

        return back()->with('success', __('Account email & password credentials updated successfully.'));
    }
}
