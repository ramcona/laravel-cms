<?php

namespace App\Imports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Hash;

class EmployeesImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Employee([
            'name'          => $row['name'],
            'employee_id'   => $row['employee_id'],
            'phone_number'  => $row['phone_number'] ?? null,
            'bidang_id'     => $row['bidang_id'] ?? null,
            'type'          => $row['type'],
            'password'      => Hash::make($row['password']),
            'ultg_id'       => $row['ultg_id'],
        ]);
    }
}
