<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Job;
use App\Models\SavedJob;
use App\Models\JobApplication;
use App\Models\JobType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class JobsController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', 1)->get();
        $jobTypes = JobType::where('status', 1)->get();

        // Correctly eager load relationships
        $jobs = Job::where('status', 1);
        if(!empty($request->keyword)){

            $jobs=$jobs->where(function($query) use($request){
                $query->orWhere('title','like','%'.$request->keyword.'%');
                $query->orWhere('keywords','like','%'.$request->keyword.'%');



            });
        }
        if(!empty($request->location)){
            $jobs=$jobs->where('location',$request->location);

        }
        
        if(!empty($request->category)){
            $jobs=$jobs->where('category_id',$request->category);

        }

        $jobTypeArray=[];

        if(!empty($request->job_type)){
            $jobTypeArray = explode(',', $request->job_type);
            $jobs = $jobs->whereIn('job_type_id', $jobTypeArray);
        }
        
        

        if(!empty($request->experience)){
            $jobs=$jobs->where('experience',$request->experience);

        }


        $jobs=$jobs->with(['jobType','category']);
        if(!empty( $request->sort==0))
        {
            $jobs=$jobs  ->orderBy('created_at', 'ASC');
        } else{
            $jobs=$jobs  ->orderBy('created_at', 'DESC');
        }
       
        $jobs=$jobs  ->paginate(9);

        return view('front.jobs', [
            'categories' => $categories,
            'jobTypes' => $jobTypes,
            'jobs' => $jobs,
            'jobTypeArray'=>$jobTypeArray
        ]);
    }

    public function detail($id)
    {
        $job=Job::where([
                                    'id'=>$id,
                                    'status'=>1
                                ])->with(['jobType','category'])->first();

        if($job == null){
            abort(404);
        }

        $count=0;
        if(Auth::user()){
        $count= SavedJob::where([

            'user_id'=> Auth::user()->id,
            'job_id'=>$id
        ])->count();
        }
    

           $applications = JobApplication::where('job_id',$id)->with('user')->get();

        return view('front.jobDetail',['job'=>$job,
                                                    'count'=>$count,
                                                    'applications' =>$applications
                                                ]);
    }

    public function applyJob(Request $request)
    {
        $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'cover_letter' => 'required|string',
            'resume' => 'required|file|mimes:pdf|max:2048',
            'expected_salary' => 'nullable|numeric'
        ]);
    
        $job = Job::find($request->job_id);
        
        if (!$job || $job->user_id == Auth::id()) {
            return response()->json(['status' => false, 'message' => 'you can not apply to your own job .']);
        }
    
        $exists = JobApplication::where([
            'user_id' => Auth::id(),
            'job_id' => $job->id
        ])->exists();
    
        if ($exists) {
            return response()->json(['status' => false, 'message' => 'You already applied on this job.']);
        }
    
        // Save resume
        $resumePath = $request->file('resume')->store('resumes', 'public');
    
        // Create application
        $application = new JobApplication();
        $application->job_id = $job->id;
        $application->user_id = Auth::id();
        $application->employer_id = $job->user_id;
        $application->applied_date = now();
        $application->cover_letter = $request->cover_letter;
        $application->resume = $resumePath;
        $application->expected_salary = $request->expected_salary;
        $application->save();
    
        return response()->json(['status' => true, 'message' => 'Application submitted successfully.']);
    }
    

    public function saveJob(Request $request)
{
    $id =$request->id;

    $job =Job::find($id);
    if($job == null ){

        session()->flash('error','Job not found');
            return response()->json([
                'status' =>false,
                
            ]);
    }

    $count= SavedJob::where([

        'user_id'=> Auth::user()->id,
        'job_id'=>$id
    ])->count();

    if($count>0){
        session()->flash('error','You already saved this job.');
            return response()->json([
                'status' =>false,
                
            ]);
    }

    $savedJob = new SavedJob;
    $savedJob->job_id=$id;
    $savedJob->user_id=Auth::user()->id;
    $savedJob->save();

    session()->flash('success','You have successfully saved the job.');
            return response()->json([
                'status' =>true,
                
            ]);

}

}