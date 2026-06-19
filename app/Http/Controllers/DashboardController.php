<?php

namespace App\Http\Controllers;

use App\Models\DigitalFile;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFiles = DigitalFile::count();
        $totalSizeRaw = DigitalFile::sum('size');
        $totalSize = $this->formatBytes($totalSizeRaw);
        
        // Stats for the last 7 days
        $stats = DigitalFile::selectRaw('DATE(created_at) as date, count(*) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        $chartLabels = [];
        $chartData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->translatedFormat('d M');
            $found = $stats->firstWhere('date', $date);
            $chartData[] = $found ? $found->total : 0;
        }
        
        $pendingTasks = 5; 
        $systemAlerts = 2;

        return view('dashboard', compact(
            'totalFiles', 
            'totalSize', 
            'pendingTasks', 
            'systemAlerts',
            'chartLabels',
            'chartData'
        ));
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
