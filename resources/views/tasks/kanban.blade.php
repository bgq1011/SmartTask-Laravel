@extends('layouts.app')

@php
$title = $title ?? 'Kanban';
$labels = ['todo' => ['Chưa làm', 0, 'fa-list'], 'doing' => ['Đang làm', 50, 'fa-spinner'], 'done' => ['Hoàn thành', 100, 'fa-circle-check']];
@endphp

@section('content')
<header class="content-header">
    <div class="header-left"><h1><i class="fa-solid fa-table-columns"></i> Bảng Kanban</h1><p class="current-date">Theo dõi trạng thái và tiến độ công việc</p></div>
    <a href="/tasks/create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm việc</a>
</header>
<div class="kanban-board">
    @foreach ($labels as $key => [$label, $targetProgress, $icon])
        <section class="kanban-column kanban-{{ $key }}">
            <header><h2><i class="fa-solid {{ $icon }}"></i> {{ $label }}</h2><span>{{ count($columns[$key]) }}</span></header>
            <div class="kanban-list">
                @if (empty($columns[$key]))<p class="kanban-empty">Chưa có công việc.</p>@endif
                @foreach ($columns[$key] as $task)
                    <article class="kanban-card">
                        <a href="/tasks/edit?id={{ (int)$task->id }}" class="kanban-title">{{ $task->title }}</a>
                        <div class="kanban-meta"><span class="priority-badge priority-{{ $task->priority ?? 'normal' }}">{{ ($task->priority ?? 'normal') === 'high' ? 'Cao' : (($task->priority ?? 'normal') === 'low' ? "Th\u{1EA5}p" : "B\u{00EC}nh th\u{01B0}\u{1EDD}ng") }}</span>@if (!empty($task->due_date))<span><i class="fa-regular fa-calendar"></i> {{ $task->due_date->format('d/m/Y') }}</span>@endif</div>
                        <div class="task-progress"><span style="width: {{ (int)($task->progress ?? 0) }}%"></span></div>
                        <div class="kanban-actions">
                            @foreach ($labels as $moveKey => [$moveLabel, $moveProgress])
                                @if ($moveKey === $key) @continue @endif
                                <form method="POST" action="/tasks/progress">@csrf<input type="hidden" name="id" value="{{ (int)$task->id }}"><input type="hidden" name="progress" value="{{ $moveProgress }}"><input type="hidden" name="redirect" value="/kanban"><button type="submit" class="btn-icon" title="Chuyển sang {{ $moveLabel }}"><i class="fa-solid {{ $moveProgress < $targetProgress ? 'fa-arrow-left' : 'fa-arrow-right' }}"></i></button></form>
                            @endforeach
                            <span>{{ (int)($task->progress ?? 0) }}%</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection
