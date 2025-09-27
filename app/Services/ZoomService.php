<?php

namespace App\Services;

use GuzzleHttp\Client;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class ZoomService
{
    private $client;
    private $apiKey;
    private $apiSecret;
    private $baseUrl = 'https://api.zoom.us/v2/';

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = env('ZOOM_API_KEY');
        $this->apiSecret = env('ZOOM_API_SECRET');
    }

    private function generateJWT()
    {
        $payload = [
            'iss' => $this->apiKey,
            'exp' => time() + 3600
        ];

        return JWT::encode($payload, $this->apiSecret, 'HS256');
    }

    public function createMeeting($data)
    {
        $jwt = $this->generateJWT();
        
        $meetingData = [
            'topic' => $data['title'],
            'type' => 2, // Scheduled meeting
            'start_time' => date('c', strtotime($data['start_time'])),
            'duration' => $data['duration'],
            'timezone' => 'Asia/Karachi',
            'settings' => [
                'host_video' => true,
                'participant_video' => true,
                'join_before_host' => false,
                'mute_upon_entry' => true,
                'watermark' => false,
                'use_pmi' => false,
                'approval_type' => 0,
                'audio' => 'both',
                'auto_recording' => 'none'
            ]
        ];

        try {
            $response = $this->client->post($this->baseUrl . 'users/me/meetings', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $jwt,
                    'Content-Type' => 'application/json'
                ],
                'json' => $meetingData
            ]);

            $meeting = json_decode($response->getBody(), true);
            
            return [
                'id' => $meeting['id'],
                'join_url' => $meeting['join_url'],
                'start_url' => $meeting['start_url'],
                'password' => $meeting['password'] ?? null
            ];
            
        } catch (\Exception $e) {
            throw new \Exception('Failed to create Zoom meeting: ' . $e->getMessage());
        }
    }

    public function deleteMeeting($meetingId)
    {
        $jwt = $this->generateJWT();
        
        try {
            $this->client->delete($this->baseUrl . 'meetings/' . $meetingId, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $jwt
                ]
            ]);
            
            return true;
        } catch (\Exception $e) {
            throw new \Exception('Failed to delete Zoom meeting: ' . $e->getMessage());
        }
    }
}