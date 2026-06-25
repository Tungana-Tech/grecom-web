<?php
namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LogisticsExport implements FromQuery, WithHeadings, WithMapping
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function query()
{
    $logistics = DB::table('transportations')
        ->leftJoin('farms', 'farms.id', '=', 'transportations.source_farm_id')
        ->leftJoin('transporters', 'transporters.id', '=', 'transportations.transporter_id')
        ->leftJoin('centers as source_center', 'source_center.id', '=', 'transportations.source_center_id')
        ->leftJoin('centers as destination_center', 'destination_center.id', '=', 'transportations.destination_center_id')
        ->orderBy('transportations.created', 'desc')
        ->select(
            'transportations.*',
            'farms.name as farm_name',
            'transporters.name as transporter_name',
            'source_center.name as source_center_name',
            'destination_center.name as destination_center_name'
        );

    if ($this->search) {
        $logistics->where('transportations.reference_number', 'like', '%' . $this->search . '%');
    }

    return $logistics;
}

    public function headings(): array
    {
        return [
            'Reference#',
            'Dispatch Date',
            'Source',
            'Destination',
            'Quantity Sent',
            'Quantity Received',
            'Status',
            'Transporter'
        ];
    }

    public function map($row): array
    {

         if($row->source_type=='Farm'){
                $source  = $row->farm_name;
            }else{
                $source = $row->source_center_name;
            }



        return [
            $row->reference_number,
            $row->dispatch_date,
            $source,
            $row->destination_center_name,
            $row->qty_sent,
            $row->qty_received,
            $row->status,
            $row->transporter_name
        ];
    }
}
