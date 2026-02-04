<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function show(Item $item)
    {
        // Charger aussi les enchères avec l'utilisateur
        $item->load('bids.user');
        $items = Item::with('bids.user')->get();

        return view('items.show', compact('item'));
    }
     public function index()
    {
        $items = Item::all();
        return view('items.index', compact('items'));
    }

}


