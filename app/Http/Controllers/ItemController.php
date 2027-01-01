<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function handlePath(String $path)
    {
        return str_ends_with($path, '.jpg') 
            ? view('items.image', ['item' => Auth::user()->userItem($path)])
            : view('items.directory', ['items' => Auth::user()->userItem($path)->childItems]);
    }
}