<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalInvoices = Invoice::count();
        $totalCustomers = Customer::count();
        $totalRevenue = Invoice::sum('total');
        $recentInvoices = Invoice::with('customer')->latest()->take(5)->get();
        $recentCustomers = Customer::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalInvoices',
            'totalCustomers',
            'totalRevenue',
            'recentInvoices',
            'recentCustomers'
        ));
    }
}
