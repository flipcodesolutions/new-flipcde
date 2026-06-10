<?php

namespace App\Http\Controllers;

use App\Models\Services;
use App\Services\ServiceService;
use Illuminate\Http\Request;
use Illuminate\Support\str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Services::all();
        return view('service.index', compact('services'));
    }
    public function create()
    {
        return view('service.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'detail' => 'required|string',
        ]);
        $services = new Services();
        $services->title = $request->title;
        $services->slug = Str::slug($request->title);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('service'), $imageName);
            $services->image = 'service/' . $imageName;
        }
        $services->detail = $request->detail;
        $services->save();
        ServiceService::clearCache();
        \Illuminate\Support\Facades\Cache::forget('sitemap_xml');

        return redirect()->route('service.index')->with('success', 'Services added successfully!');
    }
    public function edit($id)
    {
        $services = Services::find($id);
        if (!$services) {
            return redirect()->back()->with('error', 'Blog not found!');
        }
        return view('service.edit', compact('services'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'detail' => 'required|string',
        ]);
        $services = Services::find($id);
        $services->title = $request->title;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('service'), $imageName);
            $services->image = 'service/' . $imageName;
        }

        $services->detail = $request->detail;
        $services->save();
        ServiceService::clearCache();
        \Illuminate\Support\Facades\Cache::forget("visitor_service_{$services->slug}");
        \Illuminate\Support\Facades\Cache::forget('sitemap_xml');

        return redirect()->back()->with('success', 'Services upated successfully!');
    }
    public function delete($id)
    {
        $services = Services::find($id);
        if ($services) {
            $services->delete();
            ServiceService::clearCache();
        }
        return redirect()->route('service.delete')->with('success', 'Services deleted successfully!');
    }
    public function show($id)
    {
        $services = Services::find($id);

        if (!$services) {
            return redirect()->route('service.index')->with('error', 'Service not found!');
        }

        return view('service.show', compact('services'));
    }
}
