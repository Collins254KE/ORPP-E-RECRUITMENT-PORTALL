<?php

namespace App\Services;

use App\Models\AcademicRecord;
use App\Models\EmploymentHistory;
use App\Models\Application;
use App\Models\JobListing;

class AutoShortlistService
{
    /**
     * Runs auto-shortlisting for one application.
     */
    public function evaluate(Application $application): bool
    {
        $userId = $application->user_id;
        $job = JobListing::find($application->job_listing_id);

        if (!$job) {
            return false;
        }

        // 1. Calculate total experience (in years)
        $experienceYears = $this->calculateExperience($userId);

        // 2. Get highest qualification code (numeric)
        $highestQualificationCode = $this->highestQualificationCode($userId);

        // 3. Compare with job requirements (numeric)
        $minQualificationCode = (int) ($job->min_qualification ?? 0);
        $meetsQualification = $this->meetsQualification($highestQualificationCode, $minQualificationCode);

        $minExperience = (int) ($job->min_experience ?? 0);
        $meetsExperience = $experienceYears >= $minExperience;

        // 4. Compute score (0–100)
        $score = 0;
        if ($meetsQualification) $score += 60;
        if ($meetsExperience) $score += 40;

        // 5. Auto-shortlist if criteria met
        if ($meetsQualification && $meetsExperience) {
            $application->status = 'Shortlisted';
            $application->auto_shortlisted = true;
        }

        // 6. Persist computed values
        $application->experience_years = $experienceYears;
        $application->qualification_level = $highestQualificationCode;
        $application->score = $score;
        $application->save();

        return true;
    }

    /**
     * Calculate total experience in years.
     */
    private function calculateExperience(int $userId): float
    {
        $jobs = EmploymentHistory::where('user_id', $userId)->get();
        $totalDays = 0;

        foreach ($jobs as $job) {
            $start = $job->date_joined ? strtotime($job->date_joined) : null;
            $end = $job->date_left ? strtotime($job->date_left) : time();

            if ($start) {
                $totalDays += ($end - $start) / 86400;
            }
        }

        return round($totalDays / 365, 2); // total years
    }

    /**
     * Get highest qualification code from academic records.
     */
    private function highestQualificationCode(int $userId): ?int
    {
        $records = AcademicRecord::where('user_id', $userId)->get();
        if ($records->isEmpty()) return null;

        $highestCode = 0;

        foreach ($records as $rec) {
            $code = (int) $rec->qualification_code;
            if ($code > $highestCode) {
                $highestCode = $code;
            }
        }

        return $highestCode;
    }

    /**
     * Check if candidate meets required qualification (numeric).
     */
    private function meetsQualification(?int $userCode, ?int $requiredCode): bool
    {
        if (!$requiredCode) return true; // no requirement
        if (!$userCode) return false;

        return $userCode >= $requiredCode;
    }
}
