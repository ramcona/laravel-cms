<?php

namespace App\Exports;

use Spatie\Permission\Models\Permission;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PermissionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Permission::select('id', 'name', 'guard_name')->get();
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
