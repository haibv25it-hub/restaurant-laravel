<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTableRequest;
use App\Models\Table;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TableController extends Controller
{
    public function index(): View
    {
        $tables = Table::query()->orderBy('area')->orderBy('code')->paginate(15);

        return view('admin.tables.index', compact('tables'));
    }

    public function create(): View
    {
        return view('admin.tables.form', ['table' => new Table()]);
    }

    public function store(StoreTableRequest $request): RedirectResponse
    {
        Table::create($request->validated());

        return redirect()->route('admin.tables.index')->with('success', 'Đã thêm bàn ăn.');
    }

    public function edit(Table $table): View
    {
        return view('admin.tables.form', compact('table'));
    }

    public function update(StoreTableRequest $request, Table $table): RedirectResponse
    {
        $table->update($request->validated());

        return redirect()->route('admin.tables.index')->with('success', 'Đã cập nhật bàn ăn.');
    }

    public function destroy(Table $table): RedirectResponse
    {
        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'Đã xóa bàn ăn.');
    }
}