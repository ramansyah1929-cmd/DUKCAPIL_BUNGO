@extends('layouts.Admin.master')

@section('content')


    @csrf
    @method('PUT')

    <input type="text"
           name="judul"
           value="{{ $video->judul }}">

    <br><br>

    <input type="text"
           name="link_video"
           value="{{ $video->link_video }}">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>
@endsection