<?php

test('history provides accessible controls to open and close the full history', function () {
    $this->get(route('2026.about.history'))
        ->assertSuccessful()
        ->assertSee('อ่านประวัติฉบับเต็ม')
        ->assertSee('ย่อประวัติ')
        ->assertSee('aria-controls="history-full"', false);
});
