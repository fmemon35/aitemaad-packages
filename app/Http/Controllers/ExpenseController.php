<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    // Expense page + today expenses
  public function index()
{
    $today = date('Y-m-d');

    // Today expenses
    $expenses = Expense::whereDate('expense_date', $today)->get();

    // Unique titles for dropdown
    $titles = Expense::select('title')
        ->distinct()
        ->orderBy('title')
        ->pluck('title');

    return view('expenses.index', compact('expenses', 'today', 'titles'));
}

    // Store Expense (NO DUPLICATE)
   public function store(Request $r)
{
    $r->validate([
        'expense_date' => 'required|date',
        'title'        => 'required|string',
        'amount'       => 'required|numeric|min:0',
    ]);

    Expense::create([
        'expense_date' => $r->expense_date,
        'title'        => $r->title,
        'category'     => $r->category,
        'amount'       => $r->amount,
        'note'         => $r->note,
    ]);

    return back()->with('success', 'Expense saved successfully.');
}

    // Date Range Report
    public function report(Request $request)
{
    $searched = false;
    $expenses = collect();
    $summary  = collect();
    $total    = 0;
    $mode     = $request->mode ?? 'entry';
    $startDate = $request->start_date;
    $endDate   = $request->end_date;

    if ($request->filled('start_date') && $request->filled('end_date')) {

        $searched = true;

        if ($mode === 'title') {

            $summary = Expense::select('title', DB::raw('SUM(amount) as total_amount'))
                ->whereBetween('expense_date', [$startDate, $endDate])
                ->groupBy('title')
                ->orderBy('title')
                ->get();

            $total = $summary->sum('total_amount');

        } else {

            $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])
                ->orderBy('expense_date')
                ->get();

            $total = $expenses->sum('amount');
        }
    }

    return view('expenses.report', compact(
        'searched',
        'expenses',
        'summary',
        'total',
        'mode',
        'startDate',
        'endDate'
    ));
}
    // EDIT FORM DATA
public function edit($id)
{
    $expense = Expense::findOrFail($id);
    return response()->json($expense);
}

// UPDATE EXPENSE
public function update(Request $r)
{
    $expense = Expense::findOrFail($r->id);

    // DUPLICATE CHECK (except self)
    $exists = Expense::where('expense_date', $r->expense_date)
        ->where('title', $r->title)
        ->where('id', '!=', $r->id)
        ->exists();

    if ($exists) {
        return back()->with('error', 'Duplicate expense already exists');
    }

    $expense->update($r->only([
        'expense_date','title','category','amount','note'
    ]));

    return back()->with('success', 'Expense updated successfully');
}

// DELETE EXPENSE
public function destroy(Request $r)
{
    Expense::findOrFail($r->id)->delete();
    return back()->with('success', 'Expense deleted successfully');
}

}