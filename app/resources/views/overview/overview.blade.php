@extends('Layouts.MainLayout')
@section('title', 'ภาพรวม')

@section('content')
    <style>
        .bg-button {
            background-color: var(--color-primary);
        }

        .bg-search {
            background-color: var(--color-third);
        }

        .bg-gray-light {
            background-color: var(--color-gray-light);
        }

        .bg-button:hover {
            background-color: var(--color-soft-yellow);
        }

        .bg-danger {
            background-color: var(--color-danger);
        }
    </style>
    <div class="mb-4 mt-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-search p-2 rounded-lg">

            {{-- 1. Search Box --}}
            <div class="search-container w-full sm:w-auto sm:flex-1 sm:max-w-md">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    {{-- Hidden Input สำหรับเก็บค่า Status --}}
                    <input type="hidden" id="statusFilter" value="{{ request('status') }}">

                    <input id="searchInput" type="text" value="{{ request('search') }}"
                        class="block w-full p-2 pl-10 text-xs sm:text-sm text-gray-900 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 h-10"
                        placeholder="ค้นหาชื่อแบบประเมิน...">
                </div>
            </div>

            <div class="flex flex-wrap gap-2 w-full sm:w-auto items-center justify-end">

                {{-- 2. Date Picker (Flowbite) --}}
                <div class="relative flex-1 sm:flex-none min-w-32.5">
                    <div class="relative w-full sm:w-auto">
                        <input id="dateFilter" datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" type="text"
                            class="bg-button hover:bg-yellow-500 text-gray-900 text-sm rounded-lg block w-full pe-10 p-2.5 placeholder-gray-700 h-10"
                            placeholder="เลือกวันที่" value="{{ request('date') }}" autocomplete="off">

                        <div class="absolute inset-y-0 end-0 flex items-center pe-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- 3. Status Dropdown --}}
                <div class="relative flex-1 sm:flex-none">
                    <button id="dropdownBtn" data-dropdown-toggle="Dropdown"
                        class="bg-button hover:bg-yellow-500 text-black font-medium rounded-lg text-xs sm:text-sm px-3 text-center flex items-center justify-between w-full cursor-pointer min-w-27.5 h-10"
                        type="button">
                        <span id="dropdownLabel" class="truncate mr-2">ทั้งหมด</span>
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 4 4 4-4" />
                        </svg>
                    </button>

                    <div id="Dropdown"
                        class="z-50 hidden bg-white rounded-lg shadow-lg w-44 absolute right-0 mt-2 border border-gray-100">
                        <ul class="py-2 text-sm text-gray-700">
                            <li><button type="button" data-status="all"
                                    class="js-status-opt w-full text-left px-4 py-2 hover:bg-yellow-100">ทั้งหมด</button>
                            </li>
                            <li><button type="button" data-status="pending"
                                    class="js-status-opt w-full text-left px-4 py-2 hover:bg-yellow-100">ที่ต้องทำ</button>
                            </li>
                            <li><button type="button" data-status="completed"
                                    class="js-status-opt w-full text-left px-4 py-2 hover:bg-yellow-100">ทำแล้ว</button>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- 4. Reset Button --}}
                <button id="resetBtn" type="button"
                    class="hidden h-10 px-3 items-center justify-center bg-danger hover:bg-red-600 text-white rounded-lg text-xs sm:text-sm transition shadow-sm whitespace-nowrap">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                    ล้างค่า
                </button>
            </div>
        </div>
    </div>

    <div id="tableContainer" class="relative transition-opacity duration-200">
        @include('overview.table')
    </div>

    <script>
        $(document).ready(function() {

            // ฟังก์ชันเช็คว่าควรโชว์ปุ่ม Reset ไหม
            function toggleResetBtn() {
                let search = $('#searchInput').val();
                let date = $('#dateFilter').val();
                let status = $('#statusFilter').val();

                if (search || date || status) {
                    $('#resetBtn').removeClass('hidden'); // โชว์
                } else {
                    $('#resetBtn').addClass('hidden'); // ซ่อน
                }
            }

            // เรียกใช้ครั้งแรกตอนโหลดหน้า (เผื่อมีค่าค้างจาก PHP)
            toggleResetBtn();

            function fetchAssessments(page = 1) {
                let search = $('#searchInput').val();
                let date = $('#dateFilter').val();
                let status = $('#statusFilter').val();

                // อัปเดตปุ่ม Reset ทุกครั้งที่จะยิง Ajax
                toggleResetBtn();

                $.ajax({
                    url: "{{ route('overview') }}" + "?page=" + page,
                    method: 'GET',
                    data: {
                        search: search,
                        date: date,
                        status: status
                    },
                    success: function(response) {
                        $('#tableContainer').html(response);
                    }
                });
            }

            let timer;
            // 1. Search
            $('#searchInput').on('keyup', function() {
                clearTimeout(timer);
                timer = setTimeout(function() {
                    fetchAssessments();
                }, 300);
            });

            // 2. Date (Flowbite uses changeDate)
            $('#dateFilter').on('changeDate change', function(e) {
                fetchAssessments();
            });

            // 3. Status Dropdown (แก้ Selector ให้ตรงกับ HTML)
            $('.js-status-opt').on('click', function(e) {
                e.preventDefault();
                let selectedStatus = $(this).data('status');
                let selectedText = $(this).text();
                // อัปเดตค่า
                $('#statusFilter').val(selectedStatus);
                // อัปเดตป้ายชื่อ Dropdown (แก้ ID ให้ตรงกับ HTML)
                $('#dropdownLabel').text(selectedText);

                // ซ่อน Dropdown (Optional: Flowbite อาจจะจัดการให้อยู่แล้ว แต่ใส่ไว้กันพลาด)
                $('#Dropdown').addClass('hidden');

                fetchAssessments();
            });

            // 4. Pagination
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                console.log('Navigating to page:', page);
                fetchAssessments(page);
            });

            // 5. Reset Button
            $('#resetBtn').on('click', function() {
                // ล้างค่าใน Input ทุกตัว
                $('#searchInput').val('');
                $('#dateFilter').val('');
                $('#statusFilter').val('');

                // รีเซ็ตป้ายชื่อ Dropdown กลับเป็น "ทั้งหมด"
                $('#dropdownLabel').text('ทั้งหมด');

                fetchAssessments();
            });
        });
    </script>
@endsection
