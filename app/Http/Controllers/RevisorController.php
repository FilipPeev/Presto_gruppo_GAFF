<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Mail\BecomeRevisor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Artisan;

class RevisorController extends Controller
{
    public function index()
    {
        $item_to_revise = Item::where('is_accepted', null)->first();
        return view('revisor.index', compact('item_to_revise'));
    }

    public function accept(Item $item)
    {
        $item->setAccepted(true);
        return redirect()->route('revisor.index')->with('message', "L'articolo $item->title è stato accettato");
    }

    public function reject(Item $item)
    {
        $item->setAccepted(false);
        return redirect()->route('revisor.index')->with('message', "L'articolo $item->title è stato rifiutato");
    }

    public function becomeRevisor()
    {
       Mail::to('amministrazione@gaff.it')->send(new BecomeRevisor(Auth::user()));
         return redirect()->route('homepage')->with('message', 'Hai inviato la tua richiesta per diventare revisore');
    }

    public function makeRevisorStore(User $user)
    {
        Artisan::call('app:make-user-revisor', ['email' => $user->email]);
        return redirect()->route('homepage')->with('message', "L'utente $user->name è diventato revisore");
    }

    public function becomeRevisorStore()
    {
      return view('revisor.request');
    }

    public function revision(Item $item)
    {
        $item->setAccepted(null);
        return redirect()->route('revisor.index')->with('message', "L'articolo $item->title è in revisione");
    }
}
