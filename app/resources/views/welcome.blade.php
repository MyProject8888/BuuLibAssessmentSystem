@extends('Layouts.MainLayout')
@section('title', 'testform')

@section('content')
<form action="#" method="POST">
    @csrf

    <label for="ref_enrollment_token">การลงทะเบียนอบรบ id :</label>
    <input type="text" name="ref_enrollment_token" value="{{ $refId }}">
    <br>
    <div>
        <label for="test">หัวข้อแบบประเมิน : </label>
        <h1 style="display: inline">{{ $form->Form_name }}</h1>
    </div>
    <div>
        @php
        dd($form);
        @endphp
    </div>



    <label>คำถาม 1...</label>
    <input type="text" name="answer1">

    <button type="submit">ส่งแบบประเมิน</button>
</form>
@endsection
