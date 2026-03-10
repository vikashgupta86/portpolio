@extends('layouts.app')

@section('title', 'Admin Dashboard | Portfolio')

@section('content')
    <div style="margin-top:2rem;display:flex;justify-content:space-between;gap:1rem;align-items:center;flex-wrap:wrap;">
        <div>
            <div class="section-title">Admin dashboard</div>
            <h1 style="margin:0 0 0.2rem;font-size:1.4rem;">Portfolio CMS</h1>
            <p class="muted" style="margin:0;font-size:0.86rem;">
                Manage the content that powers your public portfolio – profile, experience, education, skills, and certifications.
            </p>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn-ghost">Logout</button>
        </form>
    </div>

    <div class="grid" style="margin-top:1.5rem;grid-template-columns:repeat(5,minmax(0,1fr));gap:0.9rem;">
        <div class="card glass" style="padding:0.9rem 0.95rem;">
            <div style="font-size:0.8rem;color:var(--text-muted);display:flex;justify-content:space-between;align-items:center;">
                <span>Experience</span>
                <span>💼</span>
            </div>
            <div style="margin-top:0.35rem;font-size:1.1rem;font-weight:600;">
                {{ $experiences->count() }}
            </div>
        </div>
        <div class="card glass" style="padding:0.9rem 0.95rem;">
            <div style="font-size:0.8rem;color:var(--text-muted);display:flex;justify-content:space-between;align-items:center;">
                <span>Education</span>
                <span>🎓</span>
            </div>
            <div style="margin-top:0.35rem;font-size:1.1rem;font-weight:600;">
                {{ $educations->count() }}
            </div>
        </div>
        <div class="card glass" style="padding:0.9rem 0.95rem;">
            <div style="font-size:0.8rem;color:var(--text-muted);display:flex;justify-content:space-between;align-items:center;">
                <span>Skills</span>
                <span>🛠</span>
            </div>
            <div style="margin-top:0.35rem;font-size:1.1rem;font-weight:600;">
                {{ $skills->count() }}
            </div>
        </div>
        <div class="card glass" style="padding:0.9rem 0.95rem;">
            <div style="font-size:0.8rem;color:var(--text-muted);display:flex;justify-content:space-between;align-items:center;">
                <span>Certificates</span>
                <span>📜</span>
            </div>
            <div style="margin-top:0.35rem;font-size:1.1rem;font-weight:600;">
                {{ $certifications->count() }}
            </div>
        </div>
        <div class="card glass" style="padding:0.9rem 0.95rem;">
            <div style="font-size:0.8rem;color:var(--text-muted);display:flex;justify-content:space-between;align-items:center;">
                <span>Messages</span>
                <span>✉️</span>
            </div>
            <div style="margin-top:0.35rem;font-size:1.1rem;font-weight:600;">
                {{ $messages->count() }}
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success" style="margin-top:1rem;">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid" style="margin-top:1.8rem;">
        <section class="card glass">
            <div class="section-title">Profile</div>
            <h2 style="margin:0 0 0.9rem;font-size:1.05rem;">Basic information</h2>
            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0.6rem;">
                    <div>
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Name</label>
                        <input type="text" name="name" value="{{ old('name', optional($profile)->name) }}" class="form-control" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Title</label>
                        <input type="text" name="title" value="{{ old('title', optional($profile)->title) }}" class="form-control">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Email</label>
                        <input type="email" name="email" value="{{ old('email', optional($profile)->email) }}" class="form-control">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', optional($profile)->phone) }}" class="form-control">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Location</label>
                        <input type="text" name="location" value="{{ old('location', optional($profile)->location) }}" class="form-control">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">LinkedIn URL</label>
                        <input type="text" name="linkedin" value="{{ old('linkedin', optional($profile)->linkedin) }}" class="form-control">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">GitHub URL</label>
                        <input type="text" name="github" value="{{ old('github', optional($profile)->github) }}" class="form-control">
                    </div>
                </div>
                <div style="margin-top:0.7rem;">
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Short summary</label>
                    <textarea name="summary" rows="3" class="form-control">{{ old('summary', optional($profile)->summary) }}</textarea>
                </div>
                <div style="margin-top:0.7rem;">
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">About / bio</label>
                    <textarea name="about" rows="4" class="form-control">{{ old('about', optional($profile)->about) }}</textarea>
                </div>
                <div style="margin-top:0.9rem;display:flex;justify-content:flex-end;">
                    <button type="submit" class="btn-primary">Save profile</button>
                </div>
            </form>
        </section>

        <section class="card glass">
            <div class="section-title">Recent messages</div>
            <h2 style="margin:0 0 0.9rem;font-size:1.05rem;">Contact form</h2>
            @if($messages->isEmpty())
                <p class="muted" style="font-size:0.84rem;">No messages yet.</p>
            @else
                <div style="max-height:320px;overflow:auto;">
                    <table>
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Received</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($messages as $msg)
                            <tr>
                                <td>{{ $msg->name }}</td>
                                <td>{{ $msg->email }}</td>
                                <td>{{ $msg->subject }}</td>
                                <td>{{ $msg->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    <section class="card glass" style="margin-top:1.75rem;">
        <div class="section-title">Experience</div>
        <h2 style="margin:0 0 0.9rem;font-size:1.05rem;">Add new role</h2>
        <form method="POST" action="{{ route('admin.experiences.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0.6rem;">
                <div>
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Role</label>
                    <input type="text" name="role" class="form-control" required>
                </div>
                <div>
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Company</label>
                    <input type="text" name="company" class="form-control" required>
                </div>
                <div>
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Location</label>
                    <input type="text" name="location" class="form-control">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0.6rem;margin-top:0.6rem;">
                <div>
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Start date</label>
                    <input type="date" name="start_date" class="form-control">
                </div>
                <div>
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">End date</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
                <div style="display:flex;align-items:center;gap:0.4rem;margin-top:1.45rem;">
                    <input type="checkbox" name="is_current" value="1" id="exp_is_current" style="width:auto;">
                    <label for="exp_is_current" style="font-size:0.8rem;color:var(--text-muted);">Current role</label>
                </div>
            </div>
            <div style="margin-top:0.6rem;">
                <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Description</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Key responsibilities, achievements, tech stack"></textarea>
            </div>
            <div style="margin-top:0.6rem;display:flex;justify-content:flex-end;">
                <button type="submit" class="btn-primary">Add experience</button>
            </div>
        </form>

        @if($experiences->isNotEmpty())
            <h3 style="margin:1.5rem 0 0.7rem;font-size:0.95rem;">Existing experience</h3>
            <div style="overflow:auto;">
                <table>
                    <thead>
                    <tr>
                        <th>Role</th>
                        <th>Company</th>
                        <th>Period</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($experiences as $exp)
                        <tr>
                            <td>{{ $exp->role }}</td>
                            <td>{{ $exp->company }}</td>
                            <td>
                                @if($exp->start_date)
                                    {{ $exp->start_date->format('M Y') }} –
                                @endif
                                @if($exp->is_current)
                                    Present
                                @elseif($exp->end_date)
                                    {{ $exp->end_date->format('M Y') }}
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('admin.experiences.destroy', $exp) }}" onsubmit="return confirm('Delete this experience?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost" style="border-color:rgba(248,113,113,0.6);color:#fecaca;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="card glass" style="margin-top:1.75rem;">
        <div class="section-title">Education & skills</div>
        <div style="display:grid;grid-template-columns:1.4fr 1fr;gap:1.25rem;flex-wrap:wrap;">
            <div>
                <h2 style="margin:0 0 0.7rem;font-size:1.05rem;">Education</h2>
                <form method="POST" action="{{ route('admin.educations.store') }}" style="margin-bottom:1rem;">
                    @csrf
                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0.6rem;">
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Degree</label>
                            <input type="text" name="degree" class="form-control" required>
                        </div>
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Institution</label>
                            <input type="text" name="institution" class="form-control" required>
                        </div>
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Location</label>
                            <input type="text" name="location" class="form-control">
                        </div>
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Score label</label>
                            <input type="text" name="score_label" placeholder="CGPA / Percentage" class="form-control">
                        </div>
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Score value</label>
                            <input type="text" name="score_value" placeholder="e.g. 8.33 / 76.20%" class="form-control">
                        </div>
                    </div>
                    <div style="margin-top:0.7rem;display:flex;justify-content:flex-end;">
                        <button type="submit" class="btn-primary">Add education</button>
                    </div>
                </form>

                @if($educations->isNotEmpty())
                    <div style="max-height:260px;overflow:auto;">
                        <table>
                            <thead>
                            <tr>
                                <th>Degree</th>
                                <th>Institution</th>
                                <th>Score</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($educations as $edu)
                                <tr>
                                    <td>{{ $edu->degree }}</td>
                                    <td>{{ $edu->institution }}</td>
                                    <td>
                                        @if($edu->score_label && $edu->score_value)
                                            {{ $edu->score_label }}: {{ $edu->score_value }}
                                        @endif
                                    </td>
                                    <td style="text-align:right;">
                                        <form method="POST" action="{{ route('admin.educations.destroy', $edu) }}" onsubmit="return confirm('Delete this education?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-ghost" style="border-color:rgba(248,113,113,0.6);color:#fecaca;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div>
                <h2 style="margin:0 0 0.7rem;font-size:1.05rem;">Skills</h2>
                <form method="POST" action="{{ route('admin.skills.store') }}" style="margin-bottom:1rem;">
                    @csrf
                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0.6rem;">
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Skill name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Category</label>
                            <input type="text" name="category" placeholder="Backend / Frontend / Tools" class="form-control">
                        </div>
                    </div>
                    <div style="margin-top:0.7rem;display:flex;justify-content:flex-end;">
                        <button type="submit" class="btn-primary">Add skill</button>
                    </div>
                </form>

                @if($skills->isNotEmpty())
                    <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
                        @foreach($skills as $skill)
                            <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Delete this skill?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="chip" style="background:rgba(15,23,42,0.9);cursor:pointer;">
                                    <span>{{ $skill->name }}</span>
                                    <span style="color:var(--danger);font-size:0.8rem;">×</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="card glass" style="margin-top:1.75rem;">
        <div class="section-title">Certifications</div>
        <h2 style="margin:0 0 0.7rem;font-size:1.05rem;">Courses & credentials</h2>
        <form method="POST" action="{{ route('admin.certifications.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:2fr 1.5fr 1.5fr;gap:0.6rem;">
                <div>
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div>
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Provider</label>
                    <input type="text" name="provider" class="form-control">
                </div>
                <div>
                    <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Certificate link</label>
                    <input type="text" name="link" class="form-control">
                </div>
            </div>
            <div style="margin-top:0.7rem;display:flex;justify-content:flex-end;">
                <button type="submit" class="btn-primary">Add certification</button>
            </div>
        </form>

        @if($certifications->isNotEmpty())
            <div style="margin-top:1rem;max-height:260px;overflow:auto;">
                <table>
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Provider</th>
                        <th>Link</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($certifications as $cert)
                        <tr>
                            <td>{{ $cert->title }}</td>
                            <td>{{ $cert->provider }}</td>
                            <td>
                                @if($cert->link)
                                    <a href="{{ $cert->link }}" target="_blank" style="color:#a5b4fc;font-size:0.78rem;">Open</a>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('admin.certifications.destroy', $cert) }}" onsubmit="return confirm('Delete this certification?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost" style="border-color:rgba(248,113,113,0.6);color:#fecaca;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

