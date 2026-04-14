<?php

namespace App\Imports;

use App\Models\Shu;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ShuImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Shu([
            'cc'        => $row['cc'],
            'nama'      => $row['nama'],
            'shuaktif'  => $this->cleanMoney($row['shuaktif']),
            'bungarela' => $this->cleanMoney($row['bungarela']),
            'retbu'     => $this->cleanMoney($row['retbu']),
            'total'     => $this->cleanMoney($row['total']),
            'tahun'     => $row['tahun'],
        ]);
    }

    private function cleanMoney($value)
    {
        if (!$value) return 0;
        return (float) str_replace(',', '', $value);
    }
}
