<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Menampilkan laporan milik user yang sedang login dengan pagination
        $reports = Report::where('user_id', Auth::id())->latest()->paginate(10);
        return view('user.reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.reports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $report = new Report($validatedData);
        $report->user_id = Auth::id(); // Assign user ID
        $report->status = 'pending'; // Default status

        if ($request->hasFile('gambar')) {
            // Simpan gambar ke storage/app/public/reports
            $gambarPath = $request->file('gambar')->store('reports', 'public');
            $report->gambar = $gambarPath;
        }

        $report->save();

        return redirect()->route('user.reports.index')->with('success', 'Laporan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $report = Report::where('user_id', Auth::id())->findOrFail($id);
        return view('user.reports.show', compact('report'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Pastikan hanya user bersangkutan yang bisa edit
        $report = Report::where('user_id', Auth::id())->findOrFail($id);

        // Opsional: cegah edit jika status bukan pending
        if ($report->status !== 'pending') {
            return redirect()->route('user.reports.index')->with('error', 'Laporan yang sudah diproses tidak dapat diedit.');
        }

        return view('user.reports.edit', compact('report'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $report = Report::where('user_id', Auth::id())->findOrFail($id);

        if ($report->status !== 'pending') {
            return redirect()->route('user.reports.index')->with('error', 'Laporan yang sudah diproses tidak dapat diedit.');
        }

        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $report->fill($validatedData);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($report->gambar && Storage::disk('public')->exists($report->gambar)) {
                Storage::disk('public')->delete($report->gambar);
            }

            // Simpan gambar baru
            $gambarPath = $request->file('gambar')->store('reports', 'public');
            $report->gambar = $gambarPath;
        }

        $report->save();

        return redirect()->route('user.reports.index')->with('success', 'Laporan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $report = Report::where('user_id', Auth::id())->findOrFail($id);

        if ($report->status !== 'pending') {
            return redirect()->route('user.reports.index')->with('error', 'Laporan yang sudah diproses tidak dapat dihapus.');
        }

        // Hapus file gambar dari storage
        if ($report->gambar && Storage::disk('public')->exists($report->gambar)) {
            Storage::disk('public')->delete($report->gambar);
        }

        $report->delete();

        return redirect()->route('user.reports.index')->with('success', 'Laporan berhasil dihapus!');
    }
}
