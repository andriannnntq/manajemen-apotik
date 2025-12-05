<?php

namespace App\Http\Controllers;

use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $backupPath = storage_path('app/backups');
        $backups = [];

        if (file_exists($backupPath)) {
            $files = scandir($backupPath, SCANDIR_SORT_DESCENDING);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..') {
                    $backups[] = [
                        'name' => $file,
                        'size' => filesize($backupPath . '/' . $file),
                        'date' => filemtime($backupPath . '/' . $file),
                    ];
                }
            }
        }

        return view('admin.backup.index', compact('backups'));
    }

    public function store(Request $request)
    {
        try {
            $backupPath = storage_path('app/backups');
            if (!file_exists($backupPath)) {
                mkdir($backupPath, 0755, true);
            }

            $filename = 'backup_' . date('Y-m-d_His') . '.sql';
            $fullPath = $backupPath . '/' . $filename;

            // Get all tables
            $tables = DB::select('SHOW TABLES');
            $dbName = config('database.connections.mysql.database');
            $tableKey = 'Tables_in_' . $dbName;

            $sql = "-- Backup Database: $dbName\n";
            $sql .= "-- Backup Time: " . date('Y-m-d H:i:s') . "\n";
            $sql .= "-- PHP Version: " . phpversion() . "\n\n";
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $table) {
                $tableName = $table->$tableKey;
                
                // Get CREATE TABLE
                $createTableResult = DB::select("SHOW CREATE TABLE `$tableName`");
                $createTable = $createTableResult[0]->{'Create Table'};
                
                $sql .= "DROP TABLE IF EXISTS `$tableName`;\n";
                $sql .= $createTable . ";\n\n";

                // Get table data
                $rows = DB::table($tableName)->get();
                
                foreach ($rows as $row) {
                    $values = [];
                    foreach ($row as $value) {
                        if ($value === null) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = "'" . addslashes($value) . "'";
                        }
                    }
                    
                    $columns = implode('`, `', array_keys((array)$row));
                    $sql .= "INSERT INTO `$tableName` (`$columns`) VALUES (" . implode(', ', $values) . ");\n";
                }
                
                $sql .= "\n";
            }

            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

            // Write to file
            if (file_put_contents($fullPath, $sql)) {
                $this->logActivity('CREATE_BACKUP', 'Membuat backup: ' . $filename);
                return back()->with('success', 'Backup berhasil dibuat: ' . $filename . ' (' . number_format(filesize($fullPath) / 1024 / 1024, 2) . ' MB)');
            }

            return back()->with('error', 'Gagal menulis file backup.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename);

        if (!file_exists($backupPath)) {
            return back()->with('error', 'File backup tidak ditemukan');
        }

        $this->logActivity('DOWNLOAD_BACKUP', 'Download backup: ' . $filename);

        return response()->download($backupPath);
    }

    public function restore(Request $request, $filename)
    {
        try {
            $backupPath = storage_path('app/backups/' . $filename);

            if (!file_exists($backupPath)) {
                return back()->with('error', 'File backup tidak ditemukan');
            }

            $sql = file_get_contents($backupPath);

            // Split SQL by semicolon dan execute
            $statements = array_filter(
                array_map('trim', preg_split('/;(\s|$)/', $sql)),
                function($statement) {
                    return !empty($statement) && !preg_match('/^--/', $statement);
                }
            );

            DB::beginTransaction();

            foreach ($statements as $statement) {
                if (!empty(trim($statement))) {
                    try {
                        DB::statement($statement);
                    } catch (\Exception $e) {
                        // Log error tapi lanjut ke statement berikutnya
                        \Log::warning('Error executing SQL statement: ' . $e->getMessage());
                    }
                }
            }

            DB::commit();
            
            $this->logActivity('RESTORE_BACKUP', 'Restore backup: ' . $filename);
            return back()->with('success', 'Database berhasil di-restore dari backup: ' . $filename);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Error restore: ' . $e->getMessage());
        }
    }

    public function destroy($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename);

        if (!file_exists($backupPath)) {
            return back()->with('error', 'File backup tidak ditemukan');
        }

        unlink($backupPath);
        $this->logActivity('DELETE_BACKUP', 'Menghapus backup: ' . $filename);

        return back()->with('success', 'Backup berhasil dihapus');
    }
}
