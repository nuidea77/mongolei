<!-- =============== FOOTER =============== -->
<section class="news" id="newsletter">
  <div class="wrap">
    <div class="news-in">
      <figure class="news-pic"><img loading="lazy" src="/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg" alt=""></figure>
      <div>
        <span class="eyebrow">{{ __('Stay inspired') }}</span>
        <h2>{{ __('Get Mongolia travel tips and offers') }}</h2>
        <p>{{ __('Seasonal highlights, new tours and festival dates from our team in Ulaanbaatar. No spam.') }}</p>
      </div>
      <form class="news-form" id="newsForm" method="post" action="{{ lroute('newsletter') }}">
        @csrf
        <div class="hp" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
        <label class="sr-only" for="n-email">{{ __('Email') }}</label>
        <input id="n-email" name="email" type="email" autocomplete="email" data-ph="{{ __('Enter your email address') }}" placeholder="{{ __('Enter your email address') }}" required>
        <label class="sr-only" for="n-country">{{ __('Country / Region') }}</label>
        <select id="n-country" name="country" autocomplete="country-name" required>
          <option value="" selected disabled>{{ __('Country / Region') }}</option>
          <option>{{ __('Mongolia') }}</option>
          <option>{{ __('United States') }}</option>
          <option>{{ __('United Kingdom') }}</option>
          <option>{{ __('Germany') }}</option>
          <option>{{ __('France') }}</option>
          <option>{{ __('South Korea') }}</option>
          <option>{{ __('Japan') }}</option>
          <option>{{ __('China') }}</option>
          <option>{{ __('Australia') }}</option>
          <option>{{ __('Canada') }}</option>
          <option>{{ __('Russia') }}</option>
          <option>{{ __('Other') }}</option>
        </select>
        <button class="btn btn-blue" type="submit">{{ __('Subscribe') }}
          <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg>
        </button>
        <p class="note">{{ __('You can unsubscribe at any time.') }}</p>
      </form>
    </div>
  </div>
</section>

<footer class="ft ft2">
  <div class="wrap">

    <div class="ft-top">
      <div>
        <span class="eyebrow">{{ __('Welcome to Mongolia') }}</span>
        <h2>{!! __('Your journey starts <em>with one message.</em>') !!}</h2>
      </div>
      <div class="ft-cta">
        <a class="btn btn-sun" href="{{ lroute('home') }}#booking">{{ __('Plan my trip') }}
          <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg>
        </a>
        <a class="btn btn-ghost" href="{{ $site['wa_url'] }}">WhatsApp</a>
      </div>
    </div>

    <div class="ft-grid">
      <div>
        <a class="brand" href="{{ lroute('home') }}">
          <img src="/assets/img/site/logo.png" alt="" width="407" height="239">
          <span><b>Mongolei Tour</b><small style="display:block">{{ __('Mongolian Tour Agency') }}</small></span>
        </a>
        <p class="ft-about">{{ __('Small-group and private tours across Mongolia, planned and guided by our local team in Ulaanbaatar.') }}</p>
        <div class="social">
          <span>{{ __('Follow us') }}</span>
          <a href="{{ $site['facebook'] ?: '#' }}" target="_blank" rel="noopener" aria-label="Facebook">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-7.5H16l.4-3h-2.9V8.6c0-.9.3-1.5 1.6-1.5h1.5V4.4a20 20 0 0 0-2.2-.1c-2.2 0-3.7 1.3-3.7 3.8v2.4H8.2v3h2.5V21z"/></svg>
          </a>
          <a href="{{ $site['instagram'] ?: '#' }}" target="_blank" rel="noopener" aria-label="Instagram">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>
          </a>
          <a href="{{ $site['messenger'] ?: '#' }}" target="_blank" rel="noopener" aria-label="Messenger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c-5 0-9 3.7-9 8.3 0 2.6 1.3 4.9 3.3 6.4V21l3.1-1.7c.8.2 1.7.3 2.6.3 5 0 9-3.7 9-8.3S17 3 12 3z"/><path d="M7.5 13.5l3-3.2 2.4 2 3.6-3.3"/></svg>
          </a>
        </div>
      </div>

      <div>
        <h4>{{ __('Tours') }}</h4>
        <ul class="ft-links">
          <li><a href="{{ lroute('tours.index') }}?cat=top">{{ __('Top Tours') }}</a></li>
          <li><a href="{{ lroute('tours.index') }}?cat=central">{{ __('Central Mongolia') }}</a></li>
          <li><a href="{{ lroute('tours.index') }}?cat=north">{{ __('Northern Mongolia') }}</a></li>
          <li><a href="{{ lroute('tours.index') }}?cat=south">{{ __('Southern Mongolia & Gobi') }}</a></li>
          <li><a href="{{ lroute('tours.index') }}?cat=east">{{ __('Eastern Mongolia') }}</a></li>
          <li><a href="{{ lroute('tours.index') }}?cat=west">{{ __('Western Mongolia') }}</a></li>
        </ul>
      </div>

      <div>
        <h4>{{ __('Company') }}</h4>
        <ul class="ft-links">
          <li><a href="{{ lroute('page', 'about-mongolia') }}">{{ __('About Mongolia') }}</a></li>
          <li><a href="{{ lroute('page', 'about-us') }}">{{ __('About Us') }}</a></li>
          <li><a href="{{ lroute('home') }}#destinations">{{ __('Destinations') }}</a></li>
          <li><a href="{{ lroute('blog.index') }}">{{ __('Blog') }}</a></li>
          <li><a href="{{ lroute('tours.index') }}?cat=signature">{{ __('Signature Tours') }}</a></li>
          <li><a href="{{ lroute('stay.index') }}">{{ __('Travel Destination') }}</a></li>
          <li><a href="{{ lroute('contact') }}">{{ __('Contact') }}</a></li>
        </ul>
      </div>

      <div>
        <h4>{{ __('Get in touch') }}</h4>
        <ul class="ft-contact">
          <li>
            <span class="ic"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M10 18s6-5.2 6-10A6 6 0 0 0 4 8c0 4.8 6 10 6 10z"/><circle cx="10" cy="8" r="2"/></svg></span>
            <address>{!! nl2br(e(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $site['address'])))) !!}</address>
          </li>
          <li>
            <span class="ic"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="4.5" width="15" height="11" rx="2"/><path d="M3 6l7 5 7-5"/></svg></span>
            <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
          </li>
          <li>
            <span class="ic"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M5 3h3l1.5 4-2 1.5a10 10 0 0 0 4 4l1.5-2 4 1.5v3a1.5 1.5 0 0 1-1.6 1.5A14 14 0 0 1 3.5 4.6 1.5 1.5 0 0 1 5 3z"/></svg></span>
            <a href="tel:{{ $site['tel'] }}">{{ $site['phone'] }}</a>
          </li>
          <li>
            <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.6-5.2A8.5 8.5 0 1 1 21 11.5Z"/></svg></span>
            <a href="{{ $site['wa_url'] }}">WhatsApp {{ $site['whatsapp'] }}</a>
          </li>
        </ul>
      </div>
    </div>


    <div class="ft-bottom">
      <p class="ft-copy"><span>© <span id="year">{{ date('Y') }}</span> {{ __('Mongoleitour.com. All rights reserved.') }}</span>
      <span class="dev">{{ __('Developed by') }} <a href="https://slash.mn" target="_blank" rel="noopener">Slash Creative</a></span></p>
      <nav class="ft-legal" aria-label="{{ __('Legal') }}">
        <a href="{{ lroute('faq') }}">{{ __('FAQ') }}</a>
        <a href="{{ lroute('page', 'privacy') }}">{{ __('Privacy Policy') }}</a>
        <a href="{{ lroute('page', 'terms') }}">{{ __('Terms of Service') }}</a>
        <a href="{{ lroute('page', 'refund') }}">{{ __('Refund Policy') }}</a>
      </nav>
    </div>
  </div>
