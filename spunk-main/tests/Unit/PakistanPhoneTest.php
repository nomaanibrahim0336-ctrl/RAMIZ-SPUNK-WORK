<?php

use App\Support\PakistanPhone;

test('normalizes eleven digit numbers starting with 03', function () {
    expect(PakistanPhone::normalize('03001234567'))->toBe('+923001234567');
    expect(PakistanPhone::normalize('0300 123 4567'))->toBe('+923001234567');
});

test('normalizes numbers already using country code', function () {
    expect(PakistanPhone::normalize('+923001234567'))->toBe('+923001234567');
    expect(PakistanPhone::normalize('923001234567'))->toBe('+923001234567');
});

test('normalizes ten digit numbers starting with 3', function () {
    expect(PakistanPhone::normalize('3001234567'))->toBe('+923001234567');
});

test('rejects invalid pakistani phone numbers', function () {
    expect(PakistanPhone::normalize('04001234567'))->toBeNull();
    expect(PakistanPhone::normalize('0300123456'))->toBeNull();
    expect(PakistanPhone::normalize('030012345678'))->toBeNull();
    expect(PakistanPhone::normalize(''))->toBeNull();
});
