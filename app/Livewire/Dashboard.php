<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

// 1. Kita wajib import Model-model yang mau kita hitung datanya
use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;

class Dashboard extends Component
{
    #[Layout('layouts.app')] 
    public function render()
    {
        // 2. Ini logikanya: kita hitung total baris di masing-masing tabel
        $totalProducts = Product::count();
        $totalSales = Sale::count();
        $totalCustomers = Customer::count();

        // 3. Lempar datanya ke view
        return view('livewire.dashboard', [
            'totalProducts' => $totalProducts,
            'totalSales' => $totalSales,
            'totalCustomers' => $totalCustomers,
        ]); 
    }
}