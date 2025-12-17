<?php

namespace App\Exports;

use App\Models\Application;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ApplicationsExport implements FromCollection, WithMapping, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $jobId;

    public function __construct($jobId)
    {
        $this->jobId = $jobId;
    }

    public function collection()
    {
        return Application::with(['user', 'job'])->where('job_id', $this->jobId)->get();
    }

    /**
     * Map each application row for export.
     */
    public function map($application): array
    {
        return [
            $application->id,
            $application->user->name ?? '-',
            $application->user->email ?? '-',
            $application->job->title ?? '-',
            $application->job->company ?? '-',
            $application->status ?? '-',
            $application->created_at->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Define header columns for the exported file.
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Pelamar',
            'Email Pelamar',
            'Judul Lowongan',
            'Perusahaan',
            'Status',
            'Tanggal Dibuat',
        ];
    }
}
