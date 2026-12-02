<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Database dump binaries
    |--------------------------------------------------------------------------
    |
    | Set MYSQLDUMP_PATH in .env when mysqldump is not available in PATH.
    | For Laragon this can point to .../bin/mysql/.../bin/mysqldump.exe.
    | Set PGDUMP_PATH in .env when pg_dump is not available in PATH.
    |
    |
    */

    'mysqldump_path' => env('MYSQLDUMP_PATH', 'mysqldump'),
    'pg_dump_path' => env('PGDUMP_PATH', 'pg_dump'),

];
