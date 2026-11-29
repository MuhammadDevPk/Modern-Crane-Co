<?php

declare(strict_types=1);

use App\Http\Controllers\Api\CraneDesignController;
use Illuminate\Support\Facades\Route;

Route::post('/drawings/generate', [CraneDesignController::class, 'generate'])->name('api.drawings.generate');

Route::get('/designs', [CraneDesignController::class, 'index'])->name('api.designs.index');
Route::post('/designs', [CraneDesignController::class, 'store'])->name('api.designs.store');
Route::get('/designs/{craneDesign}', [CraneDesignController::class, 'show'])->name('api.designs.show');
Route::put('/designs/{craneDesign}', [CraneDesignController::class, 'update'])->name('api.designs.update');
Route::delete('/designs/{craneDesign}', [CraneDesignController::class, 'destroy'])->name('api.designs.destroy');
