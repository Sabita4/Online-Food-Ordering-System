<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RecommendationController extends Controller
{
            protected $recommendationService;

            public function __construct(RecommendationService $recommendationService)
            {
                        $this->recommendationService = $recommendationService;
            }

            /**
             * Get personalized recommendations for the authenticated user
             */
            public function getPersonalizedRecommendations(Request $request): JsonResponse
            {
                        try {
                                    $user = $request->user();
                                    $limit = $request->get('limit', 10);

                                    $recommendations = $this->recommendationService->getRecommendations($user, $limit);

                                    return response()->json([
                                                'success' => true,
                                                'message' => 'Recommendations retrieved successfully',
                                                'data' => $recommendations,
                                                'total' => $recommendations->count()
                                    ]);
                        } catch (\Exception $e) {
                                    return response()->json([
                                                'success' => false,
                                                'message' => 'Failed to get recommendations',
                                                'error' => $e->getMessage()
                                    ], 500);
                        }
            }

            /**
             * Get trending foods
             */
            public function getTrendingFoods(Request $request): JsonResponse
            {
                        try {
                                    $limit = $request->get('limit', 10);
                                    $trendingFoods = $this->recommendationService->getTrendingFoods($limit);

                                    return response()->json([
                                                'success' => true,
                                                'message' => 'Trending foods retrieved successfully',
                                                'data' => $trendingFoods,
                                                'total' => $trendingFoods->count()
                                    ]);
                        } catch (\Exception $e) {
                                    return response()->json([
                                                'success' => false,
                                                'message' => 'Failed to get trending foods',
                                                'error' => $e->getMessage()
                                    ], 500);
                        }
            }

            /**
             * Get recommendations for new users
             */
            public function getNewUserRecommendations(Request $request): JsonResponse
            {
                        try {
                                    $limit = $request->get('limit', 10);
                                    $recommendations = $this->recommendationService->getNewUserRecommendations($limit);

                                    return response()->json([
                                                'success' => true,
                                                'message' => 'New user recommendations retrieved successfully',
                                                'data' => $recommendations,
                                                'total' => $recommendations->count()
                                    ]);
                        } catch (\Exception $e) {
                                    return response()->json([
                                                'success' => false,
                                                'message' => 'Failed to get new user recommendations',
                                                'error' => $e->getMessage()
                                    ], 500);
                        }
            }

            /**
             * Get recommendations based on a specific food
             */
            public function getSimilarFoods(Request $request, $foodId): JsonResponse
            {
                        try {
                                    $food = \App\Models\Food::findOrFail($foodId);
                                    $limit = $request->get('limit', 5);

                                    // Get foods from the same category
                                    $similarFoods = \App\Models\Food::where('category_id', $food->category_id)
                                                ->where('id', '!=', $food->id)
                                                ->with('category')
                                                ->limit($limit)
                                                ->get();

                                    return response()->json([
                                                'success' => true,
                                                'message' => 'Similar foods retrieved successfully',
                                                'data' => $similarFoods,
                                                'total' => $similarFoods->count()
                                    ]);
                        } catch (\Exception $e) {
                                    return response()->json([
                                                'success' => false,
                                                'message' => 'Failed to get similar foods',
                                                'error' => $e->getMessage()
                                    ], 500);
                        }
            }
}
