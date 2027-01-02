<?php

namespace App\Http\Controllers;

use App\Models\Item;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard', ['items' => Item::all()]);
    }
}
