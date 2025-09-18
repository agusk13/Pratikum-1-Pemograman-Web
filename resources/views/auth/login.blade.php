@extends('layouts.app')

@section('title','Login Admin')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Login Admin</h3>
    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
      @endif
      <button class="btn btn-primary">Login</button>
    </form>
  </div>
</div>
@endsection
