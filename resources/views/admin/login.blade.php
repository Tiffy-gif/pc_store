@extends('layouts.app')
@section('title', 'Admin Login')

@section('content')
<div class="section" style="max-width: 400px; margin: 40px auto;">
    <h1 class="section-title" style="text-align: center; margin-bottom: 24px;">Admin Access</h1>
    
    <form action="{{ route('login') }}" method="POST" style="background: #fff; padding: 30px; border-radius: 16px; border: 1px solid var(--border);">
        @csrf
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px;">Email Address</label>
            <input type="email" name="email" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="admin@gmail.com">
        </div>
        
        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px;">Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="••••••••">
        </div>

        @if($errors->any())
            <div style="color: #ff4747; font-size: 13px; margin-bottom: 20px;">
                {{ $errors->first() }}
            </div>
        @endif

        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; height: 48px;">Login to Admin Mode</button>
    </form>
</div>
@endsection
