@extends('Layouts.HeadLayout')

@section('content')
    <div class="fixed inset-0 flex items-center justify-center px-6">
        <div class="w-full max-w-xl">
            <x-flowbitealert :type="$type ?? 'danger'" :title="$title ?? null" :message="$message ?? null" :action="$action ?? null" />
        </div>
    </div>
@endsection
