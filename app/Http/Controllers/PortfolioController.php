<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        try {
            $assignments = Assignment::latest()->get();
            $databaseReady = true;
        } catch (\Throwable $exception) {
            Log::warning('Assignment data cannot be loaded.', ['message' => $exception->getMessage()]);
            $assignments = new Collection();
            $databaseReady = false;
        }

        return view('home', compact('assignments', 'databaseReady'));
    }
}
