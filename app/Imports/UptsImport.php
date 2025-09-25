<?php

namespace App\Imports;

use App\Models\UPT;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UptsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new UPT([
            'name'        => $row['name'],
            'description' => $row['description'],
            'image'       => $row['image'] ?? null,
            'status'      => $row['status'],
        ]);
    }
}
