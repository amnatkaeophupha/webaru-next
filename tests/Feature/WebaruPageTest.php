<?php

use Dom\HTMLDocument;
use Illuminate\Support\Facades\Vite;

test('the WebARU home page renders the responsive hero carousel', function () {
    $response = $this->get(route('2026.home'));

    $response
        ->assertSuccessful()
        ->assertSee('มหาวิทยาลัยแห่งเมืองมรดกโลก')
        ->assertSee('aria-label="แสดงสไลด์ก่อนหน้า"', false)
        ->assertSee('aria-label="แสดงสไลด์ถัดไป"', false)
        ->assertSee(':aria-pressed="userPaused.toString()"', false);

    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
    $images = $document->querySelectorAll('#home [aria-roledescription="slide"] img');

    $controls = $document->querySelector('[aria-label="ควบคุมสไลด์"]');
    expect($controls->querySelector('[role="status"]')->parentElement->getAttribute('class'))->toBe('hidden')
        ->and($controls->querySelectorAll('div.hidden button[aria-label^="ไปยังสไลด์ที่"]')->length)->toBe(3);

    expect($images->length)->toBe(3)
        ->and($images[0]->getAttribute('src'))->toBe(asset('images/webaru_2026/hero/slide-01-desktop.webp'))
        ->and($images[0]->getAttribute('fetchpriority'))->toBe('high')
        ->and($images[0]->getAttribute('class'))->toContain('md:object-cover')
        ->and($images[1]->getAttribute('src'))->toBe(asset('images/webaru_2026/hero/ARU-RUN-2027.webp'))
        ->and($images[1]->getAttribute('class'))->toContain('md:object-cover')
        ->and($images[1]->getAttribute('loading'))->toBe('lazy')
        ->and($images[2]->getAttribute('src'))->toBe(asset('images/webaru_2026/hero/KKR-NCST-13.webp'))
        ->and($images[2]->getAttribute('loading'))->toBe('lazy')
        ->and($images[2]->getAttribute('alt'))->toContain('ครั้งที่ 13')
        ->and($document->querySelector('#home source'))->toBeNull()
        ->and($document->querySelectorAll('#home button[aria-controls="hero-lightbox"]')->length)->toBe(1)
        ->and($document->querySelectorAll('#home dialog#hero-lightbox')->length)->toBe(1)
        ->and($document->querySelectorAll('#hero-lightbox button[aria-label^="เลือกภาพที่"]')->length)->toBe($images->length)
        ->and($document->querySelector('#hero-lightbox button[autofocus]')->getAttribute('aria-label'))->toBe('ปิดภาพขยาย');

    foreach ($images as $index => $image) {
        $number = $index + 1;
        expect($image->parentElement->getAttribute('aria-label'))->toBe("สไลด์ที่ {$number} จาก 3");
    }
});

