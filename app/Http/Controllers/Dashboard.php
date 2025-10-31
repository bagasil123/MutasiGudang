<?php
namespace App\Http\Controllers;

use App\Models\menu;

class Dashboard extends Controller
{
    public function index()
    {
        $menus = menu::orderBy('urutan', 'asc')->get();
        return view('dashboard', compact('menus'));
    }
}