<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function create()
    {
        return view('item.create');
    }

    public function index()
    {
        $items = Item::where('is_accepted', true)->orderBy('created_at', 'desc')->paginate(12);
        return view('item.index', compact('items'));
    }

    public function show($id)
    {
        $item = Item::findOrFail($id);
        return view('item.show', compact('item'));
    }

    public function category(Category $category)
    {
        $items = Item::where('category_id', $category->id)->where('is_accepted', true)->orderBy('created_at', 'desc')->paginate(12);
        return view('item.category', compact('items', 'category'));
    }

    public function userItem()
    {
        $items = Item::where('revisioned_by', Auth::user()->id)->orderBy('created_at', 'desc')->paginate(12);
        return view('user.item', compact('items'));
    }
    
}
