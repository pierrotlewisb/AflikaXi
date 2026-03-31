<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite ne supporte pas MODIFY COLUMN et n'applique pas les contraintes ENUM.
        // La valeur 'moderator' peut déjà être insérée dans la colonne role en SQLite.
        // Cette migration ne s'exécute que sur MySQL/MariaDB.
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'vendor', 'buyer', 'moderator') NOT NULL DEFAULT 'buyer'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'vendor', 'buyer') NOT NULL DEFAULT 'buyer'");
        }
    }
};
