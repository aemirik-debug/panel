<?php

namespace App\Tenancy;

use Illuminate\Support\Facades\File;
use InvalidArgumentException;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\TenantDatabaseManagers\SQLiteDatabaseManager;

class PersistentSQLiteDatabaseManager extends SQLiteDatabaseManager
{
    public function createDatabase(TenantWithDatabase $tenant): bool
    {
        $path = $this->databasePath($tenant->database()->getName());
        File::ensureDirectoryExists(dirname($path));
        $database = fopen($path, 'x');

        return is_resource($database) && fclose($database);
    }

    public function deleteDatabase(TenantWithDatabase $tenant): bool
    {
        return unlink($this->databasePath($tenant->database()->getName()));
    }

    public function databaseExists(string $name): bool
    {
        return is_file($this->databasePath($name));
    }

    public function makeConnectionConfig(array $baseConfig, string $databaseName): array
    {
        $baseConfig['database'] = $this->databasePath($databaseName);

        return $baseConfig;
    }

    private function databasePath(string $name): string
    {
        if (! preg_match('/\A[a-zA-Z0-9_-]+\z/', $name)) {
            throw new InvalidArgumentException('Invalid tenant database name.');
        }

        return (config('tenancy.database.sqlite_path') ?: database_path()).DIRECTORY_SEPARATOR.$name;
    }
}
