<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    /**
     * Menampilkan halaman general settings.
     */
    public function index()
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Admin.');
        }

        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    /**
     * Update general settings.
     */
    public function update(Request $request)
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_address' => 'required|string|max:255',
            'store_phone' => 'required|string|max:255',
            'receipt_footer' => 'nullable|string|max:255',
            'tax_rate' => 'required|numeric|min:0|max:100',
        ]);

        foreach ($validated as $key => $value) {
            \App\Models\Setting::set($key, $value);
        }

        return redirect()->route('settings.index')->with('success', __('settings.updated_success', ['default' => 'Pengaturan berhasil diperbarui.']));
    }

    /**
     * Menampilkan halaman maintenance (Reset Demo Data).
     */
    public function maintenance()
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Admin.');
        }

        return view('settings.maintenance');
    }

    /**
     * Melakukan aksi penghapusan transaksi demo.
     */
    public function resetDemoData(Request $request)
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'password' => 'required|string',
            'confirm_text' => 'required|string|in:RESET',
        ], [
            'confirm_text.in' => __('settings.reset_confirmation_error', ['default' => 'Anda harus mengetik "RESET" persis dengan huruf besar untuk mengonfirmasi.']),
            'password.required' => __('transaction.password_required', ['default' => 'Password dibutuhkan.']),
        ]);

        if (!Hash::check($request->password, auth()->user()->password)) {
            return back()->withErrors(['password' => __('transaction.password_incorrect')])->withInput();
        }

        try {
            DB::transaction(function () {
                \App\Models\TransactionItem::query()->delete();
                \App\Models\Transaction::query()->delete();
            });
            
            Log::info('Demo data reset performed by Admin: ' . auth()->user()->email);

            return redirect()->route('settings.maintenance')->with('success', __('settings.reset_success', ['default' => 'Seluruh data transaksi demo berhasil di-reset.']));
        } catch (\Exception $e) {
            Log::error('Demo data reset failed: ' . $e->getMessage());
            return back()->withErrors(['error' => __('settings.reset_failed', ['default' => 'Gagal me-reset data: ']) . $e->getMessage()]);
        }
    }
}
