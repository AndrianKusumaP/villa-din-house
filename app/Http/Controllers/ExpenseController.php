<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('category')
            ->orderBy('date', 'desc')
            ->get();

        $categories = ExpenseCategory::orderBy('name')->get();

        return view('expense.index', compact('expenses', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0'
        ]);

        Expense::create($request->all());

        return back()->with('success', 'Pengeluaran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        return response()->json($expense);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0'
        ]);

        $expense = Expense::findOrFail($id);
        $expense->update($request->all());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengeluaran berhasil diperbarui'
            ]);
        }

        return back()->with('success', 'Pengeluaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengeluaran berhasil dihapus'
            ]);
        }

        return back()->with('success', 'Pengeluaran berhasil dihapus');
    }

    // AJAX tambah kategori
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:expense_categories,name'
        ], [
            'name.required' => 'Nama kategori wajib diisi',
            'name.unique'   => 'Kategori sudah ada'
        ]);

        $cat = ExpenseCategory::create([
            'name' => $request->name
        ]);

        return response()->json([
            'success' => true,
            'data' => $cat
        ]);
    }

    public function destroyCategory($id)
    {
        $cat = ExpenseCategory::withCount('expenses')->findOrFail($id);

        if ($cat->expenses_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori masih digunakan'
            ], 422);
        }

        $cat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }

    public function filter(Request $request)
    {
        $query = Expense::with('category');

        if ($request->date_from) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->where('date', '<=', $request->date_to);
        }

        if ($request->category) {
            $query->where('expense_category_id', $request->category);
        }

        $expenses = $query->orderBy('date', 'desc')->get();

        return response()->json($expenses);
    }
}
