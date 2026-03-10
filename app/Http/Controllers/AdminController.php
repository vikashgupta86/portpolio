<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Certification;
use App\Models\Message;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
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
        $messages = Message::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'profile',
            'experiences',
            'educations',
            'skills',
            'certifications',
            'messages'
        ));
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'github' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'about' => ['nullable', 'string'],
        ]);

        Profile::updateOrCreate(['id' => optional(Profile::first())->id], $data);

        return redirect()->route('admin.dashboard')->with('status', 'Profile updated successfully.');
    }

    public function storeExperience(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'is_current' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_current'] = $request->boolean('is_current');

        Experience::create($data);

        return redirect()->route('admin.dashboard')->with('status', 'Experience added.');
    }

    public function updateExperience(Request $request, Experience $experience)
    {
        $data = $request->validate([
            'role' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'is_current' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_current'] = $request->boolean('is_current');

        $experience->update($data);

        return redirect()->route('admin.dashboard')->with('status', 'Experience updated.');
    }

    public function destroyExperience(Experience $experience)
    {
        $experience->delete();

        return redirect()->route('admin.dashboard')->with('status', 'Experience removed.');
    }

    public function storeEducation(Request $request)
    {
        $data = $request->validate([
            'degree' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'score_label' => ['nullable', 'string', 'max:50'],
            'score_value' => ['nullable', 'string', 'max:50'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Education::create($data);

        return redirect()->route('admin.dashboard')->with('status', 'Education added.');
    }

    public function updateEducation(Request $request, Education $education)
    {
        $data = $request->validate([
            'degree' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'score_label' => ['nullable', 'string', 'max:50'],
            'score_value' => ['nullable', 'string', 'max:50'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $education->update($data);

        return redirect()->route('admin.dashboard')->with('status', 'Education updated.');
    }

    public function destroyEducation(Education $education)
    {
        $education->delete();

        return redirect()->route('admin.dashboard')->with('status', 'Education removed.');
    }

    public function storeSkill(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Skill::create($data);

        return redirect()->route('admin.dashboard')->with('status', 'Skill added.');
    }

    public function destroySkill(Skill $skill)
    {
        $skill->delete();

        return redirect()->route('admin.dashboard')->with('status', 'Skill removed.');
    }

    public function storeCertification(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'provider' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Certification::create($data);

        return redirect()->route('admin.dashboard')->with('status', 'Certification added.');
    }

    public function destroyCertification(Certification $certification)
    {
        $certification->delete();

        return redirect()->route('admin.dashboard')->with('status', 'Certification removed.');
    }
}

