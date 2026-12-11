<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $items = Menu::orderBy('nama_menu')->get();

        return view('backend.admin.inventory', compact('items'));
    }

    public function restock(Request $request)
    {
        $menu = $this->restockMenu($request);

        return redirect()->route('admin.inventory')
            ->with('success', 'Stok berhasil ditambahkan untuk ' . $menu->nama_menu);
    }
}
