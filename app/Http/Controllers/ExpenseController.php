<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function save_expenses(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category' => 'required|string',
            'description' => 'required|string',
        ]);

        $totalincome = DB::table('income')->sum('amount');
        $totalexpenses = DB::table('expenses')->sum('amount');
        $totalmoney = $totalincome - $totalexpenses;

        if ($request->amount > $totalmoney) {
        return redirect()->back()->with('error', 'ยอดเงินไม่เพียงพอ! คุณสามารถใช้ได้สูงสุด ฿' . number_format($totalmoney, 2));
        }

        DB::insert('
            INSERT INTO expenses (amount, date, category, description)
            VALUES (?, ?, ?, ?)
        ', [
            $request->amount,
            $request->date,
            $request->category,
            $request->description
        ]);

        return redirect('/')->with('success', 'บันทึกรายจ่ายเรียบร้อยแล้ว!');
    }

    public function create()
    {
        $baseQuery = DB::table('expenses');
        $baseQuery1 = DB::table('income');

        $expenses = $baseQuery->clone()->orderBy('date', 'desc')->paginate(8);

        $totalexpenses = $baseQuery->clone()->sum('amount');
        $totalcount = $baseQuery->clone()->count();
        $totalincome = $baseQuery1->clone()->sum('amount');

        $totalFoodDining = $baseQuery->clone()->where('category', 'Food & Dining')->sum('amount');
        $totaltravel = $baseQuery->clone()->where('category', 'Travel expenses')->sum('amount');
        $totalshopping = $baseQuery->clone()->where('category', 'Shopping')->sum('amount');
        $totalhealth = $baseQuery->clone()->where('category', 'Health & Medical')->sum('amount');
        $totalother = $baseQuery->clone()->where('category', 'other')->sum('amount');

        $totalmoney = $totalincome - $totalexpenses;
        
        return view('expenses', [
            'expenses' => $expenses,
            'totalFoodDining' => $totalFoodDining,
            'totalexpenses' => $totalexpenses,
            'totalincome' => $totalincome,
            'totalcount' => $totalcount,
            'totaltravel' => $totaltravel,
            'totalshopping' => $totalshopping,
            'totalhealth' => $totalhealth,
            'totalother' => $totalother,
            'totalmoney' => $totalmoney,
            'month' => null,
            'year' => null,
        ]);
    }

    public function filter(Request $request)
{
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');

    $query = DB::table('expenses');

    if ($startDate && $endDate) {
        $query->whereBetween('date', [$startDate, $endDate]);
    } elseif ($startDate) {
        $query->whereDate('date', '>=', $startDate);
    } elseif ($endDate) {
        $query->whereDate('date', '<=', $endDate);
    }

    $expenses = $query->clone()->orderBy('date', 'desc')->paginate(8);
    $baseQuery1 = DB::table('income');

    $totalexpenses = $query->clone()->sum('amount');
    $totalincome = $baseQuery1->clone()->sum('amount');

    $totalmoney = $totalincome - $totalexpenses;

    $totalcount = $query->clone()->count();
    $totalFoodDining = $query->clone()->where('category', 'Food & Dining')->sum('amount');
    $totaltravel = $query->clone()->where('category', 'Travel expenses')->sum('amount');
    $totalshopping = $query->clone()->where('category', 'Shopping')->sum('amount');
    $totalhealth = $query->clone()->where('category', 'Health & Medical')->sum('amount');
    $totalother = $query->clone()->where('category', 'other')->sum('amount');

    return view('expenses', [
        'expenses' => $expenses,
        'totalFoodDining' => $totalFoodDining,
        'totaltravel' => $totaltravel,
        'totalexpenses' => $totalexpenses,
        'totalincome' => $totalincome,
        'totalshopping' => $totalshopping,
        'totalhealth' => $totalhealth,
        'totalcount' => $totalcount,
        'totalother' => $totalother,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'totalmoney' => $totalmoney,
    ]);
}
    public function save_income(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category' => 'required|string',
            'description' => 'required|string',
        ]);

        DB::insert('
            INSERT INTO income (amount, date, category, description)
            VALUES (?, ?, ?, ?)
        ', [
            $request->amount,
            $request->date,
            $request->category,
            $request->description
        ]);

        return redirect('/')->with('success', 'บันทึกรายรับเรียบร้อยแล้ว!');
    }

}
