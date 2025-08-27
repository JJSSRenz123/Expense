<?php

use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/db-conn', function () {
    try {
        DB::connection()->getPdo();
        return "✅ Connected to database successfully!";
    } catch (\Exception $e) {
        return "❌ Could not connect to the database. Error: " . $e->getMessage();
    }
});

Route::get('/', [ExpenseController::class, 'create']);

// POST รับข้อมูลบันทึกรายจ่าย
Route::post('/expenses', [ExpenseController::class, 'save_expenses'])->name('expenses.sql');

Route::get('/filter', [ExpenseController::class, 'filter'])->name('expenses.filter');

Route::post('/income', [ExpenseController::class, 'save_income'])->name('income.sql');

