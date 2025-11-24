<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Job;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 1)
            ->withCount('jobs') // This will add a `jobs_count` field
            ->orderBy('name', 'ASC')
            ->take(8)
            ->get();


        $newCategories = Category::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get();

			$featuredJobs = Job::where('status', 1)
			->where('isFeatured', 1) // Fetch featured jobs first
			->with('jobType') // Load the relationship after
			->orderBy('created_at', 'DESC')
			->take(6)
			->get();
		

        $latestJobs = Job::where('status', 1)
            ->with('jobType') // Corrected relationship name
            ->orderBy('created_at', 'DESC')
            ->take(6)
            ->get();

        return view('front.home', [
            'categories' => $categories,
            'featuredJobs' => $featuredJobs,
            'latestJobs' => $latestJobs,
            'newCategories' => $newCategories
        ]);
    }
}