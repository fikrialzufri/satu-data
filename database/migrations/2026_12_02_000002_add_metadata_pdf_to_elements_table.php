<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetadataPdfToElementsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('element', 'metadata_pdf')) {
            Schema::table('element', function (Blueprint $table) {
                $table->string('metadata_pdf')->nullable()->after('dokumentasi');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('element', 'metadata_pdf')) {
            Schema::table('element', function (Blueprint $table) {
                $table->dropColumn('metadata_pdf');
            });
        }
    }
}
