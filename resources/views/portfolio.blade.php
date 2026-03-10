@extends('layouts.app')

@section('title', ($profile->name ?? 'Vikash Kumar') . ' | Laravel & PHP Developer')

@section('content')
    <div class="grid" style="margin-bottom: 2.25rem;align-items:stretch;">
        <section class="card" style="position:relative;overflow:hidden;">
            <div style="position:absolute;inset:auto -40%;top:-40%;height:260px;background:radial-gradient(circle at 10% 0%, rgba(59,130,246,0.45), transparent 55%);opacity:0.35;pointer-events:none;"></div>
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1.9rem;position:relative;z-index:1;">
                <div style="flex:1 1 0;min-width:0;">
                    <div class="section-title">Laravel / PHP Developer</div>
                    <h1 style="font-size:2.05rem;margin:0 0 0.5rem;font-weight:680;">
                        {{ $profile->name ?? 'Vikash Kumar' }}
                    </h1>
                    <p style="margin:0 0 0.9rem;font-size:1rem;color:var(--text-muted);max-width:34rem;">
                        {{ $profile->summary ?? 'Dedicated Laravel Developer with 2+ years experience building scalable web applications, CMS platforms, and secure government/enterprise solutions.' }}
                    </p>
                    <div style="display:flex;flex-wrap:wrap;gap:0.55rem;margin-top:0.6rem;">
                        @if(($profile->location ?? null))
                            <span class="chip">
                                <span>📍</span>
                                <span>{{ $profile->location }}</span>
                            </span>
                        @else
                            <span class="chip">
                                <span>📍</span>
                                <span>New Delhi, India</span>
                            </span>
                        @endif
                        <span class="chip">
                            <span>💼</span>
                            <span>2+ years · Laravel / PHP</span>
                        </span>
                        <span class="chip">
                            <span>✅</span>
                            <span>GIGW &amp; DBIM-compliant projects</span>
                        </span>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:0.85rem;margin-top:1.55rem;align-items:center;">
                        <a href="#contact" class="btn-primary">
                            <span>Let’s work together</span>
                        </a>
                        <div style="display:flex;gap:0.5rem;align-items:center;">
                            @if(($profile->linkedin ?? null))
                                <a href="{{ $profile->linkedin }}" target="_blank" class="btn-ghost">
                                    LinkedIn
                                </a>
                            @else
                                <a href="https://linkedin.com/in/vikash-kumar-computer-science" target="_blank" class="btn-ghost">
                                    LinkedIn
                                </a>
                            @endif
                            @if(($profile->github ?? null))
                                <a href="{{ $profile->github }}" target="_blank" class="btn-ghost">
                                    GitHub
                                </a>
                            @else
                                <a href="https://github.com/Vikashgupta95239" target="_blank" class="btn-ghost">
                                    GitHub
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div style="min-width:260px;max-width:290px;display:flex;flex-direction:column;gap:1rem;">
                    <div style="border-radius:1.25rem;padding:0.18rem;background:
                        conic-gradient(from 160deg, rgba(129,140,248,0.9), rgba(236,72,153,0.85), rgba(56,189,248,0.85), rgba(129,140,248,0.9));
                        box-shadow:0 24px 90px rgba(15,23,42,0.95);">
                        <div style="border-radius:1.1rem;overflow:hidden;background:#020617;">
                            <img
                                src="https://images.pexels.com/photos/1181675/pexels-photo-1181675.jpeg?auto=compress&cs=tinysrgb&w=800"
                                alt="Developer workspace"
                                style="width:100%;height:210px;object-fit:cover;display:block;filter:saturate(1.05) contrast(1.05);"
                            >
                        </div>
                    </div>
                    <div class="glass" style="padding:1.1rem;border-radius:1.1rem;">
                        <div style="font-size:0.78rem;text-transform:uppercase;letter-spacing:0.14em;color:var(--text-muted);margin-bottom:0.4rem;">
                            Current role
                        </div>
                        <div style="font-size:0.94rem;font-weight:550;margin-bottom:0.1rem;">
                            PHP Developer
                        </div>
                        <div style="font-size:0.82rem;color:var(--text-muted);">
                            ABM Knowledgeware Ltd · India
                        </div>
                        <div class="badge-soft" style="margin-top:0.65rem;display:inline-flex;align-items:center;gap:0.3rem;">
                            <span style="width:7px;height:7px;border-radius:999px;background:#22c55e;"></span>
                            <span>Actively contributing to web-based enterprise applications</span>
                        </div>
                        <div style="margin-top:0.9rem;border-top:1px dashed rgba(148,163,184,0.35);padding-top:0.7rem;font-size:0.78rem;color:var(--text-muted);">
                            Previously Jr. PHP / Laravel Developer at Silver Touch Technologies Ltd., delivering government websites aligned with GIGW &amp; DBIM 3.0.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card glass">
            <div class="section-title">At a glance</div>
            <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.9rem;font-size:0.85rem;">
                <li>
                    <strong style="display:block;font-size:0.84rem;margin-bottom:0.15rem;">Core stack</strong>
                    <span class="muted">PHP, Laravel, CakePHP, MySQL, JavaScript, jQuery, AJAX, HTML, CSS, Bootstrap</span>
                </li>
                <li>
                    <strong style="display:block;font-size:0.84rem;margin-bottom:0.15rem;">What I enjoy</strong>
                    <span class="muted">Designing clean backend architectures, building CMS modules, integrating REST APIs, and making government/enterprise systems easier to manage.</span>
                </li>
                <li>
                    <strong style="display:block;font-size:0.84rem;margin-bottom:0.15rem;">Strengths</strong>
                    <span class="muted">Problem-solving, ownership, working with distributed teams, handling tight deadlines, and continuously upskilling through real projects & courses.</span>
                </li>
            </ul>
        </section>
    </div>

    <section class="card glass" style="margin-bottom:2.25rem;">
        <div class="section-title">Selected work</div>
        <h2 style="margin:0 0 1rem;font-size:1.16rem;">Recent projects & directions</h2>
        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1.1rem;">
            <article style="border-radius:1.1rem;overflow:hidden;background:rgba(15,23,42,0.95);border:1px solid rgba(148,163,184,0.18);display:flex;flex-direction:column;min-height:100%;">
                <div style="position:relative;overflow:hidden;">
                    <img src="https://images.pexels.com/photos/1181671/pexels-photo-1181671.jpeg?auto=compress&cs=tinysrgb&w=900"
                         alt="Admin dashboard UI"
                         style="width:100%;height:155px;object-fit:cover;display:block;">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(15,23,42,0.9), transparent 45%);"></div>
                </div>
                <div style="padding:0.85rem 0.9rem 0.95rem;display:flex;flex-direction:column;gap:0.4rem;flex:1;">
                    <span class="chip" style="font-size:0.74rem;">Enterprise CMS · Laravel</span>
                    <h3 style="margin:0;font-size:0.92rem;">Government CMS Portal</h3>
                    <p class="muted" style="margin:0;font-size:0.8rem;">
                        Modular backend for managing dynamic content, menus, and media with strict accessibility and security requirements.
                    </p>
                </div>
            </article>

            <article style="border-radius:1.1rem;overflow:hidden;background:rgba(15,23,42,0.95);border:1px solid rgba(148,163,184,0.18);display:flex;flex-direction:column;min-height:100%;">
                <div style="position:relative;overflow:hidden;">
                    <img src="https://images.pexels.com/photos/3861964/pexels-photo-3861964.jpeg?auto=compress&cs=tinysrgb&w=900"
                         alt="API integration"
                         style="width:100%;height:155px;object-fit:cover;display:block;">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(15,23,42,0.9), transparent 45%);"></div>
                </div>
                <div style="padding:0.85rem 0.9rem 0.95rem;display:flex;flex-direction:column;gap:0.4rem;flex:1;">
                    <span class="chip" style="font-size:0.74rem;">REST APIs · Integrations</span>
                    <h3 style="margin:0;font-size:0.92rem;">Gov platform integrations</h3>
                    <p class="muted" style="margin:0;font-size:0.8rem;">
                        Connecting Laravel backends with government and third‑party services, handling auth, auditing, and reliability.
                    </p>
                </div>
            </article>

            <article style="border-radius:1.1rem;overflow:hidden;background:rgba(15,23,42,0.95);border:1px solid rgba(148,163,184,0.18);display:flex;flex-direction:column;min-height:100%;">
                <div style="position:relative;overflow:hidden;">
                    <img src="https://images.pexels.com/photos/1181467/pexels-photo-1181467.jpeg?auto=compress&cs=tinysrgb&w=900"
                         alt="Clean responsive UI"
                         style="width:100%;height:155px;object-fit:cover;display:block;">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(15,23,42,0.9), transparent 45%);"></div>
                </div>
                <div style="padding:0.85rem 0.9rem 0.95rem;display:flex;flex-direction:column;gap:0.4rem;flex:1;">
                    <span class="chip" style="font-size:0.74rem;">Frontend · UX</span>
                    <h3 style="margin:0;font-size:0.92rem;">Responsive UI components</h3>
                    <p class="muted" style="margin:0;font-size:0.8rem;">
                        Building accessible, responsive layouts using Bootstrap, custom CSS, and JavaScript for smooth user flows.
                    </p>
                </div>
            </article>
        </div>
    </section>

    <section class="card glass" style="margin-bottom:2.25rem;">
        <div class="section-title">How I work</div>
        <h2 style="margin:0 0 0.8rem;font-size:1.12rem;">Pragmatic, reliable, and calm under pressure</h2>
        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem;font-size:0.85rem;">
            <div>
                <h3 style="margin:0 0 0.4rem;font-size:0.9rem;">1. Understand the real problem</h3>
                <p class="muted" style="margin:0;">
                    I like to clarify requirements up‑front – business goals, constraints, and edge cases – so the solution is aligned with what stakeholders actually need, not just what’s written in the ticket.
                </p>
            </div>
            <div>
                <h3 style="margin:0 0 0.4rem;font-size:0.9rem;">2. Design simple, maintainable solutions</h3>
                <p class="muted" style="margin:0;">
                    I prefer clear Laravel architectures, readable code, and small, testable modules: clean controllers, well‑structured models, and predictable APIs that are easy for teams to extend later.
                </p>
            </div>
            <div>
                <h3 style="margin:0 0 0.4rem;font-size:0.9rem;">3. Own delivery & quality</h3>
                <p class="muted" style="margin:0;">
                    I’m comfortable debugging production issues, working with audit teams, and iterating quickly based on feedback – especially in environments with accessibility, security, and compliance checks.
                </p>
            </div>
        </div>
    </section>

    <div class="grid" id="experience" style="margin-bottom:2rem;">
        <section class="card glass">
            <div class="section-title">Experience</div>
            <h2 style="margin:0 0 1.1rem;font-size:1.15rem;">Professional journey</h2>

            @forelse($experiences as $exp)
                <article style="padding:0.9rem 0;border-top:1px solid rgba(31,41,55,0.8);">
                    <div style="display:flex;justify-content:space-between;gap:0.85rem;align-items:flex-start;flex-wrap:wrap;">
                        <div>
                            <div style="font-weight:550;font-size:0.97rem;">
                                {{ $exp->role }}
                            </div>
                            <div style="font-size:0.86rem;color:var(--text-muted);">
                                {{ $exp->company }} @if($exp->location) · {{ $exp->location }} @endif
                            </div>
                        </div>
                        <div style="text-align:right;font-size:0.78rem;color:var(--text-muted);">
                            @if($exp->start_date)
                                {{ $exp->start_date->format('M Y') }} –
                            @endif
                            @if($exp->is_current)
                                Present
                            @elseif($exp->end_date)
                                {{ $exp->end_date->format('M Y') }}
                            @endif
                        </div>
                    </div>
                    @if($exp->description)
                        <p style="margin:0.55rem 0 0;font-size:0.86rem;color:var(--text-muted);white-space:pre-line;">
                            {{ $exp->description }}
                        </p>
                    @endif
                </article>
            @empty
                <p class="muted" style="font-size:0.86rem;">Add your experience from the admin panel to showcase your work history.</p>
            @endforelse
        </section>

        <section class="card glass" id="education">
            <div class="section-title">Education</div>
            <h2 style="margin:0 0 0.9rem;font-size:1.1rem;">Academics</h2>

            @forelse($educations as $edu)
                <article style="padding:0.8rem 0;border-top:1px solid rgba(31,41,55,0.8);">
                    <div style="display:flex;justify-content:space-between;gap:0.75rem;flex-wrap:wrap;align-items:flex-start;">
                        <div>
                            <div style="font-weight:540;font-size:0.9rem;">{{ $edu->degree }}</div>
                            <div style="font-size:0.84rem;color:var(--text-muted);">
                                {{ $edu->institution }} @if($edu->location) · {{ $edu->location }} @endif
                            </div>
                        </div>
                        <div style="text-align:right;font-size:0.78rem;color:var(--text-muted);">
                            @if($edu->start_date)
                                {{ $edu->start_date->format('Y') }}
                            @endif
                            @if($edu->end_date)
                                – {{ $edu->end_date->format('Y') }}
                            @endif
                        </div>
                    </div>
                    @if($edu->score_label && $edu->score_value)
                        <div class="chip" style="margin-top:0.45rem;font-size:0.78rem;">
                            <span>{{ $edu->score_label }}:</span>
                            <strong>{{ $edu->score_value }}</strong>
                        </div>
                    @endif
                </article>
            @empty
                <p class="muted" style="font-size:0.86rem;">Add your B.Tech and other academic details in the admin dashboard.</p>
            @endforelse
        </section>
    </div>

    <div class="grid" id="skills" style="margin-bottom:2rem;">
        <section class="card glass">
            <div class="section-title">Skills</div>
            <h2 style="margin:0 0 0.9rem;font-size:1.1rem;">Tech toolkit</h2>
            <div style="display:flex;flex-wrap:wrap;gap:0.55rem;">
                @forelse($skills as $skill)
                    <span class="chip">
                        @if($skill->category)
                            <span style="width:6px;height:6px;border-radius:999px;background:#f97316;"></span>
                        @endif
                        <span>{{ $skill->name }}</span>
                    </span>
                @empty
                    @foreach(['PHP','Laravel','CakePHP','MySQL','JavaScript','jQuery','AJAX','Bootstrap','HTML','CSS'] as $name)
                        <span class="chip">
                            <span>{{ $name }}</span>
                        </span>
                    @endforeach
                @endforelse
            </div>
        </section>

        <section class="card glass">
            <div class="section-title">Certifications</div>
            <h2 style="margin:0 0 0.9rem;font-size:1.1rem;">Continuous learning</h2>
            <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.7rem;font-size:0.84rem;">
                @forelse($certifications as $cert)
                    <li>
                        <strong>{{ $cert->title }}</strong>
                        @if($cert->provider)
                            <span class="muted"> · {{ $cert->provider }}</span>
                        @endif
                        @if($cert->link)
                            <a href="{{ $cert->link }}" target="_blank" style="font-size:0.78rem;color:#a5b4fc;margin-left:0.25rem;">
                                View
                            </a>
                        @endif
                    </li>
                @empty
                    <li class="muted">
                        Examples: Full Stack Web Development (Internshala), Master Laravel 2025 (Udemy), SQL Essentials, DSA (C++) and AI/prompting courses.
                    </li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="card glass" id="contact">
        <div class="section-title">Contact</div>
        <div style="display:flex;flex-wrap:wrap;gap:1.75rem;align-items:flex-start;">
            <div style="flex:1 1 260px;min-width:0;">
                <h2 style="margin:0 0 0.7rem;font-size:1.1rem;">Let’s build something together</h2>
                <p class="muted" style="font-size:0.9rem;margin:0 0 1rem;">
                    Have a project, role, or collaboration in mind? Share a few details and I’ll get back to you.
                </p>
                <ul style="list-style:none;padding:0;margin:0;font-size:0.86rem;color:var(--text-muted);display:flex;flex-direction:column;gap:0.4rem;">
                    <li>
                        <strong>Email:</strong>
                        <a href="mailto:{{ $profile->email ?? 'vikashkumarbth381@gmail.com' }}" style="color:#a5b4fc;margin-left:0.3rem;">
                            {{ $profile->email ?? 'vikashkumarbth381@gmail.com' }}
                        </a>
                    </li>
                    <li>
                        <strong>Phone:</strong>
                        <span style="margin-left:0.3rem;">{{ $profile->phone ?? '+91 95239 19654' }}</span>
                    </li>
                    <li>
                        <strong>Location:</strong>
                        <span style="margin-left:0.3rem;">{{ $profile->location ?? 'New Delhi, India' }}</span>
                    </li>
                </ul>
            </div>
            <div style="flex:1 1 260px;min-width:0;">
                <form method="POST" action="#">
                    @csrf
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.7rem;">
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Your name">
                        </div>
                        <div>
                            <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com">
                        </div>
                    </div>
                    <div style="margin-top:0.7rem;">
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="Hiring for a Laravel role">
                    </div>
                    <div style="margin-top:0.7rem;">
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Message</label>
                        <textarea name="body" rows="4" class="form-control" placeholder="Share a bit about the opportunity or idea"></textarea>
                    </div>
                    <div style="margin-top:0.9rem;display:flex;justify-content:flex-end;">
                        <button type="submit" class="btn-primary">
                            <span>Send message</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

