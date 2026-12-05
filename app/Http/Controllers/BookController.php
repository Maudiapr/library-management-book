<?php

namespace App\Http\Controllers;

use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use Illuminate\Http\JsonResponse;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class BookController extends Controller
{
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('addBook', compact('categories'));
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $authorNames = collect(explode(',', $data['author']))
            ->map(fn($name) => trim($name))
            ->filter(fn($name) => $name !== '')
            ->unique()
            ->values();

        if ($authorNames->isEmpty()) {
            throw ValidationException::withMessages([
                'author' => 'Author must be filled in!',
            ]);
        }

        // Store book cover
        $coverPath = $request->file('cover')
            ->store('covers', 'public');

        if ($coverPath === false) {
            throw new RuntimeException('Failed to upload book cover.');
        }

        try {
            DB::transaction(function () use (
                $data,
                $coverPath,
                $authorNames
            ) {
                // Find or create publisher
                $publisher = Publisher::firstOrCreate([
                    'name' => $data['publisher'],
                ]);

                // Create book
                $book = Book::create([
                    'id_category' => $data['category'],
                    'id_publisher' => $publisher->id_publisher,
                    'title' => $data['title'],
                    'isbn' => $data['isbn'],
                    'publication_year' => $data['publication'],
                    'stock' => $data['quantity'],
                    'description' => $data['description'] ?? null,
                    'cover_path' => $coverPath,
                ]);

                // Find or create authors
                $authorIds = $authorNames
                    ->map(function ($name) {
                        $author = Author::firstOrCreate([
                            'name' => $name,
                        ]);

                        return $author->id_author;
                    })
                    ->all();

                // Associate authors with book
                $book->authors()->attach($authorIds);
            });
        } catch (Throwable $exception) {
            // Remove uploaded cover if database operation fails
            Storage::disk('public')->delete($coverPath);

            throw $exception;
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Book successfully added.');
    }

    public function show(Book $book): JsonResponse
    {
        $book->load([
            'authors',
            'category',
            'publisher',
        ]);

        return response()->json([
            'id_book' => $book->id_book,
            'title' => $book->title,
            'author' => $book->authors
                ->pluck('name')
                ->implode(', '),
            'publisher' => $book->publisher?->name,
            'publication' => $book->publication_year,
            'isbn' => $book->isbn,
            'category' => $book->id_category,
            'category_name' => $book->category?->name,
            'description' => $book->description,
            'quantity' => $book->stock,
            'cover_url' => $book->cover_path
                ? asset('storage/' . $book->cover_path)
                : null,
        ]);
    }

    public function update(
        UpdateBookRequest $request,
        Book $book
    ): RedirectResponse {
        $data = $request->validated();

        $authorNames = collect(explode(',', $data['author']))
            ->map(fn($name) => trim($name))
            ->filter(fn($name) => $name !== '')
            ->unique()
            ->values();

        $oldCoverPath = $book->cover_path;
        $newCoverPath = null;

        // Upload new cover if provided
        if ($request->hasFile('cover')) {
            $newCoverPath = $request->file('cover')
                ->store('covers', 'public');

            if ($newCoverPath === false) {
                throw new RuntimeException(
                    'Failed to upload book cover.'
                );
            }
        }

        try {
            DB::transaction(function () use (
                $book,
                $data,
                $authorNames,
                $newCoverPath
            ) {
                // Find or create publisher
                $publisher = Publisher::firstOrCreate([
                    'name' => $data['publisher'],
                ]);

                // Update book information
                $book->update([
                    'id_category' => $data['category'],
                    'id_publisher' => $publisher->id_publisher,
                    'title' => $data['title'],
                    'isbn' => $data['isbn'],
                    'publication_year' => $data['publication'],
                    'stock' => $data['quantity'],
                    'description' => $data['description'] ?? null,
                    'cover_path' => $newCoverPath ?? $book->cover_path,
                ]);

                // Find or create authors
                $authorIds = $authorNames
                    ->map(function ($name) {
                        return Author::firstOrCreate([
                            'name' => $name,
                        ])->id_author;
                    })
                    ->all();

                // Update book-author relationship
                $book->authors()->sync($authorIds);
            });
        } catch (Throwable $exception) {
            if ($newCoverPath) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $exception;
        }

        // Delete old cover after successful database update
        if ($newCoverPath && $oldCoverPath) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Book successfully updated.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Book successfully deleted.');
    }
}
