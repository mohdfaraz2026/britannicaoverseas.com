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
  public function collection(Collection $rows)
  {
    return $rows;
  }

  public function startRow(): int
  {
    return 2;
  }
  public function collectionO(collection $data)
  {
    $rowsInserted = 0;
    $totalRows = 0;
    //$dup = [];
    foreach ($data as $row) {
      // Check if 'name' key exists in the row
      if (!isset($row['name'])) {
        // Log or handle the case where 'name' key is missing
        continue; // Skip this row and proceed to the next one
      }
      $where = [
        'name' => $row['name']
      ];
      $isUniversityExist = University::where($where)->exists();
      if (!$isUniversityExist) {
        $field = new University();
        $field->name = $row['name'];
        $field->address = $row['address'];
        $field->city = $row['city'];
        $field->city_slug = slugify($row['city']);
        $field->state = $row['state'];
        $field->state_slug = slugify($row['state']);
        $field->country = $row['country'];
        $field->founded = $row['founded'];
        $field->university_rank = $row['university_rank'];
        $field->qs_rank = $row['qs_rank'];
        $field->us_world_rank = $row['us_world_rank'];
        $field->institute_type_id = $row['institute_type_id'];
        $field->destination_id = $row['destination_id'];
        $field->save();
        $rowsInserted++;
      }
      $totalRows++;
    }
    //dd($dup);
    if ($totalRows > 0) {
      if ($rowsInserted > 0) {
        session()->flash('smsg', $rowsInserted . ' out of ' . $totalRows . ' rows imported successfully.');
      } else {
        session()->flash('emsg', 'No new data imported. All rows already exist or duplicate rows found.');
      }
    } else {
      session()->flash('emsg', 'No data found for import.');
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
