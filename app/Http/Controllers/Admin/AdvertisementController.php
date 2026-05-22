<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    public function index()
    {
        $advertisements = Advertisement::latest()->get();
        return view('admin.advertisements.index', compact('advertisements'));
    }

    public function create()
    {
        return view('admin.advertisements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'position' => 'required|in:header,sidebar,in_article,footer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'code' => 'nullable|string',
            'url' => 'nullable|url',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('ads', 'public');
            $imagePath = '/storage/' . $imagePath;
        }

        Advertisement::create([
            'title' => $request->title,
            'position' => $request->position,
            'image' => $imagePath,
            'code' => $request->code,
            'url' => $request->url,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.advertisements.index')->with('success', 'Iklan berhasil ditambahkan.');
    }

    public function edit(Advertisement $advertisement)
    {
        return view('admin.advertisements.edit', compact('advertisement'));
    }

    public function update(Request $request, Advertisement $advertisement)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'position' => 'required|in:header,sidebar,in_article,footer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'code' => 'nullable|string',
            'url' => 'nullable|url',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $imagePath = $advertisement->image;
        if ($request->hasFile('image')) {
            if ($advertisement->image && str_starts_with($advertisement->image, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $advertisement->image));
            }
            $imagePath = $request->file('image')->store('ads', 'public');
            $imagePath = '/storage/' . $imagePath;
        }

        $advertisement->update([
            'title' => $request->title,
            'position' => $request->position,
            'image' => $imagePath,
            'code' => $request->code,
            'url' => $request->url,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.advertisements.index')->with('success', 'Iklan berhasil diperbarui.');
    }

    public function destroy(Advertisement $advertisement)
    {
        if ($advertisement->image && str_starts_with($advertisement->image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $advertisement->image));
        }
        $advertisement->delete();
        return redirect()->route('admin.advertisements.index')->with('success', 'Iklan berhasil dihapus.');
    }
}
