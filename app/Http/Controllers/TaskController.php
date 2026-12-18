<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $isAdmin = strtolower((string) $user->role) === 'admin';

        $baseQuery = $isAdmin
            ? Task::with('user')
            : Task::where('user_id', $user->id);

        $total = (clone $baseQuery)->count();
        $selesai = (clone $baseQuery)->where('selesai', true)->count();
        $belum = (clone $baseQuery)->where('selesai', false)->count();

        $status = $request->query('status');
        $query = clone $baseQuery;

        if ($status === 'belum') {
            $query->where('selesai', false);
        } elseif ($status === 'selesai') {
            $query->where('selesai', true);
        }

        $tasks = $query->latest()->latest('id')->paginate(8)->withQueryString();

        return view('tugas.index', compact('tasks', 'total', 'selesai', 'belum', 'status'));
    }

    public function create(): View
    {
        return view('tugas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTask($request, true);
        $validated['user_id'] = Auth::id();

        Task::create($validated);

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Task $task): View
    {
        $this->authorizeTaskAccess($task);

        return view('tugas.edit', compact('task'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTaskAccess($task);

        $validated = $this->validateTask($request, false);
        $task->update($validated);

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorizeTaskAccess($task);

        $task->delete();

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $this->authorizeTaskAccess($task);

        $task->update([
            'selesai' => ! $task->selesai,
        ]);

        $pesan = $task->selesai
            ? 'Tugas ditandai selesai.'
            : 'Tugas ditandai belum selesai.';

        return redirect()->route('tugas.index')->with('success', $pesan);
    }

    private function authorizeTaskAccess(Task $task): void
    {
        $user = Auth::user();

        if (strtolower((string) $user->role) !== 'admin' && $task->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses ke tugas ini.');
        }
    }

    private function validateTask(Request $request, bool $isStore): array
    {
        $tenggatRules = $isStore
            ? ['nullable', 'date', 'after_or_equal:today']
            : ['nullable', 'date'];

        return $request->validate(
            [
                'judul' => ['required', 'string', 'min:3', 'max:100'],
                'deskripsi' => ['nullable', 'string', 'max:500'],
                'prioritas' => ['required', 'in:rendah,sedang,tinggi'],
                'tenggat' => $tenggatRules,
            ],
            [
                'judul.required' => 'Judul tugas wajib diisi.',
                'judul.string' => 'Judul tugas harus berupa teks.',
                'judul.min' => 'Judul tugas minimal 3 karakter.',
                'judul.max' => 'Judul tugas maksimal 100 karakter.',
                'deskripsi.string' => 'Deskripsi harus berupa teks.',
                'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',
                'prioritas.required' => 'Prioritas wajib dipilih.',
                'prioritas.in' => 'Prioritas harus berupa rendah, sedang, atau tinggi.',
                'tenggat.date' => 'Format tanggal tenggat tidak valid.',
                'tenggat.after_or_equal' => 'Tanggal tenggat tidak boleh sebelum hari ini.',
            ]
        );
    }
}
