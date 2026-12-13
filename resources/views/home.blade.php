@php
    $portfolio = file_get_contents(resource_path('views/portfolio-source.html'));
    $portfolio = str_replace(
        ['https://wa.link/9naucf/', 'https://wa.link/9naucf'],
        'https://wa.me/639062258979',
        $portfolio,
    );
    $portfolio = str_replace(
        '<div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div>',
        '',
        $portfolio,
    );
    $portfolio = str_replace(
        '<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-8">',
        '<div class="flex flex-col items-center justify-center gap-8 text-center">',
        $portfolio,
    );
    $portfolio = str_replace(
        '<div class="pt-8 grid grid-cols-3 gap-6 w-full max-w-md">',
        '<div class="pt-8 grid grid-cols-1 gap-4 w-full max-w-md sm:grid-cols-2 sm:gap-6">',
        $portfolio,
    );
    $portfolio = str_replace(
        'https://lh3.googleusercontent.com/aida-public/AB6AXuBy11nAh0sqChm4oilLkT91s25q2MCe1jQCHkXKQdKQ4F745wJP5PVW4CL6Ym3vkVvmDRJ16S-4PP61uUHsbNw-M_FZSzq7PBBV27yrVr5R74tJAP7LfiqU2ViR7YjxeV7na3frh_wV51m1nyIn7F4rX1eNV3YJ9EELVM06BpSUYueU89NdWwo6C-dmtqz1YCyLBNrfmoPnxFIMyLRfNUBbBWUwsiCcmk5-uTC98g4',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuBy11nAh0sqChm4oilLkT91s25q2MCe1jQCHkXKQdKQ4F745wJP5PVW4CL6Ym3vkVvmDRJ16S-4PP61uUHsbNw-M_FZSzq7PBBV27yrVr5R74tJAP7LfiqU2ViR7YjxeV7na3frh_wV51m1nyIn7F4rX1eNV3YJ9EELVM06BpSUYueU89NdWwo6C-dmtqz1YCyLBNrfmoPnxFIMyLRfNUBbBWUwsiCcmk5-uTC98g4=s2048',
        $portfolio,
    );
    $portfolio = str_replace(
        'https://lh3.googleusercontent.com/aida-public/AB6AXuD8sbb42h8V00EbVYE7t83EVkC8vxX8S1UnKq6uqsAzarbQlJkZaGvihrz5UytqF6G35A-rtbE_pnUfAS03wDfF0ofdnbayY_CQ4awqFmm6dXPkfWjm-nTZgEq_F4HsPHSfEn74oXbfRmaUM_R9bO5RNFLxAovuPrhy_ISh2bQl0CEP6JaUFfAlOXodAKk4hAQXRJplQ_0eRkmuJfSu4Nb_-KfUk26a-vHWfreVMol37AaR5DoZ5kcB',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuD8sbb42h8V00EbVYE7t83EVkC8vxX8S1UnKq6uqsAzarbQlJkZaGvihrz5UytqF6G35A-rtbE_pnUfAS03wDfF0ofdnbayY_CQ4awqFmm6dXPkfWjm-nTZgEq_F4HsPHSfEn74oXbfRmaUM_R9bO5RNFLxAovuPrhy_ISh2bQl0CEP6JaUFfAlOXodAKk4hAQXRJplQ_0eRkmuJfSu4Nb_-KfUk26a-vHWfreVMol37AaR5DoZ5kcB=s2048',
        $portfolio,
    );
    $portfolio = preg_replace_callback(
        '/https:\/\/lh3\.googleusercontent\.com\/aida-public\/[^"&]+/',
        static fn (array $match): string => str_ends_with($match[0], '=s2048') ? $match[0] : $match[0] . '=s2048',
        $portfolio,
    );
    $heroAdditions = <<<'HTML'
<!-- CUSTOM HERO SOCIALS AND TOOLS -->
HTML;
    $portfolio = str_replace('<!-- Right Column Visual Composition -->', $heroAdditions . '<!-- Right Column Visual Composition -->', $portfolio);
    $toolsUnderDesigner = <<<'HTML'
<div class="mt-3 border-t border-surface-container/70 pt-3">
    <span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Tools I Use</span>
    <p class="mt-1 text-[10px] leading-4 text-text-muted">Ps · Ai · Pr · Figma · CapCut · Office · Canva · ChatGPT · Nano Banana · Stitch · Vibe Codex</p>
</div>
HTML;
    $portfolio = str_replace(
        '<span class="font-label-sm text-label-sm text-text-muted uppercase tracking-wider">Lead Graphic Designer</span>',
        '<span class="font-label-sm text-label-sm text-text-muted uppercase tracking-wider">Lead Graphic Designer</span>' . $toolsUnderDesigner,
        $portfolio,
    );
    $headerSocialLinksScript = <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', function () {
    var header = document.querySelector('header');
    if (!header || header.querySelector('[data-header-social-links]')) return;

    var scheduleLink = Array.from(header.querySelectorAll('a')).find(function (link) {
        return link.textContent.trim().toUpperCase().includes('SCHEDULE A CALL');
    });
    if (!scheduleLink) return;

    var socialLinks = document.createElement('nav');
    socialLinks.setAttribute('aria-label', 'Social media links');
    socialLinks.setAttribute('data-header-social-links', 'true');
    socialLinks.className = 'flex items-center gap-2 max-[520px]:w-full max-[520px]:justify-end';
    socialLinks.innerHTML =
        '<a href="https://www.facebook.com/jevmgraphicsdesign/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook" class="group flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-surface-container-high bg-surface-container-low text-on-surface transition-colors duration-200 hover:border-primary hover:bg-primary hover:text-on-primary">' +
            '<span class="font-bold text-base transition-colors duration-200 group-hover:text-on-primary" aria-hidden="true">f</span>' +
        '</a>' +
        '<a href="https://www.linkedin.com/in/jeffrey-celestino/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn" class="group flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-surface-container-high bg-surface-container-low text-on-surface transition-colors duration-200 hover:border-primary hover:bg-primary hover:text-on-primary">' +
            '<span class="font-bold text-[13px] transition-colors duration-200 group-hover:text-on-primary" aria-hidden="true">in</span>' +
        '</a>' +
        '<a href="https://wa.me/639062258979" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp" class="group flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-surface-container-high bg-surface-container-low text-on-surface transition-colors duration-200 hover:border-primary hover:bg-primary hover:text-on-primary">' +
            '<svg class="h-5 w-5 transition-colors duration-200 group-hover:text-on-primary" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" role="img"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.08 0C5.54 0 .22 5.32.22 11.86c0 2.09.55 4.13 1.59 5.93L.12 24l6.36-1.67a11.85 11.85 0 0 0 5.6 1.42h.01c6.54 0 11.86-5.32 11.86-11.86 0-3.17-1.23-6.14-3.43-8.41Zm-8.44 18.21h-.01a9.83 9.83 0 0 1-5.01-1.37l-.36-.21-3.77.99 1.01-3.67-.23-.38a9.84 9.84 0 0 1-1.51-5.19C2.2 6.42 6.62 2 12.08 2a9.8 9.8 0 0 1 6.98 2.9 9.8 9.8 0 0 1 2.89 6.99c0 5.46-4.44 9.8-9.87 9.8Zm5.39-7.35c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.23-.65.08-.3-.15-1.26-.46-2.4-1.46-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.87 1.22 3.07c.15.2 2.11 3.23 5.11 4.52.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/></svg>' +
        '</a>';

    var headerActions = scheduleLink.parentElement;
    if (headerActions) {
        headerActions.classList.add('flex-wrap', 'items-center', 'gap-3');
        headerActions.appendChild(socialLinks);
    } else {
        scheduleLink.insertAdjacentElement('afterend', socialLinks);
    }
});
</script>
JS;
    $portfolio = str_replace('</body>', $headerSocialLinksScript . '</body>', $portfolio);
    $portfolio = str_replace('JEVM Brandmark &amp; Complete Logofolio', 'Brandmark &amp; Complete Logofolio', $portfolio);
    $portfolio = str_replace(
        '<span class="">M</span><span class="">T</span><span class="">W</span><span class="">T</span><span class="">F</span><span class="">S</span><span class="">S</span>',
        '<span class="">S</span><span class="">M</span><span class="">T</span><span class="">W</span><span class="">T</span><span class="">F</span><span class="">S</span>',
        $portfolio,
    );
    $faviconTags = '<link rel="icon" type="image/x-icon" href="' . e(asset('favicon.ico')) . '?v=6">' .
        '<link rel="icon" type="image/png" sizes="32x32" href="' . e(asset('favicon-32x32.png')) . '?v=6">' .
        '<link rel="icon" type="image/png" sizes="16x16" href="' . e(asset('favicon-16x16.png')) . '?v=6">' .
        '<link rel="apple-touch-icon" sizes="180x180" href="' . e(asset('apple-touch-icon.png')) . '?v=6">' .
        '<link rel="manifest" href="' . e(asset('site.webmanifest')) . '?v=6">' .
        '<meta name="theme-color" content="#111214">';
    $siteUrl = 'https://jeffreycelestino.com';
    $shareImage = $siteUrl . '/android-chrome-512x512.png?v=1';
    $analyticsMeasurementId = trim((string) env('GOOGLE_ANALYTICS_ID', ''));
    $analyticsTags = $analyticsMeasurementId !== ''
        ? '<script async src="https://www.googletagmanager.com/gtag/js?id=' . e($analyticsMeasurementId) . '"></script>' .
            '<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config",' . json_encode($analyticsMeasurementId, JSON_UNESCAPED_SLASHES) . ',{"anonymize_ip":true});</script>'
        : '';
    $structuredData = '<script type="application/ld+json">' . json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Person',
                '@id' => $siteUrl . '/#jeffrey-celestino',
                'name' => 'Jeffrey Celestino',
                'jobTitle' => 'Lead Graphic Designer',
                'url' => $siteUrl . '/',
                'image' => $shareImage,
                'worksFor' => ['@id' => $siteUrl . '/#jevm-graphics-design'],
                'sameAs' => [
                    'https://www.facebook.com/jevmgraphicsdesign/',
                    'https://www.linkedin.com/in/jeffrey-celestino/',
                    'https://wa.me/639062258979',
                ],
            ],
            [
                '@type' => 'ProfessionalService',
                '@id' => $siteUrl . '/#jevm-graphics-design',
                'name' => 'JEVM Graphics Design',
                'url' => $siteUrl . '/',
                'image' => $shareImage,
                'description' => 'Branding, marketing graphics, digital design, and video services by Jeffrey Celestino.',
                'founder' => ['@id' => $siteUrl . '/#jeffrey-celestino'],
                'areaServed' => 'Worldwide',
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $socialTags = '<title>Jeffrey Celestino | JEVM Graphics Design</title>' .
        '<link rel="canonical" href="' . $siteUrl . '/">' .
        '<meta name="robots" content="index,follow">' .
        '<meta name="description" content="Jeffrey Celestino of JEVM Graphics Design creates distinctive branding, marketing graphics, digital design, and video for businesses.">' .
        '<meta property="og:type" content="website">' .
        '<meta property="og:url" content="' . $siteUrl . '/">' .
        '<meta property="og:title" content="Jeffrey Celestino | JEVM Graphics Design">' .
        '<meta property="og:description" content="Distinctive branding, marketing graphics, digital design, and video for businesses ready to look their best.">' .
        '<meta property="og:image" content="' . $shareImage . '">' .
        '<meta property="og:image:secure_url" content="' . $shareImage . '">' .
        '<meta property="og:image:type" content="image/png">' .
        '<meta property="og:image:width" content="512">' .
        '<meta property="og:image:height" content="512">' .
        '<meta property="og:site_name" content="JEVM Graphics Design">' .
        '<meta name="twitter:card" content="summary_large_image">' .
        '<meta name="twitter:title" content="Jeffrey Celestino | JEVM Graphics Design">' .
        '<meta name="twitter:description" content="Distinctive branding, marketing graphics, digital design, and video for businesses ready to look their best.">' .
        '<meta name="twitter:image" content="' . $shareImage . '">';
    $portfolio = str_replace('</head>', $socialTags . $structuredData . $analyticsTags . $faviconTags . '</head>', $portfolio);
    $bookingScript = <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', function () {
    var booking = document.getElementById('booking-container');
    if (!booking) return;

    var timezoneLabel = Array.from(booking.querySelectorAll('span')).find(function (element) {
        return element.textContent.trim().startsWith('Timezone:');
    });
    if (timezoneLabel) {
        var timezoneSelect = document.createElement('select');
        timezoneSelect.className = 'ml-1 rounded bg-transparent font-inherit text-inherit outline-none';
        [
            ['Asia/Manila', 'GMT+8 (Asia/Manila / Local)'],
            ['UTC', 'UTC'],
            ['Asia/Tokyo', 'GMT+9 (Tokyo)'],
            ['Europe/London', 'London'],
            ['America/New_York', 'New York'],
            ['Australia/Sydney', 'Sydney']
        ].forEach(function (zone) {
            var option = document.createElement('option');
            option.value = zone[0];
            option.textContent = zone[1];
            option.className = 'bg-surface-dark text-on-surface';
            timezoneSelect.appendChild(option);
        });
        timezoneLabel.textContent = 'Timezone: ';
        timezoneLabel.appendChild(timezoneSelect);
    }

    var monthLabel = document.getElementById('cal-month-label');
    var calendarGrid = booking.querySelector('.cal-day')?.parentElement;
    if (!monthLabel || !calendarGrid) return;

    var monthSelect = document.createElement('select');
    var yearSelect = document.createElement('select');
    var picker = document.createElement('div');
    picker.className = 'flex flex-wrap items-center gap-2';
    [
        ['January', 0], ['February', 1], ['March', 2], ['April', 3], ['May', 4], ['June', 5],
        ['July', 6], ['August', 7], ['September', 8], ['October', 9], ['November', 10], ['December', 11]
    ].forEach(function (month) {
        var option = document.createElement('option');
        option.value = month[1];
        option.textContent = month[0];
        option.className = 'bg-surface-dark text-on-surface';
        monthSelect.appendChild(option);
    });
    var currentYear = new Date().getFullYear();
    for (var year = currentYear - 1; year <= currentYear + 8; year++) {
        var yearOption = document.createElement('option');
        yearOption.value = year;
        yearOption.textContent = year;
        yearOption.className = 'bg-surface-dark text-on-surface';
        yearSelect.appendChild(yearOption);
    }
    [monthSelect, yearSelect].forEach(function (select) {
        select.className = 'rounded bg-surface-container px-2 py-1 font-headline-sm text-label-md text-on-surface outline-none';
    });
    picker.append(monthSelect, yearSelect);
    monthLabel.replaceWith(picker);

    var selectedDateLabel = document.getElementById('selected-date-label');
    var selectedDate = new Date();
    selectedDate.setHours(12, 0, 0, 0);
    while (selectedDate.getDay() === 0 || selectedDate.getDay() === 6) {
        selectedDate.setDate(selectedDate.getDate() + 1);
    }
    monthSelect.value = selectedDate.getMonth();
    yearSelect.value = selectedDate.getFullYear();

    function readableDate(date) {
        return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
    }

    function renderCalendar() {
        var month = Number(monthSelect.value);
        var year = Number(yearSelect.value);
        var firstDay = new Date(year, month, 1).getDay();
        var daysInMonth = new Date(year, month + 1, 0).getDate();
        calendarGrid.innerHTML = '';
        for (var i = 0; i < firstDay; i++) {
            var blank = document.createElement('span');
            blank.className = 'p-2 text-transparent';
            blank.textContent = '.';
            calendarGrid.appendChild(blank);
        }
        for (var dayNumber = 1; dayNumber <= daysInMonth; dayNumber++) {
            var day = document.createElement('button');
            var isSelected = selectedDate.getFullYear() === year && selectedDate.getMonth() === month && selectedDate.getDate() === dayNumber;
            var dayOfWeek = new Date(year, month, dayNumber).getDay();
            var isWeekend = dayOfWeek === 0 || dayOfWeek === 6;
            day.type = 'button';
            day.disabled = isWeekend;
            day.title = isWeekend ? 'Weekend unavailable' : 'Select this date';
            day.className = isWeekend
                ? 'cal-day p-2 rounded text-text-muted opacity-30 cursor-not-allowed'
                : isSelected
                ? 'cal-day cal-selected p-2 rounded bg-primary-container text-surface-dark font-bold'
                : 'cal-day p-2 rounded hover:bg-surface-container transition-colors';
            day.textContent = dayNumber;
            if (!isWeekend) day.addEventListener('click', function () {
                selectedDate = new Date(year, month, Number(this.textContent), 12);
                selectedDateLabel.textContent = readableDate(selectedDate);
                renderCalendar();
            });
            calendarGrid.appendChild(day);
        }
        if (selectedDateLabel) selectedDateLabel.textContent = readableDate(selectedDate);
    }

    monthSelect.addEventListener('change', renderCalendar);
    yearSelect.addEventListener('change', renderCalendar);
    var previous = booking.querySelector('[aria-label="Previous month"]');
    var next = booking.querySelector('[aria-label="Next month"]');
    if (previous) previous.addEventListener('click', function () {
        var date = new Date(Number(yearSelect.value), Number(monthSelect.value) - 1, 1);
        monthSelect.value = date.getMonth();
        yearSelect.value = date.getFullYear();
        renderCalendar();
    });
    if (next) next.addEventListener('click', function () {
        var date = new Date(Number(yearSelect.value), Number(monthSelect.value) + 1, 1);
        monthSelect.value = date.getMonth();
        yearSelect.value = date.getFullYear();
        renderCalendar();
    });
    renderCalendar();
});
</script>
JS;
    $csrfToken = e(csrf_token());
    $bookingIntegrationScript = <<<JS
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('booking-form');
    if (!form) return;
    // Remove the source template's prototype submit handler before attaching the real backend flow.
    var cleanForm = form.cloneNode(true);
    form.parentNode.replaceChild(cleanForm, form);
    form = cleanForm;
    form.action = '/schedule-call';
    form.method = 'POST';
    var token = document.createElement('input');
    token.type = 'hidden'; token.name = '_token'; token.value = '{$csrfToken}'; form.prepend(token);
    var fields = { 'client-name': 'name', 'client-email': 'email', 'project-desc': 'description' };
    Object.keys(fields).forEach(function (id) { var field = document.getElementById(id); if (field) field.name = fields[id]; });
    var message = document.createElement('p');
    message.className = 'hidden pt-3 text-center text-sm'; form.appendChild(message);
    var submit = document.getElementById('book-submit-btn');
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        var monthSelect = form.closest('#booking-container').querySelector('select');
        var selects = form.closest('#booking-container').querySelectorAll('select');
        var timezone = selects[0] ? selects[0].value : 'Asia/Manila';
        var picker = form.closest('#booking-container').querySelectorAll('select');
        var month = picker[1] ? Number(picker[1].value) : new Date().getMonth();
        var year = picker[2] ? Number(picker[2].value) : new Date().getFullYear();
        var active = form.closest('#booking-container').querySelector('.cal-selected');
        var selectedDay = active ? Number(active.textContent.trim()) : new Date().getDate();
        var slot = form.closest('#booking-container').querySelector('.active-slot');
        var timeText = slot ? slot.textContent.trim() : '09:00 AM';
        var time = new Date('2000-01-01 ' + timeText);
        var scheduled = new Date(year, month, selectedDay, time.getHours(), time.getMinutes());
        var payload = new FormData(form);
        payload.set('timezone', timezone); payload.set('scheduled_at', scheduled.toISOString());
        submit.disabled = true; submit.textContent = 'SENDING...'; message.className = 'pt-3 text-center text-sm text-text-secondary'; message.textContent = 'Submitting your booking...';
        fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json' }, body: payload })
            .then(function (response) { return response.json().then(function (body) { if (!response.ok) throw new Error(body.message || 'Unable to schedule the call.'); return body; }); })
            .then(function (body) { message.className = 'pt-3 text-center text-sm text-primary-container'; message.textContent = body.meet_link ? 'Booked successfully. Your Google Meet link is in your email.' : body.message; form.reset(); })
            .catch(function (error) { message.className = 'pt-3 text-center text-sm text-red-300'; message.textContent = error.message; })
            .finally(function () { submit.disabled = false; submit.textContent = 'CONFIRM & SCHEDULE CALL'; });
    });
});
</script>
JS;
    $portfolio = str_replace('id="booking-form">', 'id="booking-form" action="/schedule-call" method="POST">', $portfolio);
    $portfolio = str_replace('</body>', $bookingScript . '</body>', $portfolio);
    $portfolio = str_replace('</body>', $bookingIntegrationScript . '</body>', $portfolio);
    $portfolio = str_replace(
        '[BOOKING_LINK] · Prototype booking calendar. Ready to connect to your preferred scheduling service.',
        'Secure booking request · Confirmation emails are sent after submission.',
        $portfolio,
    );

    echo $portfolio;
@endphp
