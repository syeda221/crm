<?php

namespace App\Http\Controllers;

use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');
        $sources = LeadSource::orderBy('sort_order')->get();
        $statuses = LeadStatus::orderBy('sort_order')->get();
        $services = Service::orderBy('name')->get();

        return view('settings.index', compact('settings', 'sources', 'statuses', 'services'));
    }

    public function updateGeneral(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value ?? '');
        }
        return back()->with('success', 'Settings saved.');
    }

    public function storeSource(Request $request)
    {
        $request->validate(['name' => ['required', 'string', 'max:100']]);
        LeadSource::create([
            'name' => $request->name,
            'is_active' => true,
            'sort_order' => LeadSource::max('sort_order') + 1,
        ]);
        return back()->with('success', 'Lead source added.');
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);
        Service::create([
            'name' => $request->name,
            'category' => $request->category,
            'is_active' => true,
        ]);
        return back()->with('success', 'Service added.');
    }

    public function storeStatus(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:20'],
        ]);
        LeadStatus::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(10, 99),
            'color' => $request->color,
            'sort_order' => LeadStatus::max('sort_order') + 1,
        ]);
        return back()->with('success', 'Lead status added.');
    }
}
