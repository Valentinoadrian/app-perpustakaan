@extends('layouts.app')

@section('content')
<h1>Profil Petugas</h1>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<table>
    <tr><th>Nama</th><td>{{ $user->name }}</td></tr>
    <tr><th>Email</th><td>{{ $user->email }}</td></tr>
    <tr><th>Role</th><td>{{ ucfirst($user->role) }}</td></tr>
</table>

<h2>Ganti Password</h2>
<form action="{{ route('profil.password') }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="password_lama">Password Lama</label>
        <input type="password" id="password_lama" name="password_lama" required>
        @error('password_lama') <small style="color:red">{{ $message }}</small> @enderror
    </div>

    <div>
        <label for="password">Password Baru</label>
        <input type="password" id="password" name="password" required>
        @error('password') <small style="color:red">{{ $message }}</small> @enderror
    </div>

    <div>
        <label for="password_confirmation">Konfirmasi Password Baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
    </div>

    <button type="submit">Simpan Password</button>
</form>
@endsection