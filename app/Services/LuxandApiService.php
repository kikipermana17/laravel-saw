<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Exception\GuzzleException;

class LuxandApiService
{
    private $client;
    private $token;
    private $baseUrl;

    public function __construct()
    {
        $this->client = new Client();
        // $this->token = env('LUXAND_API_TOKEN');
        $this->token = "8f141f887a9340aa96435847b691b124";
        Log::info('Luxand token yang digunakan: ' . $this->token);
        $this->baseUrl = "https://api.luxand.cloud";
    }

    public function daftarkanWajah($nama, $fotoPath)
    {
        try {
            $response = $this->client->post("{$this->baseUrl}/v2/person", [
                'headers' => [
                    'token' => $this->token,
                ],
                'multipart' => [
                    [
                        'name' => 'name',
                        'contents' => $nama
                    ],
                    [
                        'name' => 'photos',
                        'contents' => fopen($fotoPath, 'r'),
                        'filename' => basename($fotoPath),
                    ],
                    [
                        'name' => 'store',
                        'contents' => '1'
                    ],
                    [
                        'name' => 'collections',
                        'contents' => ''
                    ],
                    [
                        'name' => 'unique',
                        'contents' => '0'
                    ]
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('Error mendaftarkan wajah: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Mengenali wajah dalam foto
     */
    public function kenaliWajah($fotoPath)
    {
        try {
            $response = $this->client->post("{$this->baseUrl}/photo/search/v2", [
                'headers' => [
                    'token' => $this->token,
                ],
                'multipart' => [
                    [
                        'name' => 'photo',
                        'contents' => fopen($fotoPath, 'r'),
                        'filename' => basename($fotoPath)
                    ],
                    [
                        'name' => 'collections',
                        'contents' => ''
                    ]
                ]
            ]);
            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('Error mengenali wajah: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Hapus person dari database
     */
    public function hapusWajah($uuid)
    {
        try {
            $response = $this->client->delete("{$this->baseUrl}/person/$uuid", [
                'headers' => [
                    'token' => $this->token,
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('Error menghapus wajah: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Update nama person
     */
    public function updateNamaWajah($uuid, $namaBaru)
    {
        try {
            $response = $this->client->put("{$this->baseUrl}/person/$uuid", [
                'headers' => [
                    'token' => $this->token,
                ],
                'form_params' => [
                    'name' => $namaBaru
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('Error update nama wajah: ' . $e->getMessage());
            return null;
        }
    }
}