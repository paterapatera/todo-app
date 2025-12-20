<?php

use App\Domain\Todo\ValueObjects\CreatedAt;
use Carbon\Carbon;

test('CarbonインスタンスからCreatedAtを作成できる', function () {
    $carbon = Carbon::parse('2024-01-01 12:00:00');
    $createdAt = CreatedAt::fromCarbon($carbon);

    expect($createdAt->value)->toEqual($carbon);
});

test('now()メソッドで現在日時からCreatedAtを作成できる', function () {
    $before = Carbon::now();
    $createdAt = CreatedAt::now();
    $after = Carbon::now();

    expect($createdAt->value->timestamp)
        ->toBeGreaterThanOrEqual($before->timestamp)
        ->toBeLessThanOrEqual($after->timestamp);
});

test('同じ値を持つ2つのCreatedAtインスタンスは等しい', function () {
    $carbon = Carbon::parse('2024-01-01 12:00:00');
    $createdAt1 = CreatedAt::fromCarbon($carbon);
    $createdAt2 = CreatedAt::fromCarbon($carbon);

    expect($createdAt1)->toEqual($createdAt2);
    expect($createdAt1->equals($createdAt2))->toBeTrue();
});

test('異なる値を持つ2つのCreatedAtインスタンスは等しくない', function () {
    $carbon1 = Carbon::parse('2024-01-01 12:00:00');
    $carbon2 = Carbon::parse('2024-01-01 13:00:00');
    $createdAt1 = CreatedAt::fromCarbon($carbon1);
    $createdAt2 = CreatedAt::fromCarbon($carbon2);

    expect($createdAt1)->not->toEqual($createdAt2);
    expect($createdAt1->equals($createdAt2))->toBeFalse();
});

test('CreatedAtは文字列に変換できる（タイムゾーン情報を含む）', function () {
    $carbon = Carbon::parse('2024-01-01 12:00:00');
    $createdAt = CreatedAt::fromCarbon($carbon);

    expect((string) $createdAt)->toBe($carbon->toIso8601String());
});
