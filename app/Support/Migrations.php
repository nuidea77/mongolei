<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;
use Throwable;

/** database updates (migrations) not yet run: the admin runs them with a button, no terminal needed */
class Migrations
{
    public static function pending(): array
    {
        try {
            $migrator = app('migrator');
            if (! $migrator->repositoryExists()) {
                return [];
            }
            $files = array_keys($migrator->getMigrationFiles([database_path('migrations')]));

            return array_values(array_diff($files, $migrator->getRepository()->getRan()));
        } catch (Throwable) {
            return [];
        }
    }
}
