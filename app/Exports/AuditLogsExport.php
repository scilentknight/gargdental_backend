<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AuditLogsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $logs;

    public function __construct($logs)
    {
        $this->logs = $logs;
    }
    
public function view(): View
    {
        return view('backend.audit.export', [
            'logs' => $this->logs
        ]);
    }

    public function title(): string
    {
        return 'Audit Logs Report';
    }
    
    public function collection()
    {
        return $this->logs;
    }

    public function headings(): array
    {
        return ['SL', 'Admin', 'Action', 'Module', 'IP Address', 'Date Time'];
    }

    public function map($log): array
    {
        static $sl = 1;
        return [
            $sl++,
            $log->admin ? $log->admin->name : 'Deleted Admin',
            $log->action,
            $log->module,
            $log->ip,
            $log->created_at->format('d M Y, h:i A'),
        ];
    }
}