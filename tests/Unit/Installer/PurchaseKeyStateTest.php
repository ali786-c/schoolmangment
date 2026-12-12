<?php

use App\Services\Installer\PurchaseKeyState;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

uses(TestCase::class);

function purchaseKeyPath(): string
{
    return storage_path('app/purchase_key.json');
}

afterEach(function () {
    File::delete(purchaseKeyPath());
});

it('reports invalid when no purchase key file exists', function () {
    File::delete(purchaseKeyPath());

    expect(PurchaseKeyState::isValid())->toBeFalse()
        ->and(PurchaseKeyState::data())->toBeNull()
        ->and(purchase_code_is_valid())->toBeFalse();
});

it('reports valid once a purchase key has been recorded', function () {
    File::ensureDirectoryExists(dirname(purchaseKeyPath()));
    File::put(purchaseKeyPath(), json_encode([
        'purchase_key' => 'abc-123',
        'username' => 'tester',
        'validated_at' => now()->toDateTimeString(),
        'domain' => 'example.test',
    ]));

    expect(PurchaseKeyState::isValid())->toBeTrue()
        ->and(PurchaseKeyState::data()['purchase_key'])->toBe('abc-123')
        ->and(purchase_code_is_valid())->toBeTrue();
});

it('treats a malformed purchase key file as invalid rather than throwing', function () {
    File::ensureDirectoryExists(dirname(purchaseKeyPath()));
    File::put(purchaseKeyPath(), 'not valid json');

    expect(PurchaseKeyState::isValid())->toBeFalse()
        ->and(purchase_code_is_valid())->toBeFalse();
});
