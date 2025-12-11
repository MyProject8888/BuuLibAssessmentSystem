@extends('Layouts.HeadLayout')

@section('title', 'แบบประเมิน')

@push('css')
    <style>
        .required-asterisk {
            color: #ef4444;
            margin-left: 4px;
        }
        
        /* Custom styles for form elements */
        .form-control {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.875rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .radio-option, .checkbox-option {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            cursor: pointer;
            border-radius: 0.5rem;
            transition: background-color 0.2s;
        }
        
        .radio-option:hover, .checkbox-option:hover {
            background-color: #f9fafb;
        }
        
        .radio-circle {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            border: 2px solid #d1d5db;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .radio-circle.checked {
            border-color: #3b82f6;
        }
        
        .radio-circle.checked::after {
            content: '';
            width: 0.625rem;
            height: 0.625rem;
            border-radius: 50%;
            background-color: #3b82f6;
        }
        
        .checkbox-square {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 0.25rem;
            border: 2px solid #d1d5db;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .checkbox-square.checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }
        
        .checkbox-square.checked::after {
            content: '✓';
            color: white;
            font-size: 0.75rem;
            font-weight: bold;
        }
        
        .rating-button {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            border: 2px solid #d1d5db;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .rating-button:hover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        
        .rating-button.selected {
            background-color: #3b82f6;
            border-color: #3b82f6;
            color: white;
        }
        
        .slider-container {
            width: 100%;
            padding: 1rem 0;
        }
        
        .slider-input {
            width: 100%;
            height: 0.5rem;
            background: #e5e7eb;
            border-radius: 9999px;
            outline: none;
            -webkit-appearance: none;
        }
        
        .slider-input::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background: #3b82f6;
            cursor: pointer;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        
        .slider-input::-moz-range-thumb {
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background: #3b82f6;
            cursor: pointer;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        
        .file-upload-area {
            border: 2px dashed #d1d5db;
            border-radius: 0.5rem;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .file-upload-area:hover {
            border-color: #3b82f6;
            background-color: #f9fafb;
        }
        
        .image-picker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .image-option {
            position: relative;
            aspect-ratio: 16/9;
            border: 3px solid transparent;
            border-radius: 0.5rem;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .image-option:hover {
            border-color: #93c5fd;
        }
        
        .image-option.selected {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        
        .image-option img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .ranking-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            cursor: move;
            transition: all 0.2s;
        }
        
        .ranking-item:hover {
            background-color: #f3f4f6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .ranking-item.dragging {
            opacity: 0.5;
        }
    </style>
@endpush

<script src="https://unpkg.com/lucide@latest"></script>

@section('content')
@include('Form._preview')
@endsection
