@extends('site.layout')
@section('title', 'Refund Policy – ' . $siteName)
@section('description', 'Refund policy for ' . $siteName . ' IT Solution software development and digital marketing services.')
@section('content')
@include('site.partials.legal', [
    'title' => 'Refund <span class="serif grad-text">Policy.</span>',
    'date' => 'Last Updated: March 2026',
    'intro' => 'Since Shammtech IT Solution provides digital services — Software Development and Digital Marketing — our refund policy is structured to reflect the nature of each service type. Please read the following carefully before engaging our services.',
    'contactHeading' => 'Have a Concern?',
    'sections' => [
        ['id' => 'software', 'title' => 'Software Services', 'notice' => 'Generally Non-Refundable After Work Begins', 'icon' => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
         'html' => '<p>Refunds are generally not provided once the project discovery and development phase has begun. If a project is cancelled before any work starts, a partial refund — minus applicable administrative fees — may be issued at our discretion. We encourage clients to review all project requirements thoroughly before engagement.</p>'],
        ['id' => 'marketing', 'title' => 'Digital Marketing', 'notice' => 'Monthly Retainers Are Non-Refundable', 'icon' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
         'html' => '<p>Monthly retainers for SEO or Ad Management services are non-refundable once the month\'s service has commenced. This policy applies to all ongoing digital marketing engagements, including search engine optimisation, paid advertising campaigns, and social media management.</p>'],
        ['id' => 'disputes', 'title' => 'Dispute Resolution', 'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
         'html' => '<p>If you are unhappy with our work, we are fully committed to making it right. We follow a structured revision process as outlined in your specific service agreement to ensure the final deliverable meets the agreed-upon standards. Our goal is your satisfaction — please reach out to us before escalating any dispute.</p>'],
    ],
])
@endsection
