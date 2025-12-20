<?php

use App\Domain\Todo\ValueObjects\UpdatedAt;
use Carbon\Carbon;

test('CarbonインスタンスからUpdatedAtを作成できる', function () {
    $carbon = Carbon::parse('2024-01-01 12:00:00');
    $updatedAt = UpdatedAt::fromCarbon($carbon);

    expect($updatedAt->value)->toEqual($carbon);
});

test('now()メソッドで現在日時からUpdatedAtを作成できる', function () {
    $before = Carbon::now();
    $updatedAt = UpdatedAt::now();
    $after = Carbon::now();

    expect($updatedAt->value->timestamp)
        ->toBeGreaterThanOrEqual($before->timestamp)
        ->toBeLessThanOrEqual($after->timestamp);
});

test('同じ値を持つ2つのUpdatedAtインスタンスは等しい', function () {
    $carbon = Carbon::parse('2024-01-01 12:00:00');
    $updatedAt1 = UpdatedAt::fromCarbon($carbon);
    $updatedAt2 = UpdatedAt::fromCarbon($carbon);

    expect($updatedAt1)->toEqual($updatedAt2);
    expect($updatedAt1->equals($updatedAt2))->toBeTrue();
});

test('異なる値を持つ2つのUpdatedAtインスタンスは等しくない', function () {
    $carbon1 = Carbon::parse('2024-01-01 12:00:00');
    $carbon2 = Carbon::parse('2024-01-01 13:00:00');
    $updatedAt1 = UpdatedAt::fromCarbon($carbon1);
    $updatedAt2 = UpdatedAt::fromCarbon($carbon2);

    expect($updatedAt1)->not->toEqual($updatedAt2);
    expect($updatedAt1->equals($updatedAt2))->toBeFalse();
});

test('UpdatedAtは文字列に変換できる（タイムゾーン情報を含む）', function () {
    $carbon = Carbon::parse('2024-01-01 12:00:00');
    $updatedAt = UpdatedAt::fromCarbon($carbon);

    expect((string) $updatedAt)->toBe($carbon->toIso8601String());
});
