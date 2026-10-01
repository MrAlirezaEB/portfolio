<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Settings\PagesSettings;
use App\Support\JsonLd;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(PagesSettings $pages): Response
    {
        $projects = Project::published()->orderBy('sort_order')->get();

        return Inertia::render('Projects/Index', [
            'page' => ['title' => $pages->projects_title, 'intro' => $pages->projects_intro],
            'projects' => $projects->map->toSummary(),
            'kinds' => Project::KINDS,
            'seo' => Seo::make([
                'title' => $pages->projects_seo_title ?: 'Projects',
                'description' => $pages->projects_seo_description ?: $pages->projects_intro,
                'json_ld' => $projects->map(fn (Project $project) => JsonLd::project($project))->all(),
            ]),
        ]);
    }

    public function show(string $slug): Response
    {
        $project = Project::published()->where('slug', $slug)->firstOrFail();
        $projects = Project::published()->orderBy('sort_order')->orderBy('id')->get();
        // Next by sort order, wrapping to the first.
        $index = $projects->search(fn (Project $p) => $p->is($project));
        $next = $projects->count() > 1 ? $projects->get(($index + 1) % $projects->count()) : null;

        return Inertia::render('Projects/Show', [
            'project' => $project->toDetail(),
            'next' => $next?->toSummary(),
            'seo' => Seo::make([
                'title' => $project->meta_title ?: $project->name,
                'description' => $project->meta_description ?: $project->tagline,
                'image' => $project->og_image ?: $project->hero_image,
                'json_ld' => [
                    JsonLd::project($project),
                    JsonLd::breadcrumbs(['Projects' => '/projects', $project->name => route('projects.show', $project, false)]),
                ],
            ]),
        ]);
    }
}
