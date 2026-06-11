<?php

namespace App\Http\Controllers;

use App\Models\CertificateTemplate;
use App\Models\Setting;
use App\Models\CertificateType;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function templates()
    {
        $types = CertificateType::with('template')->get();
        return view('settings.templates', compact('types'));
    }

    public function updateTemplate(Request $request, CertificateTemplate $template)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $template->update(['content' => $validated['content']]);

        return redirect()->route('admin.settings.templates')->with('success', 'تم تحديث قالب الشهادة بنجاح');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'court_name' => 'required|string|max:255',
            'chief_name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
        ]);

        foreach (['court_name', 'chief_name'] as $key) {
            if (isset($validated[$key])) {
                Setting::set($key, $validated[$key]);
            }
        }

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('public/logo');
            Setting::set('logo_path', $path);
        }

        return redirect()->back()->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}
