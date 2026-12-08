<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Services\InquiryStorageService;
use App\Services\MinecraftStatusService;
use App\Services\PortfolioDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(
        private readonly PortfolioDataService $portfolioData,
        private readonly MinecraftStatusService $minecraftStatus,
        private readonly InquiryStorageService $inquiryStorage,
    ) {}

    public function index(Request $request): View
    {
        $categories = $this->portfolioData->categories();
        $requestedCategory = (string) $request->query('kategori', 'semua');
        $activeCategory = array_key_exists($requestedCategory, $categories) ? $requestedCategory : 'semua';

        return view('portfolio.index', [
            'owner' => $this->portfolioData->owner(),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'projects' => $this->portfolioData->filterProjects($activeCategory),
            'allProjectsCount' => count($this->portfolioData->allProjects()),
            'architectures' => $this->portfolioData->architectures(),
            'stackGroups' => $this->portfolioData->stackGroups(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = $this->portfolioData->findProjectBySlug($slug);
        abort_if($project === null, 404);

        $adjacent = $this->portfolioData->adjacentProjects($slug);

        return view('portfolio.show', [
            'owner' => $this->portfolioData->owner(),
            'project' => $project,
            'previousProject' => $adjacent['previous'],
            'nextProject' => $adjacent['next'],
        ]);
    }

    public function serverStatus(Request $request): JsonResponse
    {
        return response()
            ->json($this->minecraftStatus->getStatus(! $request->boolean('refresh')))
            ->header('Cache-Control', 'no-store, max-age=0');
    }

    public function storeInquiry(StoreInquiryRequest $request): JsonResponse|RedirectResponse
    {
        $saved = $this->inquiryStorage->store(
            $request->validated(),
            $request->ip()
        );

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Pesan Anda telah tersimpan. Terima kasih telah menghubungi pengelola LokaKala Network.',
                'reference_code' => $saved['reference_code'],
            ], 201);
        }

        return redirect()
            ->to(route('portfolio.home').'#kontak')
            ->with('inquiry_success', [
                'message' => 'Pesan Anda telah tersimpan. Terima kasih telah menghubungi pengelola LokaKala Network.',
                'reference_code' => $saved['reference_code'],
            ]);
    }
}
