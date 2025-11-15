@extends('layouts.app')
@section('content')
    <div class="card-body">
        <div class="card-body">
            <div class="text-center">
                <h1>Ini Profil</h1>
                <p>Selamat datang, {{ Auth::user()->nama }}</p>
                <p class='m-0'>Email: {{ Auth::user()->email }}</p>
                <p class="m-0">Username: {{ Auth::user()->username }}</p>
            </div>
        </div>
        <div class="cards-tools mt-3">
            <a href="{{route('posts.create')}}" class="btn btn-success">Buat Postingan</a>
        </div>
        <div class="mt-4 mb-4">
            <h3>Daftar Postingan Anda</h3>
        @foreach($posts as $post)
        <div class="card mt-3">
            <div class="card-header">
                <div class="card-title">
                    {{ $post->title }}
                    <small>{{$post->user->email}}</small>
                </div>                
            </div>
            <div class="card-body">
                <h4>{{ $post->title }}</h4>
                <p>{{ $post->body }}</p>
            </div>
            <div class="card-footer pull-end">
                <form action="{{route('posts.delete',$post->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Postingan</button>
                </form>
            </div>
        </div>
        @endforeach
        </div>
    </div>
    <br>
    </br>
@endsection