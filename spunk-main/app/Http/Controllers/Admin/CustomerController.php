<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Customer::withCount('orders')
            ->withSum('orders as total_spent', 'total')
            ->latest();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        return Inertia::render('admin/customers/Index', [
            'customers' => $query->paginate(15)->withQueryString(),
            'filters' => ['search' => $search],
        ]);
    }

    public function show(Customer $customer): Response
    {
        return Inertia::render('admin/customers/Show', [
            'customer' => $customer->loadCount('orders')->loadSum('orders as total_spent', 'total'),
            'orders' => $customer->orders()->with('items')->latest()->paginate(10),
        ]);
    }
}
