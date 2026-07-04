@extends('layouts.admin')

@section('content')

<div class="container-fluid mt-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Exam Timetables</h2>

        <a href="{{ route('teacher.marks.entry', $examTimetables->first()->id ?? 0) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Enter Marks
        </a>
    </div>

    <div class="card">

        <div class="card-body">

            @if($examTimetables->count())

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>#</th>
                            <th>Exam Type</th>
                            <th>Academic Year</th>
                            <th>Class</th>
                            <th>Section</th>
                            <th>Subject</th>
                            <th>Exam Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th width="280">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($examTimetables as $examTimetable)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $examTimetable->examType->name ?? 'N/A' }}</td>

                            <td>{{ $examTimetable->academicYear->name ?? 'N/A' }}</td>

                            <td>{{ $examTimetable->schoolClass->class_name ?? 'N/A' }}</td>

                            <td>{{ $examTimetable->section->section_name ?? 'N/A' }}</td>

                            <td>{{ $examTimetable->subject->name ?? 'N/A' }}</td>

                            <td>{{ \Carbon\Carbon::parse($examTimetable->exam_date)->format('d-m-Y') }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($examTimetable->start_time)->format('h:i A') }} - 
                                {{ \Carbon\Carbon::parse($examTimetable->end_time)->format('h:i A') }}
                            </td>

                            <td>
                                @php
                                    $hasMarks = $examTimetable->marks->count() > 0;
                                @endphp
                                @if($hasMarks)
                                    <span class="badge bg-success">Marks Entered</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>

                            <td>
                                <!-- View Marks -->
                                <a href="{{ route('teacher.marks.show', $examTimetable->id) }}"
                                   class="btn btn-info btn-sm"
                                   title="View Marks">

                                    <i class="fas fa-eye"></i> View

                                </a>

                                <!-- Enter/Edit Marks -->
                                <a href="{{ route('teacher.marks.entry', $examTimetable->id) }}"
                                   class="btn btn-primary btn-sm"
                                   title="Enter/Edit Marks">

                                    <i class="fas fa-edit"></i> 
                                    @if($hasMarks)
                                        Edit
                                    @else
                                        Enter
                                    @endif
                                </a>

                                <!-- Download Report -->
                                <a href="{{ route('teacher.marks.download', $examTimetable->id) }}"
                                   class="btn btn-success btn-sm"
                                   title="Download Report">

                                    <i class="fas fa-download"></i> Report

                                </a>

                                <!-- Delete All Marks -->
                                @if($hasMarks)
                                    <form action="{{ route('teacher.marks.destroyAll', $examTimetable->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete all marks for this exam?')"
                                            title="Delete All Marks">

                                            <i class="fas fa-trash"></i> 

                                        </button>

                                    </form>
                                @endif

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- Pagination if needed -->
            @if(method_exists($examTimetables, 'links'))
                {{ $examTimetables->links() }}
            @endif

            @else

                <div class="alert alert-info">

                    <i class="fas fa-info-circle"></i> No exam timetables found.

                </div>

            @endif

        </div>

    </div>

</div>

@endsection