<?php

namespace App\Exports;

use App\Models\Links;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class LinksExport implements FromCollection, WithHeadings, WithMapping, WithColumnWidths
{
    private $rowNumber = 0;

    public function collection()
    {
        return Links::with('department')->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Department',
            'Nama Link',
            'URL',
            'Created At'
        ];
    }

    public function map($link): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $link->department->name ?? 'N/A',
            $link->name,
            $link->url,
            $link->created_at->format('d M Y')
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No column
            'B' => 15,  // Department column
            'C' => 20,  // Nama Link column
            'D' => 30,  // URL column
            'E' => 15,  // Created At column
        ];
    }
}
