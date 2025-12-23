@if(!isset($notifications))
	@php $notifications = []; @endphp
@endif

<div id="notificationsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
	<div class="bg-white rounded-lg shadow-lg w-11/12 max-w-2xl p-6">
		<div class="flex justify-between items-center mb-4">
			<h4 class="text-lg font-semibold">รายการการแจ้งเตือนทั้งหมด</h4>
			<button id="closeNotificationsModal" class="text-gray-500">ปิด</button>
		</div>
		<div class="space-y-3 max-h-96 overflow-auto">
			@if(!empty($notifications) && count($notifications) > 0)
				@foreach($notifications as $note)
					<div class="p-3 border rounded">
						<div class="flex justify-between items-start">
							<div>
								<div class="font-medium">{{ $note['form_name'] }}</div>
								<div class="text-sm text-gray-600">{{ $note['message'] }}</div>
							</div>
							<div class="text-xs text-gray-500">เหลืออีก {{ $note['remaining'] }}</div>
						</div>
					</div>
				@endforeach
			@else
				<p class="text-gray-600">ไม่มีการแจ้งเตือน</p>
			@endif
		</div>
	</div>
</div>
