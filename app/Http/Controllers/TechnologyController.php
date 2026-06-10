<?php

namespace App\Http\Controllers;

use App\Models\Technology;
use App\Services\TechnologyService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::all();
        return view('technology.index', compact('technologies'));
    }

    public function create()
    {
        return view('technology.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'detail' => 'required|string',
        ]);

        $technology = new Technology();
        $technology->title = $request->title;
        $technology->slug = Str::slug($request->title);
        $technology->detail = $request->detail;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('technology'), $imageName);
            $technology->image = 'technology/' . $imageName;
        }
        $technology->save();
        TechnologyService::clearCache();
        \Illuminate\Support\Facades\Cache::forget('sitemap_xml');

        return redirect()->route('technology.index')->with('success', 'Technology created successfully.');
    }

    public function show($id)
    {
        $technology = Technology::find($id);
        return view('technology.show', compact('technology'));
    }


    public function edit($id)
    {
        $technology = Technology::find($id);
        return view('technology.edit', compact('technology'));
    }

    public function update(Request $request, Technology $technology)
    {
        $request->validate([
            'title' => 'required|string',
            'detail' => 'required|string',
        ]);

        $id = $request->id;
        $technology = Technology::find($id);
        $technology->title = $request->title;
        $technology->slug = Str::slug($request->title);
        $technology->detail = $request->detail;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('technology'), $imageName);
            $technology->image = 'technology/' . $imageName;
        }
        $technology->save();
        TechnologyService::clearCache();

        return redirect()->route('technology.index')->with('success', 'Technology updated successfully.');
    }

    public function delete($id)
    {
        $technology = Technology::find($id);
        if ($technology) {
            $technology->delete();
            TechnologyService::clearCache();
        }
        return redirect()->route('technology.index')->with('success', 'Technology deleted successfully.');
    }
}
