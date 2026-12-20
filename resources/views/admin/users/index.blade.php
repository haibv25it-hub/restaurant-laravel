@extends('layouts.admin')
@section('title', 'Quản lý người dùng')
@section('page_title', 'Quản lý khách hàng & nhân viên')
@section('content')
<div class="card border-0 shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th class="text-end">Cập nhật</th></tr></thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td colspan="3">
                        <form method="POST" action="{{ route('admin.users.update', $u) }}" class="d-flex justify-content-end gap-2">
                            @csrf @method('PATCH')
                            <select name="role" class="form-select form-select-sm" style="width:140px;">
                                @foreach(\App\Enums\UserRole::cases() as $r)
                                    <option value="{{ $r->value }}" @selected($u->role === $r)>{{ $r->label() }}</option>
                                @endforeach
                            </select>
                            <select name="is_active" class="form-select form-select-sm" style="width:130px;">
                                <option value="1" @selected($u->is_active)>Hoạt động</option>
                                <option value="0" @selected(! $u->is_active)>Đã khóa</option>
                            </select>
                            <button class="btn btn-sm btn-danger">Lưu</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection