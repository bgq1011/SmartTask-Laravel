@extends('layouts.app')

@php
$team = $team ?? [];
$myRole = $myRole ?? 'member';
$members = $members ?? [];
$tasks = $tasks ?? [];
$teamId = $team['id'] ?? 0;
$isOwner = $myRole === 'owner';
$isAdmin = $myRole === 'admin';
$canManage = $isOwner || $isAdmin;
@endphp

@section('content')

<div class="container-fluid py-4 px-4">
    <!-- Header trang nhóm -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="/teams" class="btn btn-secondary btn-sm mb-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Quay lại danh sách
            </a>
            <div class="form-card" style="position: relative;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h1 style="margin: 0 0 6px 0; font-size: 1.5rem;">
                            <i class="fa-solid fa-users me-2 text-primary"></i>{{ $team->name ?? '' }}
                        </h1>
                        <p style="color: var(--text-muted); margin: 0;">{{ $team->description ?? 'Chưa có mô tả cho nhóm này.' }}</p>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        @if ($canManage)
                            <a href="/teams/edit?id={{ $teamId }}" class="btn btn-secondary btn-sm">
                                <i class="fa-solid fa-pen me-1"></i> Sửa nhóm
                            </a>
                        @endif
                        @if (!$isOwner)
                            <form action="/teams/leave" method="POST" onsubmit="return confirm('Bạn có chắc muốn rời khỏi nhóm này?');">
                                @csrf
                                <input type="hidden" name="team_id" value="{{ $teamId }}">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-right-from-bracket me-1"></i> Rời nhóm
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                <div style="margin-top: 10px; display: flex; gap: 15px; color: var(--text-muted); font-size: 0.85rem;">
                    <span><i class="fa-solid fa-user-shield me-1"></i> Vai trò: <strong style="color: var(--text-color);">{{ $myRole === 'owner' ? 'Chủ nhóm' : ($myRole === 'admin' ? 'Quản trị' : 'Thành viên') }}</strong></span>
                    <span><i class="fa-solid fa-user-group me-1"></i> {{ count($members) }} thành viên</span>
                    <span><i class="fa-solid fa-list-check me-1"></i> {{ count($tasks) }} công việc</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Cột trái: Danh sách công việc -->
        <div class="col-lg-8">
            <div class="form-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h2 class="section-title" style="margin: 0;">
                        <i class="fa-solid fa-list-check me-2"></i>Công việc của nhóm
                    </h2>
                    <span class="priority-badge priority-normal">{{ count($tasks) }} việc</span>
                </div>

                @if (count($tasks) > 0)
                    @foreach ($tasks as $task)
                        <div class="task-item" style="margin-bottom: 8px;">
                            <a href="/tasks/edit?id={{ (int)$task->id }}" class="task-content-link">
                                <div class="task-content">
                                    <span class="task-title">{{ $task->title }}</span>
                                    <div class="task-meta">
                                        <span class="meta-note"><i class="fa-regular fa-user"></i> {{ $task->author_name }}</span>
                                        @if ($task->priority !== 'normal')
                                            <span class="priority-badge priority-{{ $task->priority }}">
                                                {{ $task->priority === 'high' ? 'Ưu tiên cao' : 'Ưu tiên thấp' }}
                                            </span>
                                        @endif
                                        <span class="meta-progress">
                                            <i class="fa-solid fa-chart-line"></i> {{ (int)$task->progress }}%
                                        </span>
                                        @if ($task->completed)
                                            <span class="priority-badge" style="background: var(--success-color); color: #fff;">Hoàn thành</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state-vertical">
                        <div class="empty-icon"><i class="fa-solid fa-folder-open"></i></div>
                        <p class="empty-title">Chưa có công việc nào trong nhóm này.</p>
                        <p class="empty-hint">Gán công việc vào nhóm qua trang "Sửa công việc".</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Cột phải: Mời thành viên & Danh sách thành viên -->
        <div class="col-lg-4 d-flex flex-column gap-4">

            <!-- Khối Mời thành viên -->
            @if ($canManage)
                <div class="form-card">
                    <h2 class="section-title">
                        <i class="fa-solid fa-user-plus me-2 text-success"></i>Mời thành viên
                    </h2>
                    <form action="/teams/add-member" method="POST">
                        @csrf
                        <input type="hidden" name="team_id" value="{{ $teamId }}">

                        <div class="form-group">
                            <label for="email">Email người dùng</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="nhap@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="role">Vai trò</label>
                            <select name="role" id="role" class="form-control">
                                <option value="member">Member</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fa-solid fa-paper-plane me-1"></i> Thêm vào nhóm
                        </button>
                    </form>
                </div>
            @endif

            <!-- Khối Danh sách thành viên -->
            <div class="form-card">
                <h2 class="section-title">
                    <i class="fa-solid fa-users me-2"></i>Thành viên ({{ count($members) }})
                </h2>

                @foreach ($members as $member)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-color);">
                        <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                            <span class="avatar" style="width: 36px; height: 36px; font-size: 0.85rem;">{{ mb_strtoupper(mb_substr($member->name ?? 'U', 0, 1)) }}</span>
                            <div style="min-width: 0;">
                                <div style="font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $member->name ?? '' }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $member->email ?? '' }}</div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                            <!-- Badge vai trò -->
                            @php
                                $roleBg = $member->role === 'owner' ? 'var(--danger-color)' : ($member->role === 'admin' ? '#e6a700' : 'var(--text-muted)');
                                $roleLabel = $member->role === 'owner' ? 'OWNER' : ($member->role === 'admin' ? 'ADMIN' : 'MEMBER');
                            @endphp
                            <span class="priority-badge" style="background: {{ $roleBg }}; color: #fff; font-size: 0.65rem;">{{ $roleLabel }}</span>

                            <!-- Nút hành động -->
                            @if ($member->role !== 'owner' && $member->user_id != auth()->id())
                                {{-- Đổi vai trò (chỉ owner) --}}
                                @if ($isOwner)
                                    <form action="/teams/change-role" method="POST" style="margin: 0;">
                                        @csrf
                                        <input type="hidden" name="team_id" value="{{ $teamId }}">
                                        <input type="hidden" name="user_id" value="{{ $member->user_id }}">
                                        <input type="hidden" name="role" value="{{ $member->role === 'admin' ? 'member' : 'admin' }}">
                                        <button type="submit" class="btn btn-secondary btn-sm" title="{{ $member->role === 'admin' ? 'Hạ xuống Member' : 'Nâng lên Admin' }}" style="padding: 2px 8px; font-size: 0.7rem;">
                                            <i class="fa-solid fa-{{ $member->role === 'admin' ? 'arrow-down' : 'arrow-up' }}"></i>
                                        </button>
                                    </form>

                                    {{-- Chuyển quyền chủ nhóm --}}
                                    <form action="/teams/transfer" method="POST" style="margin: 0;" onsubmit="return confirm('Chuyển quyền chủ nhóm cho {{ $member->name }}? Bạn sẽ trở thành Admin.');">
                                        @csrf
                                        <input type="hidden" name="team_id" value="{{ $teamId }}">
                                        <input type="hidden" name="user_id" value="{{ $member->user_id }}">
                                        <button type="submit" class="btn btn-secondary btn-sm" title="Chuyển quyền chủ nhóm" style="padding: 2px 8px; font-size: 0.7rem;">
                                            <i class="fa-solid fa-crown"></i>
                                        </button>
                                    </form>
                                @endif

                                {{-- Xóa thành viên (owner hoặc admin kick member) --}}
                                @if ($canManage && !($isAdmin && $member->role === 'admin'))
                                    <form action="/teams/remove-member" method="POST" style="margin: 0;" onsubmit="return confirm('Xóa {{ $member->name }} khỏi nhóm?');">
                                        @csrf
                                        <input type="hidden" name="team_id" value="{{ $teamId }}">
                                        <input type="hidden" name="user_id" value="{{ $member->user_id }}">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Xóa khỏi nhóm" style="padding: 2px 8px; font-size: 0.7rem;">
                                            <i class="fa-solid fa-user-xmark"></i>
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Khối Xóa nhóm (chỉ Owner) -->
            @if ($isOwner)
                <div class="form-card" style="border-color: var(--danger-color);">
                    <h2 class="section-title" style="color: var(--danger-color);">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>Lưu ý
                    </h2>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 12px;">
                        Xóa nhóm sẽ xóa vĩnh viễn tất cả dữ liệu liên quan. Không thể hoàn tác.
                    </p>
                    <form action="/teams/delete" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa nhóm này? Tất cả công việc và thành viên sẽ bị xóa vĩnh viễn.');">
                        @csrf
                        <input type="hidden" name="id" value="{{ $teamId }}">
                        <button type="submit" class="btn btn-danger" style="width: 100%;">
                            <i class="fa-solid fa-trash me-1"></i> Xóa nhóm vĩnh viễn
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
