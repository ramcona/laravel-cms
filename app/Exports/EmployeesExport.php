<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Employee::select('id', 'name', 'employee_id', 'phone_number', 'bidang_id', 'type', 'ultg_id')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Employee ID',
            'Phone Number',
            'Bidang ID',
            'Type',
            'ULTG ID',
        ];
    }
}
