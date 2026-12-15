@php
    $info = $cv->personal_info ?? [];
    $labels = $cv->language === 'en'
        ? ['summary' => 'Profile', 'education' => 'Education', 'experience' => 'Experience', 'projects' => 'Projects', 'skills' => 'Skills', 'languages' => 'Languages', 'certifications' => 'Certifications']
        : ['summary' => 'Profil', 'education' => 'Formation', 'experience' => 'Expérience', 'projects' => 'Projets', 'skills' => 'Compétences', 'languages' => 'Langues', 'certifications' => 'Certifications'];
    $order = ['education', 'experience', 'projects', 'skills', 'languages', 'certifications'];
    $modern = \Illuminate\Support\Facades\DB::table('templates')->where('id', $cv->template_id)->value('slug') === 'moderne';
@endphp
<!DOCTYPE html>
<html lang="{{ $cv->language }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $cv->title }}</title>
    <style>
        @page { margin: 16mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5pt; line-height: 1.4; color: #1f2937; background: #fff; max-width: 760px; margin: 0 auto; padding: 8px; }
        h1 { font-size: 20pt; margin: 0; color: #065f46; }
        h2 { font-size: 12pt; color: #065f46; border-bottom: 1px solid #065f46; margin: 16px 0 6px; padding-bottom: 2px; }
        p { margin: 2px 0; }
        .item { margin-bottom: 8px; page-break-inside: avoid; }
    @if ($modern)
        h1 { color: #fff; background: #1e3a8a; padding: 12px; }
        h2 { color: #1e3a8a; border-bottom: 0; border-left: 5px solid #1e3a8a; padding-left: 8px; text-transform: none; }
    @endif
    </style>
</head>
<body>
    <h1>{{ $info['full_name'] ?? '' }}</h1>
    <p>{{ implode(' | ', array_filter([$info['email'] ?? null, $info['phone'] ?? null, $info['city'] ?? null])) }}</p>

    @if ($cv->summary)
        <h2>{{ $labels['summary'] }}</h2>
        <p>{!! nl2br(e($cv->summary)) !!}</p>
    @endif

    @foreach ($order as $type)
        @php $items = $cv->sections->where('section_type', $type); @endphp
        @if ($items->isNotEmpty())
            <h2>{{ $labels[$type] }}</h2>
            @foreach ($items as $item)
                <div class="item">
                    <p><strong>{{ $item->title }}</strong>@if (!empty($item->content['place'])), {{ $item->content['place'] }}@endif</p>
                    @if (!empty($item->content['period']))
                        <p>{{ $item->content['period'] }}</p>
                    @endif
                    @if (!empty($item->content['description']))
                        <p>{!! nl2br(e($item->content['description'])) !!}</p>
                    @endif
                </div>
            @endforeach
        @endif
    @endforeach
</body>
</html>
