<!--memanggil file app.blade.php sebagai layout-->
@extends('layouts.app')

<!-- mengirimkan nilai ke title untuk ditampilkan-->
@section('title','inilah halaman ujicoba')

<!--batas awal isi konten-->
@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="card text-center" style="width: 18rem;">
  <div class="card-header">login POS</h5>
  </div>
  <div class="card-body"> 
    <form action="{{ route('auth') }}" method="POST">
    @csrf
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" name="email" class="form-control" 
    id="exampleInputEmail1" aria-describedby="emailHelp">
    @error ('email')
        <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">password</label>
    <input type="password" name="password" class="form-control" 
    id="exampleInputPassword1">
    @error ('password')
        <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
</div>

<!-- batas Akhir isi konten -->
@endsection