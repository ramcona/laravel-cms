<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\ULTG;
use Illuminate\Http\Request;
use App\Http\Requests\BidangRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BidangsExport;
use App\Imports\BidangsImport;

class BidangController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view-bidangs'])->only(['index', 'show']);
        $this->middleware(['permission:create-bidangs'])->only(['create', 'store']);
        $this->middleware(['permission:edit-bidangs'])->only(['edit', 'update']);
        $this->middleware(['permission:delete-bidangs'])->only(['destroy']);
        $this->middleware(['permission:export-bidangs'])->only(['export']);
        $this->middleware(['permission:import-bidangs'])->only(['import']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $bidangs = Bidang::query()->with('ultg');

        if ($request->has('search') && $request->input('search') != '') {
            $bidangs->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->has('ultg_id') && $request->input('ultg_id') != '') {
            $bidangs->where('ultg_id', $request->input('ultg_id'));
        }

        $bidangs = $bidangs->paginate(10);
        $ultgs = ULTG::all();

        return view('admin.bidang.index', compact('bidangs', 'ultgs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ultgs = ULTG::all();
        return view('admin.bidang.create', compact('ultgs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BidangRequest $request)
    {
        Bidang::create($request->validated());

        return redirect()->route('admin.bidangs.index')->with('success', 'Bidang created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bidang $bidang)
    {
        return view('admin.bidang.show', compact('bidang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bidang $bidang)
    {
        $ultgs = ULTG::all();
        return view('admin.bidang.edit', compact('bidang', 'ultgs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BidangRequest $request, Bidang $bidang)
    {
        $bidang->update($request->validated());

        return redirect()->route('admin.bidangs.index')->with('success', 'Bidang updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bidang $bidang)
    {
        $bidang->delete();

        return redirect()->route('admin.bidangs.index')->with('success', 'Bidang deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new BidangsExport, 'bidangs.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new BidangsImport, $request->file('file'));

        return redirect()->route('admin.bidangs.index')->with('success', 'Bidangs imported successfully.');
    }
}