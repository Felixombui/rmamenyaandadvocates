<section class="section">
  <div class="container">
    <div class="cta-band" data-reveal>
      <div class="avatar" data-photo-only hidden>
        <img data-src="{{ asset('assets/portrait-face.jpg') }}" alt="Rodney Amenya, Advocate of the High Court of Kenya" width="96" height="96">
      </div>
      <span class="eyebrow">Let's talk</span>
      <h2>{{ $ctaTitle ?? 'Speak to an advocate' }}</h2>
      <p>{{ $ctaText ?? 'Tell us about your matter. We will listen first, explain your options clearly and agree the way forward with you.' }}</p>
      <div class="btn-row">
        <a class="btn btn--gold" href="{{ route('contact') }}#book">Book a Consultation @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
        <a class="btn btn--ghost-light" data-cfg-href="wa" href="https://wa.me/{{ $firm['whatsapp'] }}" target="_blank" rel="noopener">@include('partials.icons', ['name' => 'wa'])<span>WhatsApp</span></a>
      </div>
    </div>
  </div>
</section>
