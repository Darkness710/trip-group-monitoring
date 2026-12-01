<?php

namespace App\Http\Controllers;

use App\Models\group;
use App\Models\todo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class todoController extends Controller
{
    public function index(Request $request)
    {
        $activities = Todo::with('group')   // HARUS SAMA: relasi group() di model
            ->when($request->filled('grup_id'), fn($q) => $q->where('grup_id', $request->grup_id))
            ->when($request->filled('q'), fn($q) => $q->where('activity', 'like', '%' . $request->q . '%'))
            ->orderBy('activity_date')
            ->orderBy('activity_time')
            ->paginate(10)            // BARU: 10 data per halaman, ubah angkanya sesuai selera
            ->withQueryString();      // BARU: filter Cari dan Grup tetap terbawa saat pindah halaman

        $groups = Group::orderBy('group_name')->get();

        return view('todo', compact('activities', 'groups'));
    }

    public function create()
    {
        $groups = Group::orderBy('group_name')->get();

        return view('cgData.todo-create', compact('groups'));
    }

    public function edit(Todo $todo)
    {
        $groups = Group::orderBy('group_name')->get();   // HARUS SAMA dengan yang di index()

        return view('cgData.todo-edit', compact('todo', 'groups'));   // HARUS SAMA: nama file view form edit
    }

    public function update(Request $request, Todo $todo)
    {
        $data = $request->validate([
            'grup_id'       => ['required', 'exists:grup,id'],   // HARUS SAMA: tabel grup, kolom grup_id
            'activity_date' => ['required', 'date'],
            'activity_time' => ['required', 'date_format:H:i'],
            'activity'      => ['required', 'string', 'max:255'],
        ]);

        // Cek bentrok, tapi abaikan data yang sedang diedit
        $sudahAda = Todo::where('grup_id', $data['grup_id'])
            ->whereDate('activity_date', $data['activity_date'])
            ->where('activity_time', $data['activity_time'])
            ->where('id', '!=', $todo->id)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'activity_time' => "Sudah ada kegiatan pada {$data['activity_date']} jam {$data['activity_time']} untuk grup tersebut.",
            ]);
        }

        $todo->update($data);

        return redirect()->route('todo')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function store(Request $request)
    {


        $request->validate([
            'activities'                 => ['required', 'array', 'min:1'],
            'activities.*.grup_id'       => ['required', 'exists:grup,id'],
            'activities.*.activity_date' => ['required', 'date'],
            'activities.*.activity_time' => ['required', 'date_format:H:i'],
            'activities.*.activity'      => ['required', 'string', 'max:255'],
        ], [
            'activities.required' => 'Isi minimal satu kegiatan.',
        ]);

        $rows = collect($request->activities);

        // Satu grup tidak boleh punya dua kegiatan di tanggal dan waktu yang sama (di dalam form)
        $duplikatForm = $rows
            ->groupBy(fn($r) => $r['grup_id'] . '|' . $r['activity_date'] . '|' . $r['activity_time'])
            ->filter(fn($g) => $g->count() > 1);

        if ($duplikatForm->isNotEmpty()) {
            return back()->withInput()
                ->withErrors(['activities' => 'Ada grup yang punya kegiatan di tanggal dan waktu yang sama.']);
        }

        // Cek bentrok dengan data yang sudah ada di database
        foreach ($rows as $r) {
            $sudahAda = Todo::where('grup_id', $r['grup_id'])
                ->whereDate('activity_date', $r['activity_date'])
                ->where('activity_time', $r['activity_time'])
                ->exists();

            if ($sudahAda) {
                return back()->withInput()->withErrors([
                    'activities' => "Sudah ada kegiatan pada {$r['activity_date']} jam {$r['activity_time']} untuk grup tersebut.",
                ]);
            }
        }

        try {
            DB::transaction(function () use ($rows) {
                foreach ($rows as $r) {
                    Todo::create([
                        'grup_id'       => $r['grup_id'],
                        'activity_date' => $r['activity_date'],
                        'activity_time' => $r['activity_time'],
                        'activity'      => $r['activity'],
                    ]);
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()
                ->withErrors(['activities' => 'Gagal menyimpan: ' . $e->getMessage()]);
        }
        return redirect()->route('todo')->with('success', 'Berhasil disimpan');
    }
    public function destroy(todo $todo)
    {
        $todo->delete();

        return redirect()->route('todo')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
