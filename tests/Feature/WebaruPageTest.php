<?php

use Dom\HTMLDocument;
use Illuminate\Support\Facades\Vite;

test('the WebARU home page renders the responsive hero carousel', function () {
    $response = $this->get(route('2026.home'));

    $response
        ->assertSuccessful()
        ->assertSee('มหาวิทยาลัยแห่งเมืองมรดกโลก')
        ->assertSee('slide-01-desktop.webp', false)
        ->assertSee('slide-01-mobile.webp', false)
        ->assertSee('slide-02-desktop.webp', false)
        ->assertSee('slide-02-mobile.webp', false)
        ->assertSee('fetchpriority="high"', false)
        ->assertSee('loading="lazy"', false)
        ->assertSee('aria-label="แสดงสไลด์ก่อนหน้า"', false)
        ->assertSee('aria-label="แสดงสไลด์ถัดไป"', false)
        ->assertSee(':aria-pressed="userPaused.toString()"', false);
});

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
    $artwork = [
        'slide-01-desktop.webp' => ['width' => 1920, 'height' => 720, 'max_kilobytes' => 400],
        'slide-02-desktop.webp' => ['width' => 1920, 'height' => 720, 'max_kilobytes' => 400],
        'slide-01-mobile.webp' => ['width' => 768, 'height' => 1024, 'max_kilobytes' => 180],
        'slide-02-mobile.webp' => ['width' => 768, 'height' => 1024, 'max_kilobytes' => 180],
    ];

    foreach ($artwork as $filename => $expected) {
        $path = public_path('images/webaru_2026/hero/'.$filename);
        [$width, $height] = getimagesize($path);

        expect($path)
            ->toBeFile()
            ->and($width)->toBe($expected['width'])
            ->and($height)->toBe($expected['height'])
            ->and(filesize($path))->toBeLessThan($expected['max_kilobytes'] * 1024);
    }
});

test('WebARU navigation preserves the three menu levels and external links', function () {
    $response = $this->get(route('2026.home'))->assertSuccessful();
    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
    $menu = $document->querySelector('nav#mobile-navigation');

    expect($menu->firstElementChild->childElementCount)->toBe(7)
        ->and($menu->querySelector('a[aria-current="page"]')->getAttribute('href'))->toBe(route('2026.home'))
        ->and($menu->querySelectorAll('a')->length)->toBe(61)
        ->and($menu->querySelectorAll('a[target="_blank"][rel="noopener noreferrer"]')->length)->toBe(60)
        ->and(trim($menu->querySelector('ul ul ul a[href="https://www.aru.ac.th/edu"]')->textContent))->toBe('คณะครุศาสตร์');

    foreach ($menu->querySelectorAll('button[aria-controls]') as $button) {
        expect($menu->querySelectorAll('#'.$button->getAttribute('aria-controls'))->length)->toBe(1);
    }
});
