<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobOnDayTable extends Migration
{
    public function up()
    {
        Schema::create('job_on_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId("job_post_id")->constrained();
            $table->foreignId("employer_id")->constrained("users", "id");
            $table->foreignId("freelancer_id")->constrained("users", "id");
            $table->date("job_date");
            $table->integer('status')->comment("0. Not attend 1.Freelancer Attend 2.Employer verified attendance 3. Feedback Notification Send 4. Feedback Week notification send");
            $table->boolean("is_notified")->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_on_days');
    }
}