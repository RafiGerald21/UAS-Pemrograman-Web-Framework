<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'user', 'details.book'])
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'borrowing_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrowing_date'],
            'books' => ['required', 'array', 'min:1'],
            'books.*.book_id' => ['required', 'exists:books,id'],
            'books.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'member_id.required' => 'Anggota peminjam wajib dipilih.',
            'due_date.after_or_equal' => 'Tanggal jatuh tempo tidak boleh lebih awal dari tanggal pinjam.',
            'books.required' => 'Minimal pilih 1 buku untuk dipinjam.',
            'books.*.book_id.required' => 'Buku wajib dipilih.',
            'books.*.quantity.min' => 'Jumlah pinjam minimal 1 eksemplar.',
        ]);

        // Gabungkan jumlah jika buku yang sama dipilih lebih dari satu baris
        $requestedItems = [];
        foreach ($validated['books'] as $item) {
            $bookId = (int) $item['book_id'];
            $qty = (int) $item['quantity'];
            $requestedItems[$bookId] = ($requestedItems[$bookId] ?? 0) + $qty;
        }

        DB::transaction(function () use ($validated, $requestedItems) {
            // Kunci baris buku selama transaksi agar pengecekan stok akurat
            $books = Book::whereIn('id', array_keys($requestedItems))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Cek ketersediaan stok tiap buku
            foreach ($requestedItems as $bookId => $qty) {
                $book = $books->get($bookId);

                if (! $book || $book->stock < $qty) {
                    $available = $book ? $book->stock : 0;
                    $title = $book ? $book->title : 'Buku tidak ditemukan';

                    throw ValidationException::withMessages([
                        'books' => "Stok buku \"{$title}\" tidak mencukupi (tersedia: {$available}, diminta: {$qty}).",
                    ]);
                }
            }

            // Simpan transaksi peminjaman dan catat petugas yang sedang login
            $borrowing = Borrowing::create([
                'user_id' => Auth::id(),
                'member_id' => $validated['member_id'],
                'borrowing_date' => $validated['borrowing_date'],
                'due_date' => $validated['due_date'],
                'return_date' => null,
                'status' => 'borrowed',
            ]);

            // Simpan detail buku yang dipinjam dan kurangi stok otomatis
            foreach ($requestedItems as $bookId => $qty) {
                $borrowing->details()->create([
                    'book_id' => $bookId,
                    'quantity' => $qty,
                ]);

                $books->get($bookId)->decrement('stock', $qty);
            }
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil dicatat dan stok buku otomatis berkurang.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'user', 'details.book']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return back()->with('error', 'Transaksi peminjaman ini sudah dikembalikan sebelumnya.');
        }

        $returnDate = Carbon::today();

        DB::transaction(function () use ($borrowing, $returnDate) {
            $borrowing->load('details.book');

            foreach ($borrowing->details as $detail) {
                if ($detail->book) {
                    $detail->book->increment('stock', $detail->quantity);
                }
            }

            $borrowing->update([
                'return_date' => $returnDate->toDateString(),
                'status' => 'returned',
            ]);
        });

        $dueDate = Carbon::parse($borrowing->due_date)->startOfDay();
        $lateDays = $returnDate->gt($dueDate) ? (int) $dueDate->diffInDays($returnDate) : 0;

        $message = $lateDays > 0
            ? "Buku berhasil dikembalikan (terlambat {$lateDays} hari) dan stok telah diperbarui."
            : 'Buku berhasil dikembalikan tepat waktu dan stok telah diperbarui.';

        return redirect()->route('borrowings.index')->with('success', $message);
    }
}