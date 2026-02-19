@extends('layouts.app')

@section('title', 'Edit Nilai Siswa')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Edit Nilai Siswa
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('grades.update', $grade) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Lembaga <span class="text-danger">*</span></label>
                        <select name="institution_id" class="form-select @error('institution_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Lembaga --</option>
                            @foreach($institutions as $inst)
                                <option value="{{ $inst->id }}" {{ old('institution_id', $grade->institution_id) == $inst->id ? 'selected' : '' }}>
                                    {{ $inst->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('institution_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Siswa <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id', $grade->student_id) == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->nisn ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pelajaran <span class="text-danger">*</span></label>
                        <select name="lesson_id" class="form-select @error('lesson_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Pelajaran --</option>
                            @foreach($lessons as $lesson)
                                <option value="{{ $lesson->id }}" {{ old('lesson_id', $grade->lesson_id) == $lesson->id ? 'selected' : '' }}>
                                    {{ $lesson->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('lesson_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai Harian (0-100)</label>
                            <input type="number" name="daily_grade" class="form-control @error('daily_grade') is-invalid @enderror" 
                                   min="0" max="100" step="0.5" value="{{ old('daily_grade', $grade->daily_grade) }}">
                            @error('daily_grade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai UTS (0-100)</label>
                            <input type="number" name="midterm_grade" class="form-control @error('midterm_grade') is-invalid @enderror" 
                                   min="0" max="100" step="0.5" value="{{ old('midterm_grade', $grade->midterm_grade) }}">
                            @error('midterm_grade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai UAS (0-100)</label>
                            <input type="number" name="final_grade" class="form-control @error('final_grade') is-invalid @enderror" 
                                   min="0" max="100" step="0.5" value="{{ old('final_grade', $grade->final_grade) }}">
                            @error('final_grade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai Akhir</label>
                            <input type="text" class="form-control" value="{{ number_format($grade->final_score ?? 0, 2) }}" disabled>
                            <small class="text-muted">Dihitung otomatis</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Semester <span class="text-danger">*</span></label>
                            <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                                <option value="1" {{ old('semester', $grade->semester) == 1 ? 'selected' : '' }}>Semester 1</option>
                                <option value="2" {{ old('semester', $grade->semester) == 2 ? 'selected' : '' }}>Semester 2</option>
                            </select>
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control @error('year') is-invalid @enderror" 
                                   min="2000" max="2099" value="{{ old('year', $grade->year) }}" required>
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Perbarui
                        </button>
                        <a href="{{ route('grades.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
