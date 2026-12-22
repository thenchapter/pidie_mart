<?php

namespace App\Services;

use App\Contracts\DataStore;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class JsonDataStore implements DataStore
{
    private const PREFIX = [
        'users' => 'USR', 'stores' => 'STR', 'categories' => 'CAT', 'products' => 'PRD',
        'addresses' => 'ADR', 'cart_items' => 'CIT', 'orders' => 'ORD', 'order_items' => 'OIT',
        'payments' => 'PAY', 'couriers' => 'CUR', 'deliveries' => 'DLV',
    ];

    private function path(string $table): string
    {
        return storage_path('app/pidiemart/'.preg_replace('/[^a-z_]/', '', $table).'.json');
    }

    private function read(string $table): array
    {
        $p = $this->path($table);
        if (! is_file($p)) {
            return [];
        }
        $data = json_decode((string) file_get_contents($p), true);

        return is_array($data) ? $data : [];
    }

    private function write(string $table, array $rows): void
    {
        $p = $this->path($table);
        if (! is_dir(dirname($p))) {
            mkdir(dirname($p), 0775, true);
        }
        file_put_contents(
            $p,
            json_encode(array_values($rows), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            LOCK_EX
        );
    }

    public function all(string $table): array
    {
        return $this->read($table);
    }

    public function find(string $table, string $id): ?array
    {
        foreach ($this->read($table) as $row) {
            if (($row['id'] ?? null) === $id) {
                return $row;
            }
        }

        return null;
    }

    public function where(string $table, array $conditions): array
    {
        return array_values(array_filter($this->read($table), function ($row) use ($conditions) {
            foreach ($conditions as $k => $v) {
                if (! array_key_exists($k, $row) || (string) $row[$k] !== (string) $v) {
                    return false;
                }
            }

            return true;
        }));
    }

    public function insert(string $table, array $row): array
    {
        return $this->lock('tbl-'.$table, function () use ($table, $row) {
            $rows = $this->read($table);
            $existing = array_column($rows, 'id');
            do {
                $id = (self::PREFIX[$table] ?? 'ROW').'-'.Str::upper(Str::random(8));
            } while (in_array($id, $existing, true));

            $now = now('Asia/Jakarta')->toDateTimeString();
            $row = ['id' => $id] + $row + ['created_at' => $now, 'updated_at' => $now];
            $rows[] = $row;
            $this->write($table, $rows);

            return $row;
        });
    }

    public function update(string $table, string $id, array $changes): ?array
    {
        return $this->lock('tbl-'.$table, function () use ($table, $id, $changes) {
            $rows = $this->read($table);
            foreach ($rows as $i => $row) {
                if (($row['id'] ?? null) === $id) {
                    unset($changes['id']);
                    $rows[$i] = $changes + ['updated_at' => now('Asia/Jakarta')->toDateTimeString()] + $row;
                    $this->write($table, $rows);

                    return $rows[$i];
                }
            }

            return null;
        });
    }

    public function delete(string $table, string $id): bool
    {
        return $this->lock('tbl-'.$table, function () use ($table, $id) {
            $rows = $this->read($table);
            $kept = array_values(array_filter($rows, fn ($r) => ($r['id'] ?? null) !== $id));
            if (count($kept) === count($rows)) {
                return false;
            }
            $this->write($table, $kept);

            return true;
        });
    }

    public function lock(string $name, callable $fn): mixed
    {
        return Cache::lock('pm-'.$name, 15)->block(10, $fn);
    }
}
