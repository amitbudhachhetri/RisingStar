<?php

namespace App\Imports;

use App\Models\Result;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ResultImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        
        // dd(new Result($row));
        return new Result([
            'name'     => $row['name'],
            'term'     => $row['term'],
            'class'    => $row['class'], 
            'sec'    => $row['sec'], 
            'rollno'    => $row['rollno'], 
            'regno'    => $row['regno'], 
            'sci'    => $row['sci'], 
            'sco'    => $row['sco'], 
            'eng'    => $row['english'], 
            'hep_oep'    => $row['hep_oep'], 
            'nep'    => $row['nep'], 
            'math'    => $row['math'], 
            'comp'    => $row['comp'], 
            'optmath'    => $row['optmath'], 
            'total'    => $row['total'], 
            'div'    => $row['div'], 
        ]);
    }
}
