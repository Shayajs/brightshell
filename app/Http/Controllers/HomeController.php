<?php

namespace App\Http\Controllers;

use App\Support\RealisationsRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(protected RealisationsRepository $repo) {}

    public function index(): View
    {
        return view('pages.home');
    }

    public function homesite(Request $request): View|Response
    {
        $data = [
            'websites' => $this->repo->websites(),
            'personal' => $this->repo->personal(),
        ];

        if ($this->wantsHomesitePartial($request)) {
            return response()
                ->view('pages.partials.homesite-content', $data)
                ->header('Cache-Control', 'no-store');
        }

        return view('pages.homesite', $data);
    }

    private function wantsHomesitePartial(Request $request): bool
    {
        if ($request->boolean('partial')) {
            return true;
        }

        return $request->header('X-Brightshell-Partial') === '1';
    }
}
