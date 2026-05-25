<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Column;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ColumnController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $columns = Column::latest()->get();
        return view('admin.columns.index', compact('columns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.columns.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:columns,slug',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|string|max:500',
            'published_date' => 'required|date',
            'is_active' => 'boolean',
        ]);

        // Auto-generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $validated['is_active'] = $request->has('is_active');

        Column::create($validated);

        return redirect()->route('admin.columns.index')
            ->with('success', 'Kolom berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Column $column)
    {
        return view('admin.columns.show', compact('column'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Column $column)
    {
        return view('admin.columns.edit', compact('column'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Column $column)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:columns,slug,' . $column->id,
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|string|max:500',
            'published_date' => 'required|date',
            'is_active' => 'boolean',
        ]);

        // Auto-generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $validated['is_active'] = $request->has('is_active');

        $column->update($validated);

        return redirect()->route('admin.columns.index')
            ->with('success', 'Kolom berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Column $column)
    {
        $column->delete();

        return redirect()->route('admin.columns.index')
            ->with('success', 'Kolom berhasil dihapus!');
    }
}
