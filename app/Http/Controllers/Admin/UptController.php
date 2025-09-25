<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UPT;
use Illuminate\Http\Request;
use App\Http\Requests\UptRequest;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UptsExport;
use App\Imports\UptsImport;

class UptController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view-upt'])->only(['index', 'show']);
        $this->middleware(['permission:create-upt'])->only(['create', 'store']);
        $this->middleware(['permission:edit-upt'])->only(['edit', 'update']);
        $this->middleware(['permission:delete-upt'])->only(['destroy']);
        $this->middleware(['permission:export-upt'])->only(['export']);
        $this->middleware(['permission:import-upt'])->only(['import']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $upts = UPT::query();

        if ($request->has('search') && $request->input('search') != '') {
            $upts->where('name', 'like', '%' . $request->input('search') . '%')
                 ->orWhere('description', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->has('status') && $request->input('status') != '') {
            $upts->where('status', $request->input('status'));
        }

        $upts = $upts->paginate(10);

        return view('admin.upt.index', compact('upts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.upt.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UptRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('upt_images', 'public');
        }

        UPT::create($data);

        return redirect()->route('admin.upt.index')->with('success', 'UPT created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(UPT $upt)
    {
        return view('admin.upt.show', compact('upt'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UPT $upt)
    {
        return view('admin.upt.edit', compact('upt'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UptRequest $request, UPT $upt)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($upt->image) {
                Storage::disk('public')->delete($upt->image);
            }
            $data['image'] = $request->file('image')->store('upt_images', 'public');
        }

        $upt->update($data);

        return redirect()->route('admin.upt.index')->with('success', 'UPT updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UPT $upt)
    {
        if ($upt->image) {
            Storage::disk('public')->delete($upt->image);
        }
        $upt->delete();

        return redirect()->route('admin.upt.index')->with('success', 'UPT deleted successfully.');
    }

    public function activate(UPT $upt)
    {
        $upt->update(['status' => 'active']);
        return redirect()->route('admin.upt.index')->with('success', 'UPT activated successfully.');
    }

    public function deactivate(UPT $upt)
    {
        $upt->update(['status' => 'inactive']);
        return redirect()->route('admin.upt.index')->with('success', 'UPT deactivated successfully.');
    }

    public function export()
    {
        return Excel::download(new UptsExport, 'upts.xlsx');
    }

    

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new UptsImport, $request->file('file'));

        return redirect()->route('admin.upt.index')->with('success', 'UPTs imported successfully.');
    }
}
