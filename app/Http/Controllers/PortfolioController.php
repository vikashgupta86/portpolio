<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Certification;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $experiences = Experience::orderByDesc('is_current')
            ->orderBy('display_order')
            ->orderByDesc('start_date')
            ->get();
        $educations = Education::orderBy('display_order')
            ->orderByDesc('start_date')
            ->get();
        $skills = Skill::orderBy('display_order')->orderBy('name')->get();
        $certifications = Certification::orderBy('display_order')->orderBy('title')->get();

        return view('portfolio', compact(
            'profile',
            'experiences',
            'educations',
            'skills',
            'certifications'
        ));
    }
}

