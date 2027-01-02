<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    /**
     * Display either an image or the current directories children
     */
    public function handlePath(String $path)
    {
        return str_ends_with($path, '.jpg') 
            ? view('items.image', ['item' => Auth::user()->userItem($path)])
            : view('items.directory', ['items' => Auth::user()->userItem($path)->childItems]);
    }

    /**
     * Save an upload image to the db
     */
    public function store(StoreItemRequest $request)
    {
        dd($request->file('item_image'));
    }
}