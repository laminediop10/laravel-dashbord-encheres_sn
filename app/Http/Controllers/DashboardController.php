<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Bid;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Stats
        $totalBids  = $user->bids()->count();
        $totalItems = Item::count();
        $lastBid    = $user->bids()->latest()->first();

        // ==============================
        // Graphique 1 : Mes enchères par JOUR
        // ==============================
        $bidsByDay = $user->bids()
            ->selectRaw("DATE(created_at) as day, COUNT(*) as count")
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $days = $bidsByDay->pluck('day')
            ->map(fn($d) => Carbon::parse($d)->format('d/m/Y')); // format : 04/02/2026
        $bidsCount = $bidsByDay->pluck('count');

        // ==============================
        // Graphique 2 : Top items
        // ==============================
        $topItems = Bid::selectRaw('item_id, COUNT(*) as total')
            ->with('item')
            ->groupBy('item_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $itemLabels = $topItems->map(fn($b) => $b->item->name);
        $itemCounts = $topItems->pluck('total');

        return view('dashboard', compact(
            'totalBids',
            'totalItems',
            'lastBid',
            'days',
            'bidsCount',
            'itemLabels',
            'itemCounts'
        ));
    }
}





