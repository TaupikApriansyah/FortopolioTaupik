@extends('layouts.app')

@section('title', 'Login Admin Portfolio')

@section('content')
    <section class="hero">
        <div class="container grid grid-2">
            <div>
                <span class="eyebrow">Admin Access</span>
                <h1 data-animate-words>Masuk Admin Portfolio</h1>
                <p class="lead">
                    Halaman ini khusus untuk mengelola file tugas. Akses publik tetap berada di halaman utama.
                </p>
            </div>

            <form class="card form-card reveal" method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="field">
                    <label for="password">Password Admin</label>
                    <input id="password" name="password" type="password" placeholder="Masukkan password" required autofocus>
                </div>
                <button class="btn" type="submit">Masuk</button>
                <p>Password default: <strong>admin123</strong>. Ubah melalui variabel <strong>ADMIN_PASSWORD</strong> di file <strong>.env</strong>.</p>
            </form>
        </div>
    </section>
@endsection
