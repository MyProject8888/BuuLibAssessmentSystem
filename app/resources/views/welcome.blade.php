@extends('Layouts.MainLayout')
@section('title', 'testform')

@section('content')
<form action="#" method="POST">
    @csrf

    <input type="text" name="ref_enrollment_token" value="{{ $refId }}">
    @foreach($form as $item)
    <h1>{{ $item->Form_name }}</h1>
    <h1></h1>
    @endforeach


    <label>คำถาม 1...</label>
    <input type="text" name="answer1">

    <button type="submit">ส่งแบบประเมิน</button>
</form>
@endsection
