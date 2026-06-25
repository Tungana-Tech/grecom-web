<?php
namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FarmersExport implements FromQuery, WithHeadings, WithMapping
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function query()
    {
        $query = DB::table('users')
            ->join('farmer_details', 'farmer_details.user_id', '=', 'users.id')
            ->where('users.role', 1)
            ->select(
                'farmer_details.farmer_number',
                'users.name',
                'users.email',
                'users.phone',
                'farmer_details.category',
                'users.created'
            )
            ->orderBy('users.created', 'desc');

        if ($this->search) {
            $query->where('farmer_details.farmer_number', 'like', "%{$this->search}%");
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Farmer Number',
            'Name',
            'Email',
            'Phone',
            'Category',
            'Registered On'
        ];
    }

    public function map($row): array
    {
        return [
            $row->farmer_number,
            $row->name,
            $row->email,
            $row->phone,
            $row->category,
            $row->created,
        ];
    }
}
