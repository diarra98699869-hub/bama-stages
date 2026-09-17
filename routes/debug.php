<?php
// Routes de debug - À AJOUTER dans routes/web.php si nécessaire
// Pour accéder: http://localhost:8000/debug/...

use Illuminate\Support\Facades\Route;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Support\Facades\DB;

Route::prefix('debug')->group(function () {
    // Endpoint pour log la requête POST
    Route::post('/store-offre-debug', function (\Illuminate\Http\Request $request) {
        $log = "=== REQUEST DEBUG ===\n";
        $log .= "URL: " . $request->url() . "\n";
        $log .= "Method: " . $request->method() . "\n";
        $log .= "User: " . auth()->id() . "\n";
        $log .= "Input:\n";
        foreach ($request->all() as $key => $value) {
            if ($key !== '_token') {
                $log .= "  $key: " . substr($value, 0, 100) . "\n";
            }
        }
        
        \Illuminate\Support\Facades\Log::debug($log);
        
        return response()->json(['logged' => true]);
    });
    
    // Endpoint pour voir les offres
    Route::get('/offres', function () {
        $offres = Offre::with('entreprise')->latest()->take(10)->get();
        return response()->json($offres);
    });
    
    // Endpoint pour voir les logs
    Route::get('/logs', function () {
        $file = storage_path('logs/laravel.log');
        if (file_exists($file)) {
            $lines = array_slice(file($file), -50);
            return response()->json(['logs' => $lines]);
        }
        return response()->json(['logs' => []]);
    });
});
