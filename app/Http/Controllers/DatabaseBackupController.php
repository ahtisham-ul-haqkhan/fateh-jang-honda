<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DatabaseBackupController extends Controller
{
    /**
     * Stream a full MySQL .sql backup of all tables (Super Admin only).
     */
    public function download(): StreamedResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $filename = 'fateh_jang_honda_full_backup_'.now('Asia/Karachi')->format('Y-m-d_His').'.sql';

        return response()->streamDownload(function () {
            $pdo = DB::connection()->getPdo();
            $dbName = DB::connection()->getDatabaseName();

            echo "-- Fateh Jang Honda - Full Database SQL Backup\n";
            echo "-- Database: {$dbName}\n";
            echo '-- Generated at: '.now('Asia/Karachi')->format('Y-m-d H:i:s')."\n\n";
            echo "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
            echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";

            $tablesResult = DB::select('SHOW TABLES');
            $tables = array_map(fn ($row) => array_values((array) $row)[0], $tablesResult);

            foreach ($tables as $table) {
                $createResult = DB::select("SHOW CREATE TABLE `{$table}`");
                $createRow = (array) ($createResult[0] ?? []);
                $createSql = $createRow['Create Table'] ?? null;

                if ($createSql) {
                    echo "-- --------------------------------------------------------\n";
                    echo "-- Table structure for `{$table}`\n";
                    echo "-- --------------------------------------------------------\n";
                    echo "DROP TABLE IF EXISTS `{$table}`;\n";
                    echo $createSql.";\n\n";
                }

                $rows = DB::table($table)->get();
                if ($rows->isEmpty()) {
                    continue;
                }

                echo "-- Dumping data for table `{$table}`\n";
                $columns = array_keys((array) $rows->first());
                $colList = implode(', ', array_map(fn (string $c) => "`{$c}`", $columns));

                foreach ($rows->chunk(200) as $chunk) {
                    $valueGroups = [];
                    foreach ($chunk as $row) {
                        $vals = array_map(function ($val) use ($pdo) {
                            if ($val === null) {
                                return 'NULL';
                            }
                            if (is_bool($val)) {
                                return $val ? '1' : '0';
                            }
                            if (is_int($val) || is_float($val)) {
                                return (string) $val;
                            }

                            return $pdo->quote((string) $val);
                        }, array_values((array) $row));

                        $valueGroups[] = '('.implode(', ', $vals).')';
                    }

                    echo "INSERT INTO `{$table}` ({$colList}) VALUES\n".implode(",\n", $valueGroups).";\n\n";
                }
            }

            echo "SET FOREIGN_KEY_CHECKS = 1;\n";
        }, $filename, [
            'Content-Type' => 'application/sql; charset=UTF-8',
        ]);
    }
}
