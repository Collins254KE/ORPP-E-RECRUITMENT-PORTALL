<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // Existing fields
            $table->unsignedBigInteger('job_listing_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['Processing', 'Interviews', 'Shortlisted', 'Closed'])
                  ->default('Processing');
            $table->unsignedBigInteger('updated_by')->nullable();

          

            // Foreign keys
            $table->foreign('job_listing_id')->references('id')->on('job_listings')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['job_listing_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['updated_by']);
        });

        Schema::dropIfExists('applications');
    }
};
