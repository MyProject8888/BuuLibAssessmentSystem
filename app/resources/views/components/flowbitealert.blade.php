
@php
    $type = $type ?? 'info';
    $title = $title ?? null;
    $message = $message ?? 'Change a few things up and try submitting again.';
    $action = $action ?? null;

    $classes = [
        'info' => ['bg' => 'bg-brand-softer', 'border' => 'border-brand-subtle', 'text' => 'text-fg-brand-strong'],
        'danger' => ['bg' => 'bg-danger-soft', 'border' => 'border-danger-subtle', 'text' => 'text-fg-danger-strong'],
        'success' => ['bg' => 'bg-success-soft', 'border' => 'border-success-subtle', 'text' => 'text-fg-success-strong'],
        'warning' => ['bg' => 'bg-warning-soft', 'border' => 'border-warning-subtle', 'text' => 'text-fg-warning'],
        'neutral' => ['bg' => 'bg-neutral-secondary-medium', 'border' => 'border-default-medium', 'text' => 'text-heading'],
    ];

    $cfg = $classes[$type] ?? $classes['info'];
@endphp

<div class="flex items-start sm:items-center p-4 mb-4 text-sm {{ $cfg['text'] }} rounded-base {{ $cfg['bg'] }} border {{ $cfg['border'] }}" role="alert">
  <svg class="w-4 h-4 me-2 shrink-0 mt-0.5 sm:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
  <p class="flex-1"><span class="font-medium me-1">{{ $title ?? ucfirst($type) . ' alert!' }}</span> {{ $message }}</p>
  @if($action)
    <div class="ms-4">
      <a href="{{ $action['url'] }}" @if(!empty($action['target'])) target="{{ $action['target'] }}" @endif class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded {{ $action['class'] ?? 'bg-white text-black border' }}">{{ $action['text'] ?? 'Open' }}</a>
    </div>
  @endif
</div>
