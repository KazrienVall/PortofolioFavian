<?php

namespace App\Services;

class PortfolioDataService
{
    public function owner(): array
    {
        return config('portfolio.owner', []);
    }

    public function categories(): array
    {
        return config('portfolio.categories', []);
    }

    public function allProjects(): array
    {
        return config('portfolio.projects', []);
    }

    public function filterProjects(?string $category = null): array
    {
        $projects = $this->allProjects();

        if (! $category || $category === 'semua') {
            return $projects;
        }

        return array_values(array_filter(
            $projects,
            fn (array $project): bool => ($project['category'] ?? '') === $category
        ));
    }

    public function findProjectBySlug(string $slug): ?array
    {
        foreach ($this->allProjects() as $project) {
            if (($project['slug'] ?? '') === $slug) {
                return $project;
            }
        }

        return null;
    }

    public function adjacentProjects(string $slug): array
    {
        $projects = array_values($this->allProjects());
        $count = count($projects);

        foreach ($projects as $index => $project) {
            if (($project['slug'] ?? '') === $slug) {
                return [
                    'previous' => $index > 0 ? $projects[$index - 1] : null,
                    'next' => $index < $count - 1 ? $projects[$index + 1] : null,
                ];
            }
        }

        return ['previous' => null, 'next' => null];
    }

    public function architectures(): array
    {
        return config('portfolio.architectures', []);
    }

    public function stackGroups(): array
    {
        return config('portfolio.stack_groups', []);
    }
}
