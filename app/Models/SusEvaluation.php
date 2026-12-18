<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SusEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'respondent_name',
        'respondent_role',
        'q1',
        'q2',
        'q3',
        'q4',
        'q5',
        'q6',
        'q7',
        'q8',
        'q9',
        'q10',
        'score',
        'comments',
    ];

    protected function casts(): array
    {
        return [
            'q1' => 'integer',
            'q2' => 'integer',
            'q3' => 'integer',
            'q4' => 'integer',
            'q5' => 'integer',
            'q6' => 'integer',
            'q7' => 'integer',
            'q8' => 'integer',
            'q9' => 'integer',
            'q10' => 'integer',
            'score' => 'decimal:2',
        ];
    }

    /**
     * Calculate System Usability Scale (SUS) Score
     * Standard Brooke (1986) calculation formula:
     * Odd numbered questions (1, 3, 5, 7, 9): score - 1
     * Even numbered questions (2, 4, 6, 8, 10): 5 - score
     * Total sum multiplied by 2.5 gives 0-100 range score.
     */
    public static function calculateSus(array $answers): float
    {
        $sum = 0;
        for ($i = 1; $i <= 10; $i++) {
            $val = (int) ($answers["q{$i}"] ?? 3);
            if ($i % 2 !== 0) {
                // Odd questions (positive tone)
                $sum += ($val - 1);
            } else {
                // Even questions (negative tone)
                $sum += (5 - $val);
            }
        }

        return round($sum * 2.5, 2);
    }

    /**
     * Grade interpretation for SUS score
     */
    public function getGradeAttribute(): string
    {
        $score = (float) $this->score;
        if ($score >= 80.3) {
            return 'A (Sangat Baik / Excellent)';
        }
        if ($score >= 68) {
            return 'B (Dapat Diterima / Good / Di Atas Rata-rata)';
        }
        if ($score >= 51) {
            return 'C (Cukup / OK)';
        }
        return 'D/F (Kurang / Poor)';
    }
}

