<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;

class PageController extends Controller
{
    public function home(): View
    {
        $featuredProjects = Project::published()
            ->featured()
            ->orderBy('order')
            ->limit(3)
            ->get();

        $services = Service::active()->get();

        $galleryImages = [];
        $galleryDir = public_path('images/gallery');
        if (File::exists($galleryDir)) {
            $files = File::files($galleryDir);
            $galleryImages = collect($files)
                ->filter(fn($file) => in_array(strtolower($file->getExtension()), ['jpg','jpeg','png','webp']))
                ->sortByDesc(fn($file) => $file->getCTime())
                ->take(12)
                ->map(fn($file) => asset('images/gallery/'.$file->getFilename()))
                ->values()
                ->all();
        }

        return view('pages.home', compact('featuredProjects', 'services', 'galleryImages'));
    }

    public function expertise(): View
    {
        return view('pages.expertise');
    }

    public function offres(): View
    {
        $services = Service::active()->get();
        return view('pages.offres', compact('services'));
    }

    public function realisations(): View
    {
        $projects = Project::published()
            ->orderBy('order')
            ->get();

        $industries = Project::getIndustries();

        return view('pages.realisations', compact('projects', 'industries'));
    }

    public function showRealisation(Project $project): View
    {
        if (!$project->is_published) {
            abort(404);
        }

        $relatedProjects = Project::published()
            ->where('id', '!=', $project->id)
            ->where('industry', $project->industry)
            ->limit(3)
            ->get();

        return view('pages.realisation-show', compact('project', 'relatedProjects'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function blog(): View
    {
        $posts = Post::published()
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('pages.blog', compact('posts'));
    }

    public function showPost(Post $post): View
    {
        if (!$post->is_published) {
            abort(404);
        }

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('pages.blog-show', compact('post', 'relatedPosts'));
    }
}
