@extends('site.layout')
@section('title', 'Disclaimer – ' . $siteName)
@section('description', 'Disclaimer for information and services provided by ' . $siteName . ' IT Solution.')
@section('content')
@include('site.partials.legal', [
    'title' => '<span class="serif grad-text">Disclaimer</span>',
    'date' => 'Last Updated: March 2026',
    'intro' => 'The information provided by Shammtech IT Solution is for general informational purposes only. All information on the site is provided in good faith, however, we make no representation or warranty of any kind.',
    'contactHeading' => 'Get in Touch',
    'sections' => [
        ['id' => 'advice', 'title' => 'No Professional Advice', 'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/>',
         'html' => '<p>The software and marketing advice provided is based on industry experience. However, we do not guarantee specific business outcomes, such as a specific increase in revenue or a #1 ranking on Google, as these factors are influenced by market variables and third-party algorithm changes.</p>'],
        ['id' => 'liability', 'title' => 'Professional Liability', 'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
         'html' => '<p>Under no circumstance shall Shammtech IT Solution be liable for any loss or damage of any kind incurred as a result of the use of our digital products or reliance on any information provided. Your use of our services is solely at your own risk.</p>'],
        ['id' => 'links', 'title' => 'External Links Disclaimer', 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/>',
         'html' => '<p>The site may contain links to third-party websites. Shammtech IT Solution does not warrant, endorse, guarantee, or assume responsibility for the accuracy or reliability of any information offered by third-party websites.</p>'],
    ],
])
@endsection
