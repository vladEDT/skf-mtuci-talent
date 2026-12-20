<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><title>Резюме · {{ $student->name }}</title>
<style>
@page { margin: 36pt 40pt 62pt }
body { margin:0; font:10pt/1.53 "DejaVu Sans"; color:#292443; overflow-wrap:break-word }
header {background:#392574; color:white; padding:19pt 21pt; page-break-inside:avoid}
h1 {font-size:20pt; line-height:1.26; margin:4pt 0 6pt}
small {font-size:8pt;letter-spacing:1.2pt;color:#ddd5ff}
h2 {font-size:13pt;color:#432a89; margin:15pt 0 6pt;border-bottom:1pt solid #ddd7f3;padding-bottom:3pt;page-break-after:avoid}
h3 {font-size:10.5pt;margin:7pt 0 1pt;page-break-after:avoid}
p {margin:2pt 0 5pt;white-space:pre-line;word-wrap:break-word}
.muted {color:#625d7c;font-size:9pt}
.skills {background:#f1edfc;color:#392574;padding:6pt 9pt}
a {color:#523799;text-decoration:none}
</style></head>
<body>
<header>
<small>РЕЗЮМЕ   /   СКФ МТУСИ</small>
<h1>{{ $student->name }}</h1>
<div>{{ $student->program }} · {{ $student->course }} курс · {{ $student->study_group }}</div>
@if($contact)<div>{{ $contact }}</div>@endif
</header>
@php($tags = array_unique(array_merge($student->skills ?? [], $student->tools ?? [])))
@if($tags)
<h2>Навыки и инструменты</h2>
@foreach(array_chunk($tags,12) as $group)<p class="skills">{{ implode('  ·  ', $group) }}</p>@endforeach
@endif
@if($student->interests)<p><b>Интересы</b> · {{ $student->interests }}</p>@endif
@if($student->jobs)
<h2>Опыт работы</h2>
@foreach($student->jobs as $job)
<h3>{{ $job['position'] }}</h3>
<p>{{ $job['company'] }} · {{ $job['start'] }} — {{ $job['end'] ?? 'по настоящее время' }}</p>
@endforeach
@elseif($student->experience_months)
<p>Опыт работы · {{ $student->experience_months }} мес.</p>
@endif
@if($student->projects || $student->experience)
<h2>Проекты и опыт</h2>
@foreach($student->projects ?? [] as $project)
<h3>{{ $project['title'] }}</h3>
@if(!empty($project['url']) && preg_match('~^https?://~i',$project['url']))<p class="muted"><a href="{{ $project['url'] }}">{{ $project['url'] }}</a></p>@endif
@if(!empty($project['description']))<p>{{ $project['description'] }}</p>@endif
@endforeach
@if($student->experience)<p>{{ $student->experience }}</p>@endif
@endif
@if($student->events || $student->achievements)
<h2>Достижения</h2>
@foreach($student->events ?? [] as $event)
<h3>{{ $event['title'] }}</h3>
<p>{{ $event['type']==='hackathon'?'Хакатон':'Конкурс' }}@if(!empty($event['result'])) · {{ $event['result'] }}@endif</p>
@endforeach
@if($student->achievements)<p>{{ $student->achievements }}</p>@endif
@endif
</body></html>
