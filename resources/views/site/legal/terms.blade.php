@extends('site.layout')
@section('title', 'Terms & Conditions – ' . $siteName)
@section('description', 'The terms and conditions for using ' . $siteName . ' IT Solution software and digital marketing services.')
@section('content')
@include('site.partials.legal', [
    'title' => 'Terms &amp; <span class="serif grad-text">Conditions</span>',
    'date' => 'Effective Date: March 2026',
    'intro' => 'Welcome to Shammtech IT Solution. By accessing our website and utilizing our software and digital marketing services, you acknowledge that you have read, understood, and agreed to be bound by the following terms and conditions.',
    'contactHeading' => 'Legal & Support Inquiry',
    'sections' => [
        ['id' => 'scope', 'title' => 'Scope of Services', 'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
         'html' => '<p>Shammtech IT Solution provides expert software development, mobile applications, website design, and comprehensive digital marketing services. Each client engagement is governed by these general terms and a specific Service Level Agreement (SLA) or Project Proposal that outlines precise deliverables, timelines, and costs.</p>'],
        ['id' => 'ip', 'title' => 'Intellectual Property Rights', 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/>',
         'html' => '<ul><li><strong>Our Assets:</strong> All proprietary tools, framework structures, and website content owned by Shammtech IT Solution remain our exclusive property.</li><li><strong>Client Deliverables:</strong> Upon receipt of full and final payment, ownership of custom-developed code, graphic designs, and marketing assets created specifically for your project will be transferred to you.</li></ul>'],
        ['id' => 'payment', 'title' => 'Payment & Billing', 'icon' => '<rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>',
         'html' => '<p>Clients agree to adhere to the payment schedule defined in their individual project contract. Standard terms include:</p><ul><li>Invoices must be settled within the timeframe specified on the document.</li><li>Failure to clear payments may result in the temporary suspension of software support or marketing campaigns.</li><li>Late fees may be applied to balances exceeding the due date by 15 days.</li></ul>'],
        ['id' => 'liability', 'title' => 'Limitation of Liability', 'icon' => '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
         'html' => '<p>To the maximum extent permitted by law, Shammtech IT Solution shall not be liable for any indirect, incidental, or consequential damages, including loss of profits, data, or business opportunities. While we utilize industry-best practices, we are not responsible for fluctuations in business performance caused by third-party algorithm changes (e.g., Google or Meta updates).</p>'],
        ['id' => 'law', 'title' => 'Governing Law & Jurisdiction', 'icon' => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
         'html' => '<p>These terms are governed by and construed in accordance with the laws of India. Any legal disputes or claims arising out of or in connection with our services shall be subject to the exclusive jurisdiction of the courts located in our primary business registry location.</p>'],
    ],
])
@endsection
