<?php

namespace App\Http\Controllers;

use App\Models\AutomationRule;
use Illuminate\Http\Request;

class AutomationController extends Controller
{
    public function index()
    {
        $rules = AutomationRule::orderBy('id')->get();
        return view('automations.index', compact('rules'));
    }

    public function update(Request $request, AutomationRule $rule)
    {
        $config = $rule->config ?? [];
        foreach ($request->input('config', []) as $k => $v) {
            $config[$k] = is_numeric($v) ? (int) $v : $v;
        }

        $rule->update([
            'is_enabled' => $request->boolean('is_enabled'),
            'config' => $config,
        ]);

        return back()->with('success', "Automation '{$rule->name}' updated.");
    }
}
