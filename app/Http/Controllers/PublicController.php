<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function homepage()
    {
        $items = Item::where('is_accepted', true)->orderBy('created_at', 'desc')->take(6)->get();
        return view('welcome', compact('items'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $items = Item::search($query)->where('is_accepted', true)->orderBy('created_at', 'desc')->paginate(12);
        return view('item.search', compact('items', 'query'));
    }

    public function profile()
    {
        return view('user.profile');
    }

    public function lingua($lang)
    {
        session()->put('locale', $lang);
        return redirect()->back();
    }

    public function aboutUs()
    {
        return view('aboutUs');
    }

    public function service()
    {
        return view('service');
    }
}
