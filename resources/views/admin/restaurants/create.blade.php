@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>إضافة مطعم جديد</h2>

    {{-- يجب أن يحتوي النموذج على enctype="multipart/form-data" لرفع الملفات --}}
    <form action="{{ route('admin.restaurants.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">اسم المطعم</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">الوصف</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">صورة المطعم</label>
            <input type="file" class="form-control" id="image" name="image">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="is_open" name="is_open" value="1" checked>
            <label class="form-check-label" for="is_open">المطعم مفتوح حالياً</label>
        </div>

        <button type="submit" class="btn btn-success">حفظ المطعم</button>
    </form>
</div>
@endsection
