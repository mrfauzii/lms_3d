<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\QuestionBankCollection;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionBankCollectionController extends Controller
{
    /**
     * Create a new collection.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'visibility' => ['required', 'in:private,shared'],
        ]);

        QuestionBankCollection::create([
            'course_id' => $validated['course_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'owner_id' => Auth::id(),
            'visibility' => $validated['visibility'],
        ]);

        return back()->with('success', "Koleksi \"{$validated['name']}\" berhasil dibuat!");
    }

    /**
     * Update an existing collection.
     */
    public function update(Request $request, QuestionBankCollection $collection)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'visibility' => ['required', 'in:private,shared'],
        ]);

        $collection->update($validated);

        return back()->with('success', "Koleksi \"{$collection->name}\" berhasil diperbarui!");
    }

    /**
     * Delete a collection. Questions inside are moved to uncategorized (collection_id = null).
     */
    public function destroy(QuestionBankCollection $collection)
    {
        $name = $collection->name;
        $questionCount = $collection->questions()->count();

        // Set collection_id to null for all questions in this collection
        $collection->questions()->update(['collection_id' => null]);

        $collection->delete();

        $msg = "Koleksi \"{$name}\" berhasil dihapus.";
        if ($questionCount > 0) {
            $msg .= " {$questionCount} soal dipindahkan ke Tanpa Koleksi.";
        }

        return back()->with('success', $msg);
    }
}
