<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Peserta;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function getDailyPesertaTotals()
    {
        $min = Peserta::min('created_at');
        $max = Peserta::max('created_at');

        if (!$min || !$max) {
            return response()->json([]);
        }

        $start = Carbon::parse($min)->startOfDay();
        $end = Carbon::parse($max)->endOfDay();

        $counts = Peserta::whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $result = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $d = $date->toDateString();
            $result[] = [
                'date' => $d,
                'total' => (int) ($counts->get($d) ?? 0),
            ];
        }

        return collect($result);
    }

    public function index()
    {
        return view('admin.dashboard', [
            // 'registrationData'       => $this->getDailyPesertaTotals(),
            'registrationData'       => [70, 45, 32, 50, 49, 60, 70],
            'totalEvents'       => Event::count(),
            'recentEvents'      => Event::latest()->take(5)->get(),
            'upcomingEvents'    => Event::whereDate('tanggal_mulai', '>=', Carbon::today())->get(),
            'totalParticipants' => 0, // nanti dari tabel peserta
        ]);
    }
}
