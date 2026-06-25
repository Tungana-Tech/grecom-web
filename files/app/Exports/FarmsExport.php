<?php
namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FarmsExport implements FromQuery, WithHeadings, WithMapping
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function query()
    {
        $query = DB::table('farms')
            ->orderBy('created', 'desc');

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Name',
            'Size',
            'City',
            'Address',
            'Latitude',
            'Longitude'
        ];
    }

    public function map($row): array
    {
        return [
            $row->name,
            $row->size,
            $row->city,
            $row->address,
            $row->latitude,
            $row->longitude,
        ];
    }
}
