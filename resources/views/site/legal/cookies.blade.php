@extends('site.layout')
@section('title', 'Cookies Policy – ' . $siteName)
@section('description', 'How ' . $siteName . ' IT Solution uses cookies and the choices available to you.')
@section('content')
@include('site.partials.legal', [
    'title' => 'Cookies <span class="serif grad-text">Policy.</span>',
    'date' => 'Last Updated: March 2026',
    'intro' => 'Shammtech IT Solution uses cookies to enhance your browsing experience on our website. This policy explains what cookies are, how we use them, and the choices available to you.',
    'contactHeading' => 'Get in Touch',
    'sections' => [
        ['id' => 'what', 'title' => 'What are Cookies?', 'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/>',
         'html' => '<p>Cookies are small text files that are stored on your device — computer, tablet, or smartphone — when you visit a website. They help us understand how you interact with our site, remember your preferences, and deliver a smoother, more personalised experience on each visit.</p>'],
        ['id' => 'how', 'title' => 'How We Use Them', 'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
         'html' => '<p>We use two categories of cookies on our website to ensure it operates effectively and continues to improve over time:</p><div class="pills"><div><i></i><span><strong>Essential</strong> — Required for core site functionality</span></div><div><i></i><span><strong>Analytical</strong> — Google Analytics to improve marketing efforts</span></div></div>'],
        ['id' => 'choice', 'title' => 'Your Choice', 'notice' => 'You Are in Control', 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/>',
         'html' => '<p>You can choose to disable cookies at any time through your browser settings. Most browsers allow you to refuse new cookies, delete existing ones, or receive a warning before a cookie is stored. Please refer to your browser\'s help documentation for step-by-step instructions.</p><p>Please note that disabling cookies may affect the functionality of certain features on our website, and some parts of the site may not work as intended without them.</p>'],
    ],
])
@endsection
