<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{PrescriptionController, PatientController, ObservationController, CategoryController};
use App\Http\Controllers\SubCategoryController;
use Mpdf\Mpdf;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/any', function () {
    return response()->json([
        'status'=>'success',
        'message'=>'ok'
    ]);
});

Route::post('/prescription/store', [PrescriptionController::class, 'store']);
Route::get('/prescription/history/of/{patient_id}', [PrescriptionController::class, 'history']);
Route::post('/prescription/update', [PrescriptionController::class, 'update']);
Route::get('/prescription/destroy/{id}', [PrescriptionController::class, 'destroy']);

Route::get('/patient/all', [PatientController::class, 'index']);
Route::post('/search/patient', [PatientController::class, 'search']);

Route::post('/category/store', [CategoryController::class, 'storeCategory']);
Route::get('/sub-category-from-category/{id}', [CategoryController::class, 'relatedSubCategory']);
Route::get('/category/all', [CategoryController::class, 'allCategory']);
Route::post('/category/update', [CategoryController::class, 'update']);
Route::get('/category/destroy/{id}', [CategoryController::class, 'destroy']);

Route::post('/sub-category/store', [SubCategoryController::class, 'storeSubCategory']);
Route::post('/sub-category/update', [SubCategoryController::class, 'update']);
Route::get('/sub-category/destroy/{id}', [SubCategoryController::class, 'destroy']);

Route::post('/observation-single/store', [ObservationController::class, 'storeSingle']);
Route::post('/observation-multiple/store', [ObservationController::class, 'storeMultiple']);
Route::get('/observ-by-sub-cat/for-patient/{patient_id}', [ObservationController::class, 'observBySub']);
Route::get('/observation/patient_id/{patient_id}/sub_category_id/{sub_category_id}',
    [ObservationController::class, 'observByPatient']
);
Route::get('/observation/destroy/{id}', [ObservationController::class, 'destroy']);
Route::post('/observation/update', [ObservationController::class, 'update']);

Route::get('/pdf-test', function () {
    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new Mpdf([
        'fontDir' => array_merge($fontDirs, [
            public_path('fonts'),
        ]),
        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'kalpurush.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ],
        ],
        'default_font' => 'kalpurush'
    ]);

    $html = "<h1>বাংলা লেখা টেস্ট</h1><p>এটি একটি পরীক্ষা।</p>";
    $mpdf->WriteHTML($html);

    return response($mpdf->Output('', 'S'))
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename=\"test.pdf\"');
});

