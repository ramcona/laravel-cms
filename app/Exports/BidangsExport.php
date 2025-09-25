<?php

namespace App\Exports;

use App\Models\Bidang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BidangsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Bidang::select('id', 'name', 'ultg_id')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'ULTG ID',
        ];
    }
}
