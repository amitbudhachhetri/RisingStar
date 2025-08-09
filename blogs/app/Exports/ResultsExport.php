<?php

namespace App\Exports;

use App\Models\Result;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ResultsExport implements FromCollection,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Result::get(["name", "class", "sec","term","sci","sco","eng","hep_oep","nep","math","comp",
        "optmath","total","div"]);
    }
    public function headings(): array
    {
        return ["name", "class", "sec","term","science","social","english","health/occupation","nepali","math","computer",
    "optmath","total","div"];
    }
}
