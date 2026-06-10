<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class BlogController extends Controller
{
    private function clearVisitorBlogCache(?string $slug = null): void
    {
        if ($slug) {
            Cache::forget("visitor_blog_{$slug}");
        }
        Cache::forget('visitor_blog_recent_titles');
        Cache::forget('sitemap_xml');
        for ($i = 1; $i <= 20; $i++) {
            Cache::forget("visitor_blogs_page_{$i}");
        }
    }

    public function index()
    {
        $blogs = Blog::all();
        return view('blog.index', compact('blogs'));
    }
    public function create()
    {
        return view('blog.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'detail' => 'required|string',
        ]);
        $blogs = new Blog();
        $blogs->title = $request->title;
        $blogs->slug = Str::slug($request->title);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('blog'), $imageName);
            $blogs->image = 'blog/' . $imageName;
        }

        $blogs->detail = $request->detail;
        $blogs->save();
        $this->clearVisitorBlogCache($blogs->slug);

        return redirect()->route('blog.index')->with('success', 'Blog added successfully!');
    }

    public function edit($id)
    {
        $blogs = Blog::find($id);
        if (!$blogs) {
            return redirect()->back()->with('error', 'Blog not found!');
        }
        return view('blog.edit', compact('blogs'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'detail' => 'required|string',
        ]);

        $blogs = Blog::find($id);
        $blogs->title = $request->title;
        $blogs->slug = Str::slug($request->title);
        $blogs->detail = $request->detail;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('blog'), $imageName);
            $blogs->image = 'blog/' . $imageName;
        } else {
            $blogs->image = $blogs->image;
        }
        $blogs->save();
        $this->clearVisitorBlogCache($blogs->slug);

        return redirect()->back()->with('success', 'Blog updated successfully!');
    }
    public function delete($id)
    {
        $blogs = Blog::find($id);
        if ($blogs) {
            $slug = $blogs->slug;
            $blogs->delete();
            $this->clearVisitorBlogCache($slug);
        }
        return redirect()->route('blog.index')->with('success', 'Blog deleted successfully!');
    }
    public function show($id)
    {
        $blog = Blog::find($id);

        if (!$blog) {
            return redirect()->route('blog.index')->with('error', 'Blog not found!');
        }

        return view('blog.show', compact('blog'));
    }
}
