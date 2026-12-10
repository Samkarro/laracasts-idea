<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIdeaRequest;
use App\IdeaStatus;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $ideas = $user
            ->ideas()
            ->when(in_array($request->status, IdeaStatus::values()), fn($query) => $query->where('status', $request->status))
            ->latest()
            ->get();

        return view('idea.index', [
            'ideas' => $ideas,
            'statusCounts' => Idea::statusCounts($user),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): void
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIdeaRequest $request)
    {
        /** @var User user */
        $user = Auth::user();
        $user->ideas()->create($request->validated());

        return to_route('idea.index')->with('success', 'idea created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        /** @var User $user */
        $user = Auth::user();

        // if (!$idea->belongsTo($user)) {
        //     return abort(404);
        // }

        return view('idea.show', [
            'idea' => $idea
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Idea $idea): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        // AUTH!!!
        $idea->delete();

        return to_route('idea.index');
    }
}
