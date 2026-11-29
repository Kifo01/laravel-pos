<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = [
            ['full_name' => 'Julian Gaspar', 'email' => 'julian.gaspar@example.com', 'phone' => '0917 245 8103'],
            ['full_name' => 'Sheuka Magadia', 'email' => 'sheuka.magadia@example.com', 'phone' => '0928 516 7742'],
            ['full_name' => 'Bjork Maniego', 'email' => 'bjork.maniego@example.com', 'phone' => '0995 308 1264'],
            ['full_name' => 'Paul Agapay', 'email' => 'paul.agapay@example.com', 'phone' => '0918 663 4920'],
            ['full_name' => 'Drei Hernandez', 'email' => 'drei.hernandez@example.com', 'phone' => '0906 731 5589'],
        ];

        return view('customers.index', compact('customers'));
    }
}
