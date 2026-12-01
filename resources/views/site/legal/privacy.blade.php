@extends('site.layout')
@section('title', 'Privacy Policy – ' . $siteName)
@section('description', 'How ' . $siteName . ' IT Solution collects, uses and protects your information.')
@section('content')
@include('site.partials.legal', [
    'title' => 'Privacy <span class="serif grad-text">Policy.</span>',
    'date' => 'Last Updated: March 2026',
    'intro' => 'At Shammtech IT Solution, we value your privacy. This policy explains how we collect, use, and protect your information when you use our software and digital marketing services.',
    'contactHeading' => 'Get in Touch',
    'sections' => [
        ['id' => 'collection', 'title' => 'Information Collection', 'icon' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
         'html' => '<p>We collect personal details — including your name, email address, and phone number — when you reach out to us or engage with our services. This information helps us serve you better and personalise your experience.</p>'],
        ['id' => 'use', 'title' => 'Use of Data', 'icon' => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
         'html' => '<p>Your data is used strictly to provide services, process payments, and communicate important project updates. We never use your information for unrelated purposes without your explicit consent.</p>'],
        ['id' => 'protection', 'title' => 'Data Protection', 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
         'html' => '<p>We implement industry-standard security measures to prevent unauthorised access to your information. Our systems are regularly reviewed and updated to maintain the highest levels of data integrity and safety.</p>'],
        ['id' => 'sharing', 'title' => 'Third-Party Sharing', 'icon' => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
         'html' => '<p>We do not sell your data — ever. We only share information with trusted partners strictly necessary to fulfil our service obligations, such as payment processors, under binding confidentiality agreements.</p>'],
    ],
])
@endsection
