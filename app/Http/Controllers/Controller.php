<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Midtrans\Config as MidtransConfig;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function setupMidtrans(): void
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$clientKey = config('midtrans.client_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Validate and apply a manual stock addition from the admin/kasir stock page.
     */
    protected function restockMenu(Request $request): Menu
    {
        $data = $request->validate([
            'menu_id' => ['required', 'exists:menu,id_menu'],
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        $menu = Menu::findOrFail($data['menu_id']);
        $menu->increment('stok', $data['amount']);

        return $menu;
    }
}
