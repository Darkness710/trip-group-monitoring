<?php

namespace App\Http\Controllers;

use App\Models\group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $groups = group::query()   // HARUS SAMA: class model, sesuai "use App\Models\group;" di atas controller
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($w) use ($request) {
                    $w->where('group_name', 'like', '%' . $request->q . '%')   // HARUS SAMA: kolom group_name
                        ->orWhere('supervisor', 'like', '%' . $request->q . '%'); // HARUS SAMA: kolom supervisor
                });
            })
            ->latest()
            ->paginate(10)        // 10 data per halaman
            ->withQueryString();  // kata kunci Cari tetap terbawa saat pindah halaman

        return view('groups', compact('groups'));   // HARUS SAMA: view 'groups' dan variabel $groups
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group_name' => ['required', 'string', 'max:255'],
            'pax'        => ['required', 'integer', 'min:1'],
            'supervisor' => ['required', 'string', 'max:255'],
        ]);

        Group::create($data);

        return redirect()->route('groups')->with('success', 'Grup berhasil ditambahkan.');
    }

    public function show(group $group)   // HARUS SAMA: class model "group" dan nama parameter {group} di route
    {
        $activities = $group->activities()   // HARUS SAMA: relasi activities() di model group
            ->orderBy('activity_date')
            ->orderBy('activity_time')
            ->get();

        return view('cgData.group-show', compact('group', 'activities'));   // HARUS SAMA: nama file group-show.blade.php
    }

    public function edit(group $group)
    {
        return view('cgData.group-edit', compact('group'));   // HARUS SAMA: resources/views/editData/group-edit.blade.php
    }

    public function update(Request $request, group $group)
    {
        $data = $request->validate([
            'group_name' => ['required', 'string', 'max:255'],   // HARUS SAMA: aturan sama dengan store()
            'pax'        => ['required', 'integer', 'min:1'],
            'supervisor' => ['required', 'string', 'max:255'],
        ]);

        $group->update($data);

        return redirect()->route('groups')->with('success', 'Grup berhasil diperbarui.');
    }

    public function destroy(group $group)
    {
        DB::transaction(function () use ($group) {
            $group->activities()->delete();   // hapus kegiatan grup dulu agar tidak kena foreign key
            $group->delete();
        });

        return redirect()->route('groups')->with('success', 'Grup berhasil dihapus.');
    }
}
