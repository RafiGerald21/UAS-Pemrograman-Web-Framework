<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'user', 'details.book'])
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'user', 'details.book']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing)
    {
        // Cegah pengembalian ganda agar stok buku tidak bertambah dua kali
        if ($borrowing->status === 'returned') {
            return back()->with('error', 'Transaksi peminjaman ini sudah dikembalikan sebelumnya.');
        }

        $returnDate = Carbon::today();

        DB::transaction(function () use ($borrowing, $returnDate) {
            $borrowing->load('details.book');

            // Kembalikan stok tiap buku sesuai jumlah yang dipinjam
            foreach ($borrowing->details as $detail) {
                if ($detail->book) {
                    $detail->book->increment('stock', $detail->quantity);
                }
            }

            // Update status dan tanggal pengembalian
            $borrowing->update([
                'return_date' => $returnDate->toDateString(),
                'status' => 'returned',
            ]);
        });

        // Hitung keterlambatan (jika melewati due_date)
        $dueDate = Carbon::parse($borrowing->due_date)->startOfDay();
        $lateDays = $returnDate->gt($dueDate) ? (int) $dueDate->diffInDays($returnDate) : 0;

        $message = $lateDays > 0
            ? "Buku berhasil dikembalikan (terlambat {$lateDays} hari) dan stok telah diperbarui."
            : 'Buku berhasil dikembalikan tepat waktu dan stok telah diperbarui.';

        return redirect()->route('borrowings.index')->with('success', $message);
    }
}