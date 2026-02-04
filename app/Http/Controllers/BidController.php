<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Item;
use Illuminate\Http\Request;

class BidController extends Controller
{
    public function store(Request $request, $itemId)
    {
        // Récupérer l'item
        $item = Item::findOrFail($itemId);

        // Déterminer le minimum requis : prix de départ ou dernière enchère
        $minBid = max(
            $item->starting_price,
            $item->bids()->max('amount') ?? 0
        );

        // Validation
        $request->validate([
            'amount' => 'required|numeric|min:' . $minBid,
        ]);

        // Enregistrer l'enchère
        Bid::create([
            'item_id' => $itemId,
            'user_id' => auth()->id(),
            'amount' => $request->amount,
        ]);

        // Redirection vers la page détail avec message flash
        return redirect()->route('items.show', $itemId)
            ->with('success', 'Votre enchère a été placée !');
    }
        // On récupère toutes les enchères de l’utilisateur connecté, avec les infos de l’item associé.
    public function userBids()
{
    $bids = Bid::with('item')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('bids.user', compact('bids'));
}

}



















//<?php

//namespace App\Http\Controllers;

//use App\Models\Bid;
//use App\Models\Item;
//use Illuminate\Http\Request;

//class BidController extends Controller
//{
   // public function store(Request $request, $itemId)
    //{
    
       // $request->validate([
         //   'amount' => 'required|numeric|min:1',
        //]);

       // Bid::create([
          //  'item_id' => $itemId,
          //  'user_id' => auth()->id(), // l'utilisateur connecté
          //  'amount' => $request->amount,
      //  ]);

     //   return redirect()->back()->with('success', 'Votre enchère a été placée !');
   // }
        
//}

