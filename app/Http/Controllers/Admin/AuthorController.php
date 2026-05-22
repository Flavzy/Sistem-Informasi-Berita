<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::with('user')->withCount('articles')->get();
        return view('admin.authors.index', compact('authors'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.authors.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:authors,email',
            'bio' => 'nullable|string',
            'position' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $avatarPath = '/storage/' . $avatarPath;
        }

        Author::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'email' => $request->email,
            'bio' => $request->bio,
            'position' => $request->position ?? 'Reporter',
            'avatar' => $avatarPath,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.authors.index')->with('success', 'Penulis berhasil ditambahkan.');
    }

    public function edit(Author $author)
    {
        $users = User::all();
        return view('admin.authors.edit', compact('author', 'users'));
    }

    public function update(Request $request, Author $author)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:authors,email,' . $author->id,
            'bio' => 'nullable|string',
            'position' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $avatarPath = $author->avatar;
        if ($request->hasFile('avatar')) {
            if ($author->avatar && str_starts_with($author->avatar, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $author->avatar));
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $avatarPath = '/storage/' . $avatarPath;
        }

        $author->update([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'email' => $request->email,
            'bio' => $request->bio,
            'position' => $request->position ?? 'Reporter',
            'avatar' => $avatarPath,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.authors.index')->with('success', 'Data penulis berhasil diperbarui.');
    }

    public function destroy(Author $author)
    {
        if ($author->avatar && str_starts_with($author->avatar, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $author->avatar));
        }
        $author->delete();
        return redirect()->route('admin.authors.index')->with('success', 'Penulis berhasil dihapus.');
    }
}
