<?php

namespace App\Contracts;

/**
 * Lapisan penyimpanan data. Saat ini diimplementasikan oleh JsonDataStore.
 * Nanti GoogleSheetService cukup mengimplementasikan interface yang sama,
 * lalu binding di AppServiceProvider diganti.
 */
interface DataStore
{
    public function all(string $table): array;

    public function find(string $table, string $id): ?array;

    /** @param array<string,mixed> $conditions kolom => nilai (sama persis) */
    public function where(string $table, array $conditions): array;

    public function insert(string $table, array $row): array;

    public function update(string $table, string $id, array $changes): ?array;

    public function delete(string $table, string $id): bool;

    /** Jalankan $fn dengan kunci eksklusif agar tidak terjadi balapan data. */
    public function lock(string $name, callable $fn): mixed;
}
