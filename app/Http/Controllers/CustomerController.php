<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Customer;
use App\Models\CustomerContact;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Customer::with('assignee')->withCount('contacts');

        if (!$user->isAdmin()) {
            $query->where('assigned_to', $user->id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('company_name', 'like', "%{$s}%")
                  ->orWhere('primary_contact_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $reps = User::where('is_active', true)->orderBy('name')->get();
        return view('customers.create', compact('reps'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['nullable', 'string', 'max:255'],
            'primary_contact_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
        ]);

        if (!auth()->user()->isAdmin() && empty($data['assigned_to'])) {
            $data['assigned_to'] = auth()->id();
        }

        $customer = Customer::create($data);

        CustomerContact::create([
            'customer_id' => $customer->id,
            'name' => $customer->primary_contact_name,
            'role' => 'Primary Contact',
            'phone' => $customer->phone,
            'email' => $customer->email,
            'is_primary' => true,
        ]);

        return redirect()->route('customers.show', $customer)->with('success', 'Customer created.');
    }

    public function show(Customer $customer)
    {
        if (!auth()->user()->isAdmin() && $customer->assigned_to !== auth()->id()) {
            abort(403);
        }
        $customer->load(['lead', 'assignee', 'contacts', 'followUps.user', 'activities.user']);
        return view('customers.show', compact('customer'));
    }

    public function addContact(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $customer->contacts()->create($data);

        Activity::create([
            'subject_type' => Customer::class,
            'subject_id' => $customer->id,
            'user_id' => auth()->id(),
            'type' => 'system',
            'title' => "Contact {$data['name']} added",
        ]);

        return back()->with('success', 'Contact added.');
    }
}
