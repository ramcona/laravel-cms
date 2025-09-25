<?php

namespace App\Exports;

use Spatie\Permission\Models\Role;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RolesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Role::select('id', 'name', 'guard_name')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Guard Name',
        ];
    }
}
