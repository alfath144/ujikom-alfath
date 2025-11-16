<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class UserCategoryController extends Controller
{
    public function index()
    {
        $categories = Kategori::withCount('fotos')
            ->orderBy('nama')
            ->get();

        return view('user.categories.index', compact('categories'));
    }
}
