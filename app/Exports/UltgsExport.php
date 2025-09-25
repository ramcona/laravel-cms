<?php

namespace App\Exports;

use App\Models\ULTG;
use Maatwebsite\Excel\Concerns\FromCollection;

class UltgsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return ULTG::all();
    }
}
