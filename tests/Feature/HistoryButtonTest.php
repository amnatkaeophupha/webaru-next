<?php

test('history provides accessible controls to open and close the full history', function () {
    $this->get(route('2026.about.history'))
        ->assertSuccessful()
        ->assertSee('อ่านประวัติฉบับเต็ม')
        ->assertSee('ย่อประวัติ')
        ->assertSee('aria-controls="history-full"', false);
});

test('history hero shows its introduction and founding date', function () {
    $this->get(route('2026.about.history'))
        ->assertSuccessful()
        ->assertSee('UNIVERSITY HISTORY')
        ->assertSee('จากโรงเรียนฝึกหัดครูเมืองกรุงเก่า')
        ->assertSee('ก่อตั้ง ๑ กรกฎาคม พ.ศ. ๒๔๔๘');
});
