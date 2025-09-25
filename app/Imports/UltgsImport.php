<?php

namespace App\Imports;

use App\Models\ULTG;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UltgsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new ULTG([
            'upt_id'      => $row['upt_id'],
            'name'        => $row['name'],
            'description' => $row['description'],
            'image'       => $row['image'] ?? null,
            'status'      => $row['status'],
        ]);
    }
}
