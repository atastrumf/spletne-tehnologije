<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShowRequest;
use App\Models\Show;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    /**
     * Seznam predstav; neobvezna filtra ?search= in ?genre=.
     */
    public function index(Request $request)
    {
        $shows = Show::with('author')->orderBy('title');

        if ($request->filled('search')) {
            $shows->where('title', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('genre')) {
            $shows->where('genre', $request->genre);
        }

        return $shows->get();
    }

    public function store(ShowRequest $request)
    {
        $show = Show::create($request->validated());

        return response()->json($show->load('author'), 201);
    }

    public function show(Show $show)
    {
        return $show->load('author');
    }
}
