<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ULTG;
use App\Models\UPT;
use Illuminate\Http\Request;
use App\Http\Requests\UltgRequest;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UltgsExport;
use App\Imports\UltgsImport;

class UltgController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view-ultg'])->only(['index', 'show']);
        $this->middleware(['permission:create-ultg'])->only(['create', 'store']);
        $this->middleware(['permission:edit-ultg'])->only(['edit', 'update']);
        $this->middleware(['permission:delete-ultg'])->only(['destroy']);
        $this->middleware(['permission:export-ultg'])->only(['export']);
        $this->middleware(['permission:import-ultg'])->only(['import']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ultgs = ULTG::query()->with('upt');

        if ($request->has('search') && $request->input('search') != '') {
            $ultgs->where('name', 'like', '%' . $request->input('search') . '%')
                  ->orWhere('description', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->has('status') && $request->input('status') != '') {
            $ultgs->where('status', $request->input('status'));
        }

        if ($request->has('upt_id') && $request->input('upt_id') != '') {
            $ultgs->where('upt_id', $request->input('upt_id'));
        }

        $ultgs = $ultgs->paginate(10);
        $upts = UPT::all();

        return view('admin.ultg.index', compact('ultgs', 'upts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $upts = UPT::all();
        return view('admin.ultg.create', compact('upts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UltgRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('ultg_images', 'public');
        }

        ULTG::create($data);

        return redirect()->route('admin.ultg.index')->with('success', 'ULTG created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ULTG $ultg)
    {
        return view('admin.ultg.show', compact('ultg'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ULTG $ultg)
    {
        $upts = UPT::all();
        return view('admin.ultg.edit', compact('ultg', 'upts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UltgRequest $request, ULTG $ultg)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($ultg->image) {
                Storage::disk('public')->delete($ultg->image);
            }
            $data['image'] = $request->file('image')->store('ultg_images', 'public');
        }

        $ultg->update($data);

        return redirect()->route('admin.ultg.index')->with('success', 'ULTG updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ULTG $ultg)
    {
        if ($ultg->image) {
            Storage::disk('public')->delete($ultg->image);
        }
        $ultg->delete();

        return redirect()->route('admin.ultg.index')->with('success', 'ULTG deleted successfully.');
    }

    public function bulkOperations(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'ultgs' => 'required|array',
            'ultgs.*' => 'exists:ultgs,id',
        ]);

        foreach ($request->ultgs as $ultgId) {
            $ultg = ULTG::withTrashed()->find($ultgId);
            if ($ultg) {
                switch ($request->action) {
                    case 'activate':
                        $ultg->restore();
                        break;
                    case 'deactivate':
                        $ultg->delete();
                        break;
                    case 'delete':
                        $ultg->forceDelete();
                        break;
                }
            }
        }

        return redirect()->route('admin.ultg.index')->with('success', 'Bulk operation completed successfully.');
    }

    public function export()
    {
        return Excel::download(new UltgsExport, 'ultgs.xlsx');
    }

    

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new UltgsImport, $request->file('file'));

        return redirect()->route('admin.ultg.index')->with('success', 'ULTGs imported successfully.');
    }
}
