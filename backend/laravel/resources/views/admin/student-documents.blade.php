@if($student->exists && !$student->trashed())
    @if($student->resume)
        <a class="link" target="_blank" rel="noopener" href="{{ route('admin.student.resume', $student, false) }}">Открыть резюме</a>
    @endif
    @foreach($student->events ?? [] as $event)
        @if(!empty($event['diploma']))
            <div><a class="link" target="_blank" rel="noopener" href="{{ route('admin.student.diploma', [$student, $event['diploma']], false) }}">Диплом · {{ $event['title'] }}</a></div>
        @endif
    @endforeach
@endif
