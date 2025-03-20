<?php

namespace App\Exports;

use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LogsExport implements FromArray, WithHeadings
{
    private $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Menyediakan data untuk diekspor
     */
    public function array(): array
    {
        return $this->data;
    }

    /**
     * Menentukan header kolom di file XLSX
     */
    public function headings(): array
    {
        return ['No', 'Activity', 'Browser Use', 'User', 'Time'];
    }
}
