<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Bidang;
use App\Models\ULTG;
use Illuminate\Http\Request;
use App\Http\Requests\EmployeeRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmployeesExport;
use App\Imports\EmployeesImport;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view-employees'])->only(['index', 'show']);
        $this->middleware(['permission:create-employees'])->only(['create', 'store']);
        $this->middleware(['permission:edit-employees'])->only(['edit', 'update']);
        $this->middleware(['permission:delete-employees'])->only(['destroy']);
        $this->middleware(['permission:export-employees'])->only(['export']);
        $this->middleware(['permission:import-employees'])->only(['import']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $employees = Employee::query()->with('bidang', 'ultg');

        if ($request->has('search') && $request->input('search') != '') {
            $employees->where('name', 'like', '%' . $request->input('search') . '%')
                      ->orWhere('employee_id', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->has('bidang_id') && $request->input('bidang_id') != '') {
            $employees->where('bidang_id', $request->input('bidang_id'));
        }

        if ($request->has('ultg_id') && $request->input('ultg_id') != '') {
            $employees->where('ultg_id', $request->input('ultg_id'));
        }

        if ($request->has('type') && $request->input('type') != '') {
            $employees->where('type', $request->input('type'));
        }

        $employees = $employees->paginate(10);
        $bidangs = Bidang::all();
        $ultgs = ULTG::all();
        $types = ['STAFF', 'MANAGER', 'EMPLOYEE', 'SUPERVISOR', 'EXTERNAL'];

        return view('admin.employees.index', compact('employees', 'bidangs', 'ultgs', 'types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bidangs = Bidang::all();
        $ultgs = ULTG::all();
        $types = ['STAFF', 'MANAGER', 'EMPLOYEE', 'SUPERVISOR', 'EXTERNAL'];
        return view('admin.employees.create', compact('bidangs', 'ultgs', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image_profile')) {
            $data['image_profile'] = $request->file('image_profile')->store('employee_profiles', 'public');
        }

        Employee::create($data);

        return redirect()->route('admin.employees.index')->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return view('admin.employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $bidangs = Bidang::all();
        $ultgs = ULTG::all();
        $types = ['STAFF', 'MANAGER', 'EMPLOYEE', 'SUPERVISOR', 'EXTERNAL'];
        return view('admin.employees.edit', compact('employee', 'bidangs', 'ultgs', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeRequest $request, Employee $employee)
    {
        $data = $request->validated();

        if ($request->hasFile('image_profile')) {
            if ($employee->image_profile) {
                Storage::disk('public')->delete($employee->image_profile);
            }
            $data['image_profile'] = $request->file('image_profile')->store('employee_profiles', 'public');
        }

        if ($request->filled('password')) {
            $employee->password = $data['password']; // Mutator will hash it
        } else {
            unset($data['password']); // Don't update password if not provided
        }

        $employee->update($data);

        return redirect()->route('admin.employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        if ($employee->image_profile) {
            Storage::disk('public')->delete($employee->image_profile);
        }
        $employee->delete();

        return redirect()->route('admin.employees.index')->with('success', 'Employee deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new EmployeesExport, 'employees.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new EmployeesImport, $request->file('file'));

        return redirect()->route('admin.employees.index')->with('success', 'Employees imported successfully.');
    }
}