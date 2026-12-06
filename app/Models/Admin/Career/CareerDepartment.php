<?php

namespace App\Models\Admin\Career;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class CareerDepartment extends Model
{
    use HasFactory;

    private static $career_department, $career_departments;

    public static function createCareerDepartment($request)
    {
        try{
            self::$career_department     = new CareerDepartment();
            self::saveBasicInfo(self::$career_department, $request);
            self::$career_department->save();
            return self::$career_department;
        }catch (ModelNotFoundException $e){
            return view('admin.error.error');
        }
    }

    public static function updateCareerDepartment($request, $id)
    {
        try{
            self::$career_department = CareerDepartment::find($id);
            self::saveBasicInfo(self::$career_department, $request);
            self::$career_department->update();
        }catch (ModelNotFoundException $e){
            return view('admin.error.error');
        }
    }

     public static function boot()
    {
        parent::boot();
        self::creating(function($career_department){
            $career_department->slug = Str::slug($career_department->name, '-');
        });
        self::updating(function($career_department){
            $career_department->slug = Str::slug($career_department->name, '-');
        });
    }

    public static function deleteCareerDepartment($id)
    {
        try {
            self::$career_department = CareerDepartment::findOrFail($id);

            // Delete related designations
            if (self::$career_department->career_designations()->exists()) {
                foreach (self::$career_department->career_designations as $careerDesignation) {
                    // Delete related job posts
                    if ($careerDesignation->career_job_posts()->exists()) {
                        foreach ($careerDesignation->career_job_posts as $jobPost) {
                            // Delete related job applications
                            if ($jobPost->career_job_applications()->exists()) {
                                foreach ($jobPost->career_job_applications as $application) {
                                    // Delete images from storage
                                    if (file_exists($application->resume)) {
                                        unlink($application->resume);
                                    }
                                    // Delete job application
                                    $application->delete();
                                }
                            }
                            $jobPost->delete();
                        }
                    }
                    $careerDesignation->delete();
                }
            }

            // Delete the department itself
            self::$career_department->delete();

        } catch (ModelNotFoundException $e) {
            return view('admin.error.error');
        }
    }


    public static function saveBasicInfo($career_department, $request)
    {
        self::$career_department->name = $request->name;
    }

    public function career_designations()
    {
        return $this->hasMany(CareerDesignation::class);
    }

    public function career_job_posts()
    {
        return $this->hasMany(CareerJobPost::class);
    }


    public function career_job_applications()
    {
        return $this->hasMany(CareerJobApplication::class);
    }

}
