<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class ProjectsController extends Controller
{
    /** @var list<string> */
    private const IMAGE_FIELDS = ['image', 'image_mobile', 'image_seo', 'image_social_media'];

    private const IMAGE_RULE = 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp|max:10240';

    public function index()
    {
        $projects = Projects::query()->orderByDesc('id')->get();

        return view('project.index', compact('projects'));
    }

    public function create()
    {
        return view('project.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatedProjectPayload($request);

        $project = new Projects;
        $this->assignTextFields($project, $validated);

        File::ensureDirectoryExists(public_path('project'));
        $this->applyUploadedImages($request, $project, false);

        $project->save();
        Cache::forget('visitor_projects');
        Cache::forget("visitor_project_{$project->id}");

        return redirect()->route('projects.index')->with('success', 'project added successfully!');
    }

    public function edit($id)
    {
        $project = Projects::find($id);
        if (! $project) {
            return redirect()->back()->with('error', 'Project not found!');
        }

        return view('project.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Projects::find($id);
        if (! $project) {
            return redirect()->back()->with('error', 'Project not found!');
        }

        $validated = $this->validatedProjectPayload($request);

        $this->assignTextFields($project, $validated);

        File::ensureDirectoryExists(public_path('project'));
        $this->applyUploadedImages($request, $project, true);

        $project->save();
        Cache::forget('visitor_projects');
        Cache::forget("visitor_project_{$project->id}");

        return redirect()->back()->with('success', 'Project updated successfully!');
    }

    public function delete($id)
    {
        $project = Projects::find($id);
        if ($project) {
            foreach (self::IMAGE_FIELDS as $field) {
                $this->deletePublicFile($project->{$field});
            }
            Cache::forget("visitor_project_{$project->id}");
            $project->delete();
            Cache::forget('visitor_projects');
        }

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }

    public function show($id)
    {
        $projects = Projects::find($id);

        if (! $projects) {
            return redirect()->route('projects.index')->with('error', 'Project not found!');
        }

        return view('project.show', compact('projects'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedProjectPayload(Request $request): array
    {
        $imageRules = array_fill_keys(self::IMAGE_FIELDS, self::IMAGE_RULE);

        return $request->validate(array_merge([
            'title' => 'required|string|max:255',
            'status' => 'nullable|in:active,inactive',
            'detail' => 'nullable|string',
            'detail_mobile' => 'nullable|string',
            'detail_seo' => 'nullable|string',
            'detail_social_media' => 'nullable|string',
            'platform' => 'required|in:web,mobile,both',
        ], $imageRules));
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function assignTextFields(Projects $project, array $validated): void
    {
        $project->title = $validated['title'];
        $project->status = $validated['status'] ?? 'active';
        $project->detail = $validated['detail'] ?? null;
        $project->detail_mobile = $validated['detail_mobile'] ?? null;
        $project->detail_seo = $validated['detail_seo'] ?? null;
        $project->detail_social_media = $validated['detail_social_media'] ?? null;
        $project->platform = $validated['platform'];
    }

    private function applyUploadedImages(Request $request, Projects $project, bool $replaceExisting): void
    {
        foreach (self::IMAGE_FIELDS as $field) {
            if (! $request->hasFile($field)) {
                continue;
            }
            if ($replaceExisting) {
                $this->deletePublicFile($project->{$field});
            }
            $project->{$field} = $this->storeProjectImage($request->file($field));
        }
    }

    private function storeProjectImage(UploadedFile $file): string
    {
        $imageName = time().'_'.uniqid('', true).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('project'), $imageName);

        return 'project/'.$imageName;
    }

    private function deletePublicFile(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }
        $full = public_path($path);
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
