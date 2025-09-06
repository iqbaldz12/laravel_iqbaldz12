<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
  public function run(): void
  {
    $list = [
      ['name'=>'RS Melati','address'=>'Jl. Mawar No.1','email'=>'melati@rs.id','phone'=>'022-1001'],
      ['name'=>'RS Anggrek','address'=>'Jl. Kenanga No.2','email'=>'anggrek@rs.id','phone'=>'022-1002'],
      ['name'=>'RS Kamboja','address'=>'Jl. Cempaka No.3','email'=>'kamboja@rs.id','phone'=>'022-1003'],
    ];
    foreach ($list as $h) Hospital::updateOrCreate(['name'=>$h['name']], $h);
  }
}
