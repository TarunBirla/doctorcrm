<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalReport extends Model
{
    protected $fillable = [
        'report_no',
        'patient_id',
        'visit_id',
        'report_name',
        'report_type',
        'report_date',
        'laboratory',
        'description',
        'file_path',
        'file_size',
        'doctor_notes',
    ];

    protected $casts = [
        'report_date' => 'date',
    ];

    public static function generateReportNo(): string
    {
        $prefix = 'REP-' . now()->format('Ym') . '-';

        $latest = self::where('report_no', 'like', $prefix . '%')
            ->orderByRaw('LENGTH(report_no) DESC, report_no DESC')
            ->first();

        if ($latest && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $latest->report_no, $matches)) {
            $nextSeq = ((int) $matches[1]) + 1;
        } else {
            $nextSeq = 1;
        }

        $reportNo = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

        while (self::where('report_no', $reportNo)->exists()) {
            $nextSeq++;
            $reportNo = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        }

        return $reportNo;
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }
}
