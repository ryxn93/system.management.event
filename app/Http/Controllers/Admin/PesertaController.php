<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Peserta;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Request;

class PesertaController extends Controller
{
    public function index()
    {
        // $events = Event::query()->orderBy("created_at","desc")->paginate(10);
        $events = Event::latest()->get();
        // return view('admin.event.index', [
        //     'events' => (Event::latest()->get())
        // ]);
        return view("admin.peserta.index", compact("events"));
    }

    public function create()
    {
        return view('admin.peserta.create');
    }

    public function store(Request $request)
    {
        Event::create($request->getAllowedHttpMethodOverride());
        return redirect()->route('admin.peserta.index');
    }
    // public function getDailyPesertaTotals(Request $request)
    // {
    //     $min = Peserta::min('created_at');
    //     $max = Peserta::max('created_at');

    //     if (!$min || !$max) {
    //         return response()->json([]);
    //     }

    //     $start = Carbon::parse($min)->startOfDay();
    //     $end = Carbon::parse($max)->endOfDay();

    //     $counts = Peserta::whereBetween('created_at', [$start, $end])
    //         ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
    //         ->groupBy('date')
    //         ->orderBy('date')
    //         ->pluck('total', 'date');

    //     $result = [];
    //     for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
    //         $d = $date->toDateString();
    //         $result[] = [
    //             'date' => $d,
    //             'total' => (int) ($counts->get($d) ?? 0),
    //         ];
    //     }

    //     // return response()->json($result);
    //     return view('admin.dashboard', [
    //         'registrationData' => $result,
    //     ]);
    // }
}
