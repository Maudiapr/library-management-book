<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = trim($request->input('search') ?? '');

        $startOfMonth = now()->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        // Dashboard statistics
        $totalBooks = Book::count();

        $addedBooks = Book::withTrashed()
            ->whereBetween('created_at', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->count();

        $deletedBooks = Book::onlyTrashed()
            ->whereBetween('deleted_at', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->count();

        // Book list and search
        $books = Book::with([
                'authors',
                'category',
                'publisher',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhereHas('authors', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('category', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->get();

            $categories = Category::orderBy('name')->get();

        return view('dashboard', compact(
            'totalBooks',
            'addedBooks',
            'deletedBooks',
            'books',
            'search',
            'categories'
        ));
    }
}