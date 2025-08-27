<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CampaignController extends Controller
{
    // Placeholder controller - will be implemented when needed
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [],
            'message' => 'Campaign controller placeholder'
        ]);
    }
}
