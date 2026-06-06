<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Support\Facades\DB;

trait HasDateExpressions
{
    /**
     * Get the month expression for the current database driver.
     * Works with both MySQL (MONTH()) and SQLite (strftime).
     */
    protected function monthExpr(string $column = 'transaction_date'): string
    {
        $driver = DB::connection()->getDriverName();
        return $driver === 'sqlite'
            ? "CAST(strftime('%m', {$column}) AS INTEGER)"
            : "MONTH({$column})";
    }

    /**
     * Get the year expression for the current database driver.
     * Works with both MySQL (YEAR()) and SQLite (strftime).
     */
    protected function yearExpr(string $column = 'transaction_date'): string
    {
        $driver = DB::connection()->getDriverName();
        return $driver === 'sqlite'
            ? "CAST(strftime('%Y', {$column}) AS INTEGER)"
            : "YEAR({$column})";
    }

    /**
     * Get the period grouping expression for the current database driver.
     * Works with both MySQL (DATE_FORMAT) and SQLite (strftime).
     */
    protected function periodExpr(string $period, string $column = 'transaction_date'): string
    {
        $driver = DB::connection()->getDriverName();

        switch ($period) {
            case 'daily':
                return $driver === 'sqlite'
                    ? "strftime('%Y-%m-%d', {$column})"
                    : "DATE_FORMAT({$column}, '%Y-%m-%d')";
            case 'monthly':
                return $driver === 'sqlite'
                    ? "strftime('%Y-%m', {$column})"
                    : "DATE_FORMAT({$column}, '%Y-%m')";
            case 'annual':
                return $driver === 'sqlite'
                    ? "strftime('%Y', {$column})"
                    : "YEAR({$column})";
            default:
                return $driver === 'sqlite'
                    ? "strftime('%Y-%m', {$column})"
                    : "DATE_FORMAT({$column}, '%Y-%m')";
        }
    }
}
