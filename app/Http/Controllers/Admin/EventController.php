<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Symfony\Component\HttpFoundation\Request;

class EventController extends Controller
{
    public function index()
    {
        // $events = Event::query()->orderBy("created_at","desc")->paginate(10);
        $events = Event::latest()->get();
        // return view('admin.event.index', [
        //     'events' => (Event::latest()->get())
        // ]);
        return view("admin.event.index", compact("events"));
    }

    public function create()
    {
        return view('admin.event.create');
    }

    public function store(Request $request)
    {
        Event::create($request->getAllowedHttpMethodOverride());
        return redirect()->route('admin.event.index');
    }
}

