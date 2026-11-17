<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'invoice_id',
        'patient_id',
        'transaction_no',
        'amount',
        'payment_method',
        'payment_date',
        'transaction_reference',
        'collected_by',
        'notes',
        'receipt_no',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public static function generateTransactionNo(): string
    {
        $prefix = 'TXN-' . now()->format('Ym') . '-';

        $latest = self::where('transaction_no', 'like', $prefix . '%')
            ->orderByRaw('LENGTH(transaction_no) DESC, transaction_no DESC')
            ->first();

        if ($latest && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $latest->transaction_no, $matches)) {
            $nextSeq = ((int) $matches[1]) + 1;
        } else {
            $nextSeq = 1;
        }

        $txnNo = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

        while (self::where('transaction_no', $txnNo)->exists()) {
            $nextSeq++;
            $txnNo = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        }

        return $txnNo;
    }

    public static function generateReceiptNo(): string
    {
        $prefix = 'REC-' . now()->format('Ym') . '-';

        $latest = self::where('receipt_no', 'like', $prefix . '%')
            ->orderByRaw('LENGTH(receipt_no) DESC, receipt_no DESC')
            ->first();

        if ($latest && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $latest->receipt_no, $matches)) {
            $nextSeq = ((int) $matches[1]) + 1;
        } else {
            $nextSeq = 1;
        }

        $recNo = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

        while (self::where('receipt_no', $recNo)->exists()) {
            $nextSeq++;
            $recNo = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        }

        return $recNo;
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }
}
