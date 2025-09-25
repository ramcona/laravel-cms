<?php

namespace App\Exports;

use App\Models\UPT;
use Maatwebsite\Excel\Concerns\FromCollection;

class UptsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return UPT::all();
    }
}
