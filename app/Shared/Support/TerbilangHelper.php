<?php

namespace App\Shared\Support;

class TerbilangHelper
{
    /**
     * Konversi nilai angka rapor (0–100) menjadi teks huruf Bahasa Indonesia.
     */
    public static function scoreWords(?int $score): string
    {
        if ($score === null) {
            return '—';
        }

        if ($score < 0 || $score > 100) {
            return (string) $score;
        }

        $units = [
            0 => 'Nol',
            1 => 'Satu',
            2 => 'Dua',
            3 => 'Tiga',
            4 => 'Empat',
            5 => 'Lima',
            6 => 'Enam',
            7 => 'Tujuh',
            8 => 'Delapan',
            9 => 'Sembilan',
            10 => 'Sepuluh',
            11 => 'Sebelas',
        ];

        if ($score <= 11) {
            return $units[$score];
        }

        if ($score < 20) {
            return $units[$score - 10].' Belas';
        }

        if ($score === 100) {
            return 'Seratus';
        }

        $tens = intdiv($score, 10);
        $remainder = $score % 10;

        return $remainder === 0
            ? $units[$tens].' Puluh'
            : $units[$tens].' Puluh '.$units[$remainder];
    }

    /**
     * Konversi nilai angka menjadi predikat huruf rapor pesantren.
     */
    public static function mapelPredicate(?int $score): string
    {
        if ($score === null) {
            return '—';
        }

        return match (true) {
            $score >= 91 => 'A',
            $score >= 75 => 'B',
            $score >= 60 => 'C',
            $score >= 40 => 'D',
            default => 'E',
        };
    }

    /**
     * Konversi nilai kepribadian/ekskul menjadi predikat teks.
     */
    public static function attitudePredicate(?int $score): string
    {
        if ($score === null) {
            return '—';
        }

        return match (true) {
            $score >= 91 => 'Sangat Baik',
            $score >= 75 => 'Baik',
            $score >= 60 => 'Cukup',
            default => 'Kurang',
        };
    }
}
