<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobFeedbackDispute extends Model
{
    use HasFactory;

    const FEEDBACK_DISPUTE_BY_EMPLOYER = "employer";
    const FEEDBACK_DISPUTE_BY_FREELANCER = "freelancer";

    protected $fillable = [
        "feedback_id",
        "user_type",
        "comment",
        "status",
    ];
}