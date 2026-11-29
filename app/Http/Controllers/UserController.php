<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = [
            ['username' => 'admin.vmarquez', 'full_name' => 'Virgilio Marquez Jr.', 'role' => 'Administrator'],
            ['username' => 'joro.soriano', 'full_name' => 'Joro Soriano', 'role' => 'Cashier'],
            ['username' => 'harvey.espenilla', 'full_name' => 'Harvey Espenilla', 'role' => 'Cashier'],
            ['username' => 'marc.deangel', 'full_name' => 'Marc De Angel', 'role' => 'Inventory'],
            ['username' => 'iggy.durana', 'full_name' => 'Iggy Durana', 'role' => 'Manager'],
        ];

        return view('users.index', compact('users'));
    }
}
