<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CustomerController extends Controller
{
    public function index()
    {
        Gate::authorize('admin');

        $customers = Customer::paginate(10);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        Gate::authorize('admin');

        return view('customers.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', '顧客を登録しました。');
    }

    public function show(Customer $customer)
    {
        Gate::authorize('admin');

        $customer->load(['reservations' => fn($q) => $q->latest()->take(100)->with('room.accommodation')]);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        Gate::authorize('admin');

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        Gate::authorize('admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', '顧客を更新しました。');
    }

    public function destroy(Customer $customer)
    {
        Gate::authorize('admin');

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', '顧客を削除しました。');
    }
}
