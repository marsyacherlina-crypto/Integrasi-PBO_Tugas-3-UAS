<?php

/** final class: tidak bisa diwarisi. Catatan hanya di memori, bukan data wajib. */
final class CatatanSiklus
{
    private static array $log = [];

    public static function catat(string $pesan): void
    {
        self::$log[] = $pesan;
    }

    public static function semua(): array
    {
        return self::$log;
    }
}
