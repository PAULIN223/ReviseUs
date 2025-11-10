<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Reply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThreadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $threads = Thread::with('user', 'replies')->latest()->paginate(10);
        return view('threads.index', compact('threads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('threads.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Thread::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('threads.index')->with('success', 'Thread créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $thread = Thread::with('user', 'replies.user')->findOrFail($id);
        return view('threads.show', compact('thread'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $thread = Thread::findOrFail($id);
        if ($thread->user_id !== Auth::id()) {
            abort(403);
        }
        return view('threads.edit', compact('thread'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $thread = Thread::findOrFail($id);
        if ($thread->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $thread->update($request->only(['title', 'content']));

        return redirect()->route('threads.show', $thread)->with('success', 'Thread mis à jour!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $thread = Thread::findOrFail($id);
        if ($thread->user_id !== Auth::id()) {
            abort(403);
        }
        $thread->delete();

        return redirect()->route('threads.index')->with('success', 'Thread supprimé!');
    }

    public function storeReply(Request $request, $threadId)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        Reply::create([
            'content' => $request->content,
            'thread_id' => $threadId,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Réponse ajoutée!');
    }
}
