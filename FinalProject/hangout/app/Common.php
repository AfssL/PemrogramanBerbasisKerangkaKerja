<?php

/** Contoh hasil: Senin, 14 Des 2026 13:00 */
function tanggal(string $datetime): string
{
    $days   = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t      = strtotime($datetime);

    return $days[date('w', $t)] . ', ' . date('j', $t) . ' ' . $months[date('n', $t)] . ' ' . date('Y H:i', $t);
}

/** Nama bulan singkat, contoh: Des */
function bulan(string $datetime): string
{
    return [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][(int) date('n', strtotime($datetime))];
}

/** Kode tiket dari nomor pendaftaran, contoh: HO-00012 */
function kode_tiket(int|string $id): string
{
    return 'HO-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
}

/** "Hari ini", "Besok", atau "5 hari lagi" */
function sisa_hari(string $datetime): string
{
    $days = (int) round((strtotime(date('Y-m-d', strtotime($datetime))) - strtotime('today')) / DAY);

    return match (true) {
        $days <= 0  => 'Hari ini',
        $days === 1 => 'Besok',
        default     => "$days hari lagi",
    };
}

/** Inisial untuk lambang komunitas, contoh: "Gamers Kampus" jadi GK */
function inisial(string $name): string
{
    $words = preg_split('/\s+/', trim($name)) ?: [''];

    return mb_strtoupper(implode('', array_map(static fn ($w) => mb_substr($w, 0, 1), array_slice($words, 0, 2))));
}
