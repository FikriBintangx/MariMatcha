<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('orders');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%')
                ->orWhere('phone', 'like', '%' . $request->search . '%');
        }

        $customers = $query->orderBy('total_spent', 'desc')->paginate(10);
        
        $totalCustomers = Customer::count();
        $thisMonth = Customer::where('created_at', '>=', now()->startOfMonth())->count();
        $churnRate = $totalCustomers > 0 ? round((($totalCustomers - $thisMonth) / $totalCustomers) * 1.5, 1) : 0; // Simulated/Est churn

        return view('admin.customers.index', compact('customers', 'totalCustomers', 'thisMonth', 'churnRate'));
    }

    public function show(Customer $customer)
    {
        $customer->load(['orders' => fn($q) => $q->latest()->take(10)]);
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $customer->update($request->all());
        return redirect()->route('admin.customers.index')->with('success', 'Customer updated!');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted!');
    }
}
