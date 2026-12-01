{{-- Contact / quote block. Optional: $contactId, $contactTitle, $contactPrefill (pre-filled message), $contactSoft --}}
@php $cid = $contactId ?? 'contact'; @endphp
<section class="contact {{ ($contactSoft ?? true) ? 'soft' : '' }}" id="{{ $cid }}">
    <div class="wrap">
        <div class="cta-box rv s">
            <div class="cta-inner">
                <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
                <div>
                    <span class="eyebrow" style="color:var(--accent)">Let's talk</span>
                    <h2 class="h2">{!! $contactTitle ?? 'Ready to start <span class="serif grad-text">your project?</span>' !!}</h2>
                    <p class="lead">Tell us what you need. You'll get a free consultation and a clear quote, with no obligation.</p>
                    <ul class="ticks">
                        @if ($phone)<li><a href="tel:{{ $tel }}">{{ $phone }}</a></li>@endif
                        @if ($email)<li><a href="mailto:{{ $email }}">{{ $email }}</a></li>@endif
                        @if ($openTime)<li>{{ $openTime }}</li>@endif
                    </ul>
                </div>
                <form class="qform" data-contact novalidate>
                    @csrf
                    <h3>Get your free quote</h3>
                    <div class="f2">
                        <div class="field"><input id="{{ $cid }}-name" type="text" name="name" required autocomplete="name" placeholder=" "><label for="{{ $cid }}-name">Your name *</label></div>
                        <div class="field"><input id="{{ $cid }}-mobile" type="tel" name="mobile" required pattern="[0-9]{10,11}" inputmode="numeric" autocomplete="tel" placeholder=" "><label for="{{ $cid }}-mobile">Phone number *</label></div>
                    </div>
                    <div class="field"><input id="{{ $cid }}-email" type="email" name="email" required autocomplete="email" placeholder=" "><label for="{{ $cid }}-email">Email address *</label></div>
                    <div class="field"><textarea id="{{ $cid }}-msg" name="message" rows="4" required placeholder=" ">{{ $contactPrefill ?? '' }}</textarea><label for="{{ $cid }}-msg">What do you need? *</label></div>
                    <button type="submit" class="btn btn-primary">Send message <span class="arr">→</span></button>
                    <p class="form-note" role="status" aria-live="polite">We usually reply within one working day.</p>
                </form>
            </div>
        </div>
    </div>
</section>
