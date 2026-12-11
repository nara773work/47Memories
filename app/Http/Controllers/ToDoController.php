<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ToDoController extends Controller
{
    public function index()
    {
        $prefectures = Prefecture::withCount('trips')->get();

        return view('prefectures.index', compact('prefectures'));
    }
}
