<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\QualityAnalysisService;
use Illuminate\Http\Request;

class QualityWebController extends Controller
{
    protected $qualityService;

    public function __construct(QualityAnalysisService $qualityService)
    {
        $this->qualityService = $qualityService;
    }

    /**
     * Display the quality management dashboard.
     */
    public function index()
    {
        return inertia('Quality/Index');
    }
}
