<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FacebookService
{
    private $pageAccessToken;
    private $pageId;

    public function __construct()
    {
        $this->pageAccessToken = env('FACEBOOK_API_TOKEN');
        $this->pageId = env('FACEBOOK_PAGE_ID');
    }

    public function postPhotoToFacebook($imageUrl, $caption)
    {
        try {
            $url = "https://graph.facebook.com/v24.0/{$this->pageId}/photos";
            
            $response = Http::post($url, [
                'url' => $imageUrl,
                'caption' => $caption,
                'access_token' => $this->pageAccessToken,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Facebook post created successfully', ['post_id' => $data['id'] ?? null]);
                return [
                    'success' => true,
                    'facebook_post_id' => $data['id'] ?? null,
                    'message' => 'Posted to Facebook successfully'
                ];
            } else {
                $error = $response->json();
                Log::error('Facebook API error', ['error' => $error]);
                return [
                    'success' => false,
                    'error' => $error['error']['message'] ?? 'Unknown Facebook API error'
                ];
            }
        } catch (\Exception $e) {
            Log::error('Facebook service error', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => 'Failed to post to Facebook: ' . $e->getMessage()
            ];
        }
    }

    public function getPageId()
    {
        return $this->pageId;
    }
}