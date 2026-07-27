<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cloud_templates', function (Blueprint $table) {
            $table->string('thumbnail')->nullable();
            $table->string('zip_file')->nullable();
            $table->json('screenshots')->nullable();
        });

        // Migrate existing data
        $templates = \App\Models\Plugins\TemplateCloudHost\CloudTemplate::all();
        foreach ($templates as $template) {
            $thumbnail = $template->files()->where('purpose', 'thumbnail')->first();
            $zip = $template->files()->where('purpose', 'zip-file')->first();
            $screenshots = $template->files()->where('purpose', 'screenshot')->get();

            if ($thumbnail) $template->thumbnail = '/media/' . $thumbnail->file_name;
            if ($zip) $template->zip_file = '/media/' . $zip->file_name;
            
            if ($screenshots->isNotEmpty()) {
                $screenshotUrls = [];
                foreach ($screenshots as $screenshot) {
                    $screenshotUrls[] = '/media/' . $screenshot->file_name;
                }
                $template->screenshots = $screenshotUrls;
            }

            $template->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cloud_templates', function (Blueprint $table) {
            $table->dropColumn(['thumbnail', 'zip_file', 'screenshots']);
        });
    }
};
