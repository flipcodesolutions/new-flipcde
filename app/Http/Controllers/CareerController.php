<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CareerController extends Controller
{

    public function index()
    {
        $careers = Career::all();
        return view('career.index', compact('careers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('career.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'detail' => 'required|string',
        ]);
        $career = new Career();
        $career->title = $request->input('title');
        $career->detail = $request->input('detail');
        $career->slug = Str::slug($request->input('title'));
        $career->status = $request->input('status', 'active');
        $career->save();
        Cache::forget('visitor_careers');

        return redirect()->route('career.index')->with('success', 'Career created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Career $career)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $career = Career::find($id);
        return view('career.edit', compact('career'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Career $career)
    {
        $request->validate([
            'title' => 'required|string',
            'detail' => 'required|string',
        ]);
        $id = $request->id;
        $career = Career::find($id);
        $career->title = $request->input('title');
        $career->detail = $request->input('detail');
        $career->slug = Str::slug($request->input('title'));
        $career->status = $request->input('status', 'active');
        $career->save();
        Cache::forget('visitor_careers');

        return redirect()->route('career.index')->with('success', 'Career updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $career = Career::find($id);
        if (!$career) {
            return redirect()->route('career.index')->with('error', 'Career not found');
        }
        $career->delete();
        Cache::forget('visitor_careers');

        return redirect()->route('career.index')->with('success', 'Career deleted successfully');
    }
}
