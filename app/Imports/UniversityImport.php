<?php

namespace App\Imports;

use App\Models\University;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UniversityImport implements ToCollection, WithHeadingRow, WithChunkReading, WithBatchInserts
{
  /**
   * @param Collection $collection
   */
  // public function __construct(array $data)
  // {
  //   $this->group_id = $data['group_id'];
  //   $this->question_type = $data['question_type'];
  // }
  public function startRow(): int
  {
    return 2;
  }
  public function collection(collection $rows)
  {
    $rowsInserted = 0;
    $totalRows = 0;
    foreach ($rows as $row) {
      $where = [
        'name' => $row['name']
      ];
      $data = University::where($where)->count();
      if ($data == 0) {
        University::create([
          'name' => $row['name'],
          'slug' => slugify($row['name']),
          'address' => $row['address'],
          'city' => $row['city'],
          'city_slug' => slugify($row['city']),
          'state' => $row['state'],
          'state_slug' => slugify($row['state']),
          'country' => $row['country'],
          'founded' => $row['founded'],
          'university_rank' => $row['university_rank'],
          'qs_rank' => $row['qs_rank'],
          'us_world_rank' => $row['us_world_rank'],
          'institute_type_id' => $row['institute_type_id'],
          'destination_id' => $row['destination_id'],
        ]);
        $rowsInserted++;
      }
      $totalRows++;
    }
    if ($rowsInserted > 0) {
      session()->flash('smsg', $rowsInserted . ' out of ' . $totalRows . ' rows imported succesfully.');
    } else {
      session()->flash('emsg', 'Data not imported. Duplicate rows found.');
    }
  }

  public function chunkSize(): int
  {
    return 1000;
  }
  public function batchSize(): int
  {
    return 1000;
  }
}