</footer>

<a class="top-fab off" href="#header" aria-label="{{ __('Back to top') }}">
  <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 16V4M5 9l5-5 5 5"/></svg>
</a>
<button class="wa" type="button" id="chatBtn" aria-expanded="false" aria-controls="chatPanel">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.6-5.2A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/></svg>
  <span>{{ __('Chat with us') }}</span>
</button>
<div class="chat-panel" id="chatPanel" role="dialog" aria-label="{{ __('Chat with us') }}" hidden>
  <div class="chat-head"><div><b>{{ __('Chat with us') }}</b><small>{{ __('Tap an app, or scan a code with your phone.') }}</small></div><button type="button" class="chat-x" aria-label="{{ __('Close') }}"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M5 5l10 10M15 5L5 15"/></svg></button></div>
  <div class="chat-icons">
    <a class="chat-ic chat-whats" href="{{ $site['wa_url'] }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.500a9.400 9.400 0 0 0-8.100 14.200L2.600 21.500l4.900-1.300A9.400 9.400 0 1 0 12 2.500zm0 17.100c-1.500 0-2.900-.4-4.100-1.100l-.3-.2-2.900.8.800-2.800-.2-.3A7.700 7.700 0 1 1 12 19.600zm4.200-5.800c-.2-.1-1.400-.7-1.600-.8-.2-.1-.4-.1-.5.100l-.7.900c-.1.200-.3.200-.5.100a6.300 6.300 0 0 1-3.100-2.700c-.2-.4.2-.4.700-1.300.1-.2 0-.3 0-.4l-.7-1.700c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.7.300 2.800 2.800 0 0 0-.9 2.100c0 1.200.9 2.400 1 2.600.1.200 1.800 2.700 4.300 3.800 1.600.7 2.200.7 3 .6.500-.1 1.400-.6 1.600-1.100.2-.6.2-1 .1-1.100l-.5-.3z"/></svg><span>WhatsApp</span></a>
    <a class="chat-ic chat-ms" href="{{ $site['messenger'] ?: '#' }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.500C6.600 2.500 2.500 6.400 2.500 11.400c0 2.700 1.200 5 3.200 6.600v3.500l3.100-1.700c1 .3 2.100.4 3.200.4 5.400 0 9.500-3.900 9.500-8.900S17.400 2.500 12 2.500zm1 11.900-2.400-2.600-4.700 2.600 5.200-5.500 2.500 2.600 4.600-2.600-5.200 5.500z"/></svg><span>Messenger</span></a>
  </div>
  <div class="chat-opts">
    <figure class="chat-opt chat-wc">
      <figcaption class="chat-app"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.2 4C5.2 4 2 6.700 2 10c0 1.900 1 3.600 2.700 4.700L4 17l2.600-1.300c.8.200 1.700.4 2.600.4h.5a5.400 5.400 0 0 1-.2-1.500c0-3.300 3.100-6 7-6h.5C16.300 5.900 13.100 4 9.200 4zM6.800 7.600a.9.9 0 1 1 0 1.800.9.9 0 0 1 0-1.800zm4.800 0a.9.9 0 1 1 0 1.800.9.9 0 0 1 0-1.800zM16.500 10c-3.100 0-5.500 2.100-5.500 4.700s2.400 4.700 5.500 4.700c.7 0 1.300-.1 1.900-.3L20.500 20l-.6-1.900c1.300-.9 2.100-2.200 2.100-3.500 0-2.500-2.400-4.600-5.500-4.600zm-1.900 2.600a.7.7 0 1 1 0 1.400.7.7 0 0 1 0-1.400zm3.800 0a.7.7 0 1 1 0 1.400.7.7 0 0 1 0-1.400z"/></svg><span><b>WeChat</b><small>{{ __('Scan to chat') }}</small></span></figcaption>
      <img class="chat-qr" src="/assets/img/qr/wechat.svg" alt="{{ __('WeChat QR code') }}" loading="lazy">
    </figure>
    <figure class="chat-opt chat-kk">
      <figcaption class="chat-app"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3.500C6.800 3.500 2.500 6.800 2.500 10.900c0 2.600 1.800 5 4.500 6.300l-.9 3.400c-.1.300.3.600.5.400l4-2.700c.5.1.9.1 1.400.1 5.200 0 9.500-3.300 9.500-7.500S17.200 3.500 12 3.500z"/></svg><span><b>KakaoTalk</b><small>{{ __('Scan to chat') }}</small></span></figcaption>
      <img class="chat-qr" src="/assets/img/qr/kakao.svg" alt="{{ __('KakaoTalk QR code') }}" loading="lazy">
    </figure>
  </div>
