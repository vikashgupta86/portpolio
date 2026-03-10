@extends('layouts.app')

@section('title', 'Admin Login | Portfolio')

@section('content')
    <div style="max-width:420px;margin:3.2rem auto 0;">
        <div class="card glass" style="position:relative;overflow:hidden;">
            <div style="position:absolute;inset:auto -40%;top:-35%;height:200px;background:radial-gradient(circle at 10% 0%, rgba(59,130,246,0.5), transparent 55%);opacity:0.32;pointer-events:none;"></div>
            <div style="position:relative;z-index:1;">
                <div class="section-title">Admin</div>
                <h1 style="margin:0 0 0.75rem;font-size:1.35rem;">Sign in to dashboard</h1>
                <p class="muted" style="font-size:0.86rem;margin:0 0 1.1rem;">
                    Securely manage your public portfolio content – profile details, experience, education, skills, and certifications.
                </p>

                @if($errors->any())
                    <div class="alert alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div style="margin-bottom:0.8rem;">
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div style="margin-bottom:0.8rem;">
                        <label style="display:block;font-size:0.78rem;margin-bottom:0.2rem;">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1rem;">
                        <a href="{{ route('portfolio.home') }}" class="btn-ghost">Back to portfolio</a>
                        <button type="submit" class="btn-primary">
                            <span>Login</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

