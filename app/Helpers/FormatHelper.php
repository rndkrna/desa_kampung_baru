<?php

if (! function_exists('format_rupiah')) {
    /**
     * Format angka menjadi format Rupiah Indonesia
     * Contoh: 1250000 → Rp 1.250.000
     */
    function format_rupiah(float|int|string $amount, bool $withSymbol = true): string
    {
        $formatted = number_format((float) $amount, 0, ',', '.');
        return $withSymbol ? 'Rp ' . $formatted : $formatted;
    }
}

if (! function_exists('format_rupiah_short')) {
    /**
     * Format singkat untuk angka besar: Rp 1,25 M / Rp 500 Jt / Rp 1.250.000
     */
    function format_rupiah_short(float|int|string $amount): string
    {
        $amount = (float) $amount;
        if ($amount >= 1_000_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000_000, 2, ',', '.') . ' M';
        }
        if ($amount >= 1_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000, 2, ',', '.') . ' Jt';
        }
        if ($amount >= 1_000) {
            return 'Rp ' . number_format($amount / 1_000, 1, ',', '.') . ' Rb';
        }
        return format_rupiah($amount);
    }
}

if (! function_exists('format_angka_penduduk')) {
    /**
     * Format angka jumlah penduduk dengan pemisah ribuan
     * Contoh: 1234 → 1.234 jiwa
     */
    function format_angka_penduduk(int $amount, string $satuan = 'jiwa'): string
    {
        return number_format($amount, 0, ',', '.') . ' ' . $satuan;
    }
}

if (! function_exists('persen_realisasi')) {
    /**
     * Hitung persentase realisasi anggaran dan return string
     */
    function persen_realisasi(float $realisasi, float $pagu): string
    {
        if ($pagu <= 0) return '0%';
        return number_format(($realisasi / $pagu) * 100, 1, ',', '.') . '%';
    }
}