</div>

<dialog class="lightbox" id="lightbox" aria-label="{{ __('Photo') }}">
  <form method="dialog"><button aria-label="{{ __('Close') }}">×</button></form>
  <img id="lbImg" alt="">
  <p id="lbCap"></p>
</dialog>

<dialog class="bk-modal" id="bookModal" aria-label="{{ __('Book a tour') }}">
  <button type="button" class="bk-x" aria-label="{{ __('Close') }}">×</button>
  <form class="form" id="bookForm" method="post" action="{{ lroute('booking.store') }}">
    @csrf
    <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
    <div class="hp" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
    <h3>{{ __('Book a tour') }}</h3>
    <p>{{ __('No payment now — this is only a request.') }}</p>
    <div class="fields">
      <div class="field"><label for="f-name">{{ __('Your name') }}</label><input id="f-name" name="name" autocomplete="name" required></div>
      <div class="field"><label for="f-email">{{ __('Email') }}</label><input id="f-email" name="email" type="email" autocomplete="email" required></div>
      <div class="field"><label for="f-start">{{ __('Start date') }}</label><input id="f-start" name="start" type="date" required></div>
      <div class="field"><label for="f-end">{{ __('End date') }}</label><input id="f-end" name="end" type="date"></div>
      <div class="field full"><label for="f-tour">{{ __('Tour') }}</label>
        <select id="f-tour" name="tour">
          <option value="">{{ __('Not sure yet — help me choose') }}</option>
@foreach ($nav['booking'] as $cat => $list)
          <optgroup label="{{ __($cat) }}">
@foreach ($list as $t)
            <option value="{{ $t->slug }}" data-title="{{ $t->tr('title', 'en') }}">{{ $t->tr('title') }}</option>
@endforeach
          </optgroup>
@endforeach
        </select>
      </div>
      <div class="field"><label for="f-phone">{{ __('Phone / WhatsApp') }}</label><input id="f-phone" name="phone" type="tel" autocomplete="tel"></div>
      <div class="field"><label for="f-pax">{{ __('Travellers') }}</label><input id="f-pax" name="pax" type="number" min="1" max="40" value="2"></div>
      <div class="field full"><label for="f-msg">{{ __('Anything we should know?') }} <span style="font-weight:400;opacity:.6">{{ __('(optional)') }}</span></label><textarea id="f-msg" name="msg"></textarea></div>
    </div>
    <button class="btn btn-blue" type="submit">{{ __('Send request') }}
      <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg>
    </button>
    <p class="note">{{ __('We usually answer within one working day.') }}</p>
  </form>
</dialog>

<script>window.MT_TOURS = @json($nav['search']);</script>
@vite('resources/js/site.js')
@stack('scripts')
</body>
