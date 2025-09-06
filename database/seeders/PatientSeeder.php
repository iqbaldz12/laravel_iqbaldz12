<?php

namespace Database\Seeders;

use App\Models\Hospital;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
  public function run(): void
  {
    $rs = Hospital::pluck('id','name');
    $data = [
      ['name'=>'Budi','address'=>'Bandung','phone'=>'0811','hospital_id'=>$rs['RS Melati'] ?? 1],
      ['name'=>'Siti','address'=>'Cimahi','phone'=>'0812','hospital_id'=>$rs['RS Anggrek'] ?? 1],
      ['name'=>'Andi','address'=>'Sumedang','phone'=>'0813','hospital_id'=>$rs['RS Melati'] ?? 1],
    ];
    foreach ($data as $p) Patient::create($p);
  }
}
