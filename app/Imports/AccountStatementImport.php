<?php

namespace App\Imports;

use App\Models\Beat;
use App\Models\BeatCustomer;
use App\Models\BeatUser;
use App\Models\DealerAccountStatement;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithProgressBar;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Illuminate\Support\Facades\DB;
use Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AccountStatementImport implements ToCollection, WithValidation, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    use Importable, SkipsFailures;

    public function model(array $row)
    {
        return new Beat([
            //
        ]);
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $row = $row->toArray();
            try {
                $row['date'] = !empty($row['date'])
                    ? \Carbon\Carbon::createFromFormat('d/m/Y', $row['date'])->format('Y-m-d')
                    : null;
            } catch (\Exception $e) {
                $row['date'] = null;
            }
        
            try {
                $row['bill_date'] = !empty($row['bill_date'])
                    ? \Carbon\Carbon::createFromFormat('d/m/Y', $row['bill_date'])->format('Y-m-d')
                    : null;
            } catch (\Exception $e) {
                $row['bill_date'] = null;
            }
        
            DealerAccountStatement::create($row);
        }
        
    }

    public function rules(): array
    {
        return [
            'date' => 'required',
        ];
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function onFailure(Failure ...$failures)
    {
        Log::stack(['import-failure-logs'])->info(json_encode($failures));
    }
}
