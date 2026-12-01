<?php

namespace App\Http\Controllers;

use App\Models\group;   // HARUS SAMA: class model sesuai nama file (group.php)
use App\Models\todo;    // HARUS SAMA: class model sesuai nama file (todo.php)
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Tanggal acuan: kosong = hari ini (pakai jam sekarang), diisi = awal hari tanggal itu
        $refDate = $request->filled('date') ? Carbon::parse($request->date)->startOfDay() : today();   // HARUS SAMA: name "date" di form
        $now     = $refDate->isToday() ? now() : $refDate->copy();
        $refStr  = $refDate->toDateString();
        $endStr  = $refDate->copy()->addDays(3)->toDateString();

        // Grup + kegiatan dalam jendela 3 hari, sudah urut
        $groups = group::query()
            ->when($request->filled('q'), fn ($q) => $q->where('group_name', 'like', '%' . $request->q . '%'))   // HARUS SAMA: name "q", kolom group_name
            ->when($request->filled('supervisor'), fn ($q) => $q->where('supervisor', $request->supervisor))    // HARUS SAMA: name "supervisor", kolom supervisor
            ->with(['activities' => fn ($q) => $q          // HARUS SAMA: relasi activities() di model group
                ->whereDate('activity_date', '>=', $refStr)
                ->whereDate('activity_date', '<=', $endStr)
                ->orderBy('activity_date')
                ->orderBy('activity_time')])
            ->get();

        $startOf = fn ($a) => Carbon::parse($a->activity_date->toDateString() . ' ' . $a->activity_time);   // HARUS SAMA: kolom activity_date, activity_time
        $dateOf  = fn ($a) => $a->activity_date->toDateString();

        $cards = collect();

        foreach ($groups as $g) {
            $acts = $g->activities;

            // Aturan 1: tidak ada kegiatan dalam 3 hari -> sembunyikan grup
            if ($acts->isEmpty()) continue;

            $todayActs = $acts->filter(fn ($a) => $dateOf($a) === $refStr)->values();

            // Aturan 2: hari ini kosong -> Free Program
            if ($todayActs->isEmpty()) {
                $cards->push(['group' => $g, 'free' => true, 'activity' => 'Free Program', 'at' => $refDate, 'diff' => PHP_INT_MAX]);
                continue;
            }

            // Aturan 3 dan 5: yang tampil = kegiatan terakhir yang sudah lewat, kalau belum ada ya yang paling awal
            $past     = $todayActs->filter(fn ($a) => $startOf($a)->lte($now))->last();
            $upcoming = $todayActs->first(fn ($a) => $startOf($a)->gt($now));

            if ($past) {
                $hasNext = $upcoming || $acts->contains(fn ($a) => $dateOf($a) > $refStr);

                // Aturan 4: tidak ada kegiatan lain dalam 3 hari dan sudah lewat 4 jam -> sembunyikan
                if (! $hasNext && $now->gte($startOf($past)->copy()->addHours(4))) continue;

                $current = $past;
            } else {
                $current = $upcoming;
            }

            $at = $startOf($current);
            $cards->push(['group' => $g, 'free' => false, 'activity' => $current->activity, 'at' => $at, 'diff' => abs($now->diffInMinutes($at, false))]);
        }

        // Filter kegiatan dipakai pada kegiatan yang sedang tampil
        if ($request->filled('activity')) {   // HARUS SAMA: name "activity" di form
            $cards = $cards->filter(fn ($c) => $c['activity'] === $request->activity);
        }

        // Terdekat paling atas, Free Program di paling bawah
        $cards = $cards->sortBy([['diff', 'asc'], [fn ($c) => $c['group']->group_name, 'asc']])->values();

        $supervisors = group::whereNotNull('supervisor')->distinct()->orderBy('supervisor')->pluck('supervisor');
        $activityOptions = todo::distinct()->orderBy('activity')->pluck('activity');

        return view('dashboard', compact('cards', 'supervisors', 'activityOptions', 'refDate'));   // HARUS SAMA: view 'dashboard' dan semua nama variabel
    }
}