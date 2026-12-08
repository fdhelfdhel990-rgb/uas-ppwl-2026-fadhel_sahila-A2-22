<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// /dashboard mengarahkan user ke dashboard sesuai perannya
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('buyer.orders.index');
    }

    public function bacaSemua(Request $request)
    {
        
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function dashboard(Request $request)
    {
        $photos = CarPhoto::with('car.brand')
            ->when($request->merek, fn ($q, $slug) => $q->whereHas('car.brand', fn ($b) => $b->where('slug', $slug)))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $brands = Brand::orderBy('name')->get();

        return view('dashboard', compact('photos', 'brands'));
    }
}
