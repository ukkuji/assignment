<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $services = [
            [
                'name' => 'Web Development',
                'description' => 'Pembuatan website responsif untuk kebutuhan bisnis dan portofolio.',
                'price' => 1500000,
                'category' => 'Development',
            ],
            [
                'name' => 'UI/UX Design',
                'description' => 'Perancangan tampilan dan alur pengguna yang rapi, jelas, dan mudah digunakan.',
                'price' => 900000,
                'category' => 'Design',
            ],
            [
                'name' => 'API Integration',
                'description' => 'Integrasi aplikasi dengan layanan pihak ketiga melalui endpoint API.',
                'price' => 1200000,
                'category' => 'Backend',
            ],
        ];

        return response()->json([
            'status' => 'success',
            'data' => $services,
        ]);
    }
}