test('the home page keeps an accessible heading and services without the mobile introduction', function () {
    $response = $this->get(route('2026.home'))->assertSuccessful();
    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');

    expect($document->querySelectorAll('h1')->length)->toBe(1)
        ->and($document->querySelector('main > h1.sr-only')->textContent)->toBe('มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
        ->and($document->querySelector('#home')->textContent)->toContain('UMIS')->not->toContain('สร้างคนดี มีปัญญา', 'สมัครเรียนออนไลน์')
        ->and($document->querySelector('#admission a[href*="admissiononline.aru.ac.th"]')->textContent)->toContain('สมัครเรียนออนไลน์');
});

test('a single hero slide displays without playback controls', function () {
    $html = view('webaru_2026.sections.carousel', [
        'slides' => [['image' => 'ARU-RUN-2027.webp', 'alt' => 'ARU RUN 2027']],
        'quickServices' => [],
    ])->render();

    expect($html)->toContain('ARU-RUN-2027.webp', 'id="hero-lightbox"', 'ปิดภาพขยาย')
        ->not->toContain('แสดงสไลด์ก่อนหน้า', 'แสดงสไลด์ถัดไป', 'togglePlay()', 'goTo(', 'ภาพถัดไป', 'ภาพก่อนหน้า');
});

test('the hero controller offers slide selection and playback for multiple banners', function (int $total) {
    $html = view('webaru_2026.sections.carousel', [
        'slides' => array_fill(0, $total, ['image' => 'ARU-RUN-2027.webp', 'alt' => 'ARU RUN 2027']),
        'quickServices' => [],
    ])->render();

    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
    $controls = $document->querySelector('[aria-label="ควบคุมสไลด์"]');

    $panel = $controls->querySelector('[role="status"]')->parentElement;

    foreach (['ก่อนหน้า' => 'md:left-4', 'ถัดไป' => 'md:right-4'] as $label => $position) {
        $arrow = $controls->querySelector('button[aria-label="แสดงสไลด์'.$label.'"]');
        expect($arrow->parentElement->isSameNode($controls))->toBeTrue()
            ->and($arrow->getAttribute('class'))->toContain($position, 'absolute', 'top-1/2', '-translate-y-1/2', 'size-11')
            ->and($arrow->querySelector('svg')->getAttribute('class'))->toContain('size-[30px]', 'bg-black/20', 'md:bg-black/25');
    }

    $indicator = $controls->querySelector('button[aria-label="ไปยังสไลด์ที่ 1"]');
    expect($indicator->parentElement->getAttribute('class'))->toContain('hidden min-[480px]:flex')
        ->and($indicator->getAttribute(':class'))->toContain('max-md:hidden', 'isIndicatorVisible(0, 5)', 'md:max-lg:hidden', 'isIndicatorVisible(0, 10)');

    expect($controls->getAttribute('class'))->toBe('contents')
        ->and($panel->getAttribute('class'))->toContain('md:bottom-[8px]', 'md:bg-black/10', 'md:backdrop-blur-[4px]')
        ->and($panel->querySelectorAll('button')->length)->toBe($total + 1)
        ->and($controls->querySelectorAll('button')->length)->toBe($total + 3)
        ->and($controls->querySelectorAll('button[aria-label^="ไปยังสไลด์ที่"]')->length)->toBe($total)
        ->and($controls->querySelectorAll('button.h-11.w-7 span[class~="size-1.5"].rounded-full.transition-colors')->length)->toBe($total)
        ->and($controls->querySelectorAll('button svg')->length)->toBe(3)
        ->and(trim($controls->querySelector('[role="status"]')->textContent))->toEndWith((string) $total);
})->with([2, 6, 10]);

test('the WebARU home page renders the reference footer structure', function () {
    $response = $this->get(route('2026.home'));

    $response
        ->assertSuccessful()
        ->assertSee('id="contact"', false)
        ->assertSee('images/webaru_2026/logo/aru-wordmark.png', false)
        ->assertSee('images/webaru_2026/footer/footer-thai-pattern.svg', false)
        ->assertSee('รู้จัก ARU')
        ->assertSee('บริการสำคัญ')
        ->assertSee('ติดต่อและเยี่ยมชม')
        ->assertSee('aria-label="ช่องทางสังคมออนไลน์"', false)
        ->assertSee('href="#home"', false);
});

test('the WebARU footer formats a supplied visitor count', function () {
    $footer = view('webaru_2026.partials.footer', [
        'visitorCount' => 1_234_567,
    ])->render();

    expect($footer)->toContain('1,234,567');
});

test('the root and WebARU pages load independent Vite entries', function () {
    $this->get('/')
        ->assertSuccessful()
        ->assertSee(Vite::asset('resources/css/app.css'), false)
        ->assertSee(Vite::asset('resources/js/app.js'), false)
        ->assertDontSee(Vite::asset('resources/css/webaru_2026.css'), false)
        ->assertDontSee(Vite::asset('resources/js/webaru_2026.js'), false);

    $this->get(route('2026.home'))
        ->assertSuccessful()
        ->assertSee(Vite::asset('resources/css/webaru_2026.css'), false)
        ->assertSee(Vite::asset('resources/js/webaru_2026.js'), false)
        ->assertDontSee(Vite::asset('resources/css/app.css'), false)
        ->assertDontSee(Vite::asset('resources/js/app.js'), false);
});

test('the Hero carousel JavaScript supports pause states and lifecycle cleanup', function () {
    $script = file_get_contents(resource_path('js/webaru_2026.js'));

    expect($script)
        ->toContain("window.matchMedia('(prefers-reduced-motion: reduce)')")
        ->toContain("document.addEventListener('visibilitychange'")
        ->toContain('pauseForHover()')
        ->toContain('pauseForFocus()')
        ->toContain('togglePlay()')
        ->toContain('destroy()');
});
test('the Hero artwork uses the expected dimensions and file budgets', function () {
    foreach (['slide-01-desktop.webp', 'ARU-RUN-2027.webp', 'KKR-NCST-13.webp'] as $filename) {
        $path = public_path('images/webaru_2026/hero/'.$filename);
        [$width, $height] = getimagesize($path);

        expect($path)
            ->toBeFile()
            ->and($width)->toBe(1920)
            ->and($height)->toBe(720)
            ->and(filesize($path))->toBeLessThan(400 * 1024);
    }
});

test('WebARU navigation preserves the three menu levels and external links', function () {
    $response = $this->get(route('2026.home'))->assertSuccessful();
    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
    $menu = $document->querySelector('nav#mobile-navigation');

    expect($menu->firstElementChild->childElementCount)->toBe(7)
        ->and($menu->querySelector('a[aria-current="page"]')->getAttribute('href'))->toBe(route('2026.home'))
        ->and($menu->querySelectorAll('a')->length)->toBe(61)
        ->and($menu->querySelectorAll('a[target="_blank"][rel="noopener noreferrer"]')->length)->toBe(56)
        ->and(trim($menu->querySelector('ul ul ul a[href="https://www.aru.ac.th/edu"]')->textContent))->toBe('คณะครุศาสตร์');

    foreach ($menu->querySelectorAll('button[aria-controls]') as $button) {
        expect($menu->querySelectorAll('#'.$button->getAttribute('aria-controls'))->length)->toBe(1);
    }
});

test('university history opens in the same tab and highlights its navigation link', function () {
    $url = route('2026.about.history');
    $response = $this->get($url)->assertSuccessful()
        ->assertSee('ประวัติมหาวิทยาลัยฉบับเต็ม');
    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
    $link = $document->querySelector('#mobile-navigation a[aria-current="page"]');
    $events = $document->querySelectorAll('.history-timeline .history-date-pill');

    expect($link->getAttribute('href'))->toBe($url)
        ->and($link->hasAttribute('target'))->toBeFalse()
        ->and($events->length)->toBe(4)
        ->and(trim($events->item(0)->textContent))->toBe('พ.ศ. ๒๔๔๘')
        ->and(trim($events->item(1)->textContent))->toBe('พ.ศ. ๒๕๓๕')
        ->and(trim($events->item(2)->textContent))->toBe('พ.ศ. ๒๕๓๘')
        ->and(trim($events->item(3)->textContent))->toBe('พ.ศ. ๒๕๔๒–๒๕๔๗');
});

test('university video page displays its title and embedded video', function () {
    $this->get(route('2026.about.videointro'))
        ->assertSuccessful()
        ->assertSee('วีดิทัศน์แนะนำมหาวิทยาลัย')
        ->assertSee('มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
        ->assertSee('https://www.youtube.com/embed/2qlrjaGQqyY', false);
});

test('university strategic page displays all identity sections and opens in the same tab', function () {
    $url = route('2026.about.strategic');
    $response = $this->get($url)->assertSuccessful()
        ->assertSee('ปรัชญา พันธกิจ วิสัยทัศน์')
        ->assertSee('Digital and Smart University')
        ->assertSee('LOCAL WISDOM')
        ->assertSee('strategic-hero-people.png');

    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
    $link = $document->querySelector('#mobile-navigation a[aria-current="page"]');

    expect($link->getAttribute('href'))->toBe($url)
        ->and($link->hasAttribute('target'))->toBeFalse()
        ->and($document->querySelectorAll('.st-mission-card')->length)->toBe(5)
        ->and($document->querySelectorAll('.st-value')->length)->toBe(5)
        ->and($document->querySelectorAll('.st-laws-body li')->length)->toBe(8)
        ->and($document->querySelectorAll('.aru-strategic details')->length)->toBe(0)
        ->and($document->querySelectorAll('.st-mission-card p')->length)->toBe(5)
        ->and($document->querySelectorAll('.st-culture-item p')->length)->toBe(4);
});

it('renders the shared breadcrumb inside each about hero', function (string $slug, string $title) {
    $response = $this->get(route('2026.about.'.$slug))->assertSuccessful();
    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
    $trail = $document->querySelector('section[class$="-hero"] > nav.aru-about-trail');

    expect($document->querySelectorAll('nav.aru-about-trail')->length)->toBe(1)
        ->and($trail->querySelector('a')->getAttribute('href'))->toBe(route('2026.home'))
        ->and($trail->querySelector('a svg'))->not->toBeNull()
        ->and($trail->querySelectorAll('li')->length)->toBe(3)
        ->and(trim($trail->querySelector('[aria-current="page"]')->textContent))->toBe('›'.$title);
})->with([
    ['history', 'ประวัติมหาวิทยาลัย'],
    ['videointro', 'วีดิทัศน์แนะนำมหาวิทยาลัย'],
    ['symbol', 'สัญลักษณ์ของมหาวิทยาลัย'],
    ['strategic', 'ปรัชญา พันธกิจ วิสัยทัศน์'],
]);

test('history strategic and symbol headings share the same responsive font size', function () {
    $history = $this->get(route('2026.about.history'))->assertSuccessful()->getContent();
    $strategic = $this->get(route('2026.about.strategic'))->assertSuccessful()->getContent();
    $symbol = $this->get(route('2026.about.symbol'))->assertSuccessful()->getContent();

    expect($history)->toMatch('/\.aru-history h1\s*\{[^}]*font-size:\s*clamp\(1\.5rem,\s*2\.8vw,\s*2\.5rem\)/')
        ->and($history)->not->toMatch('/\.aru-history \.history-hero h1\s*\{[^}]*font-size:/')
        ->and($strategic)->toMatch('/\.aru-strategic h1\s*\{\s*font-size:\s*clamp\(1\.5rem,\s*2\.8vw,\s*2\.5rem\)/')
        ->and($symbol)->toMatch('/\.aru-symbol h1\s*\{[^}]*font-size:\s*clamp\(1\.5rem,\s*2\.8vw,\s*2\.5rem\)/')
        ->and(preg_match_all('/\.aru-strategic h1\s*\{[^}]*font-size:/', $strategic))->toBe(1);
});
