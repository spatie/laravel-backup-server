<?php

use Illuminate\Support\Facades\Notification;
use Spatie\BackupServer\Models\Destination;
use Spatie\BackupServer\Models\Source;
use Spatie\BackupServer\Notifications\Notifications\UnhealthyDestinationFoundNotification;
use Spatie\BackupServer\Notifications\Notifications\UnhealthySourceFoundNotification;
use Spatie\BackupServer\Tasks\Monitor\HealthChecks\Source\MaximumAgeInDays;
use Spatie\BackupServer\Tests\Factories\BackupFactory;
use Spatie\BackupServer\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    Notification::fake();
});

it('will send no notifications when there are no sources or destinations', function () {
    $this->artisan('backup-server:monitor')->assertExitCode(0);

    Notification::assertNothingSent();
});

it('will send a notification if a destination is not reachable', function () {
    Destination::factory()->create([
        'disk_name' => 'non-existing-disk',
    ]);

    $this->artisan('backup-server:monitor')->assertExitCode(0);

    Notification::assertSentTo($this->configuredNotifiable(), UnhealthyDestinationFoundNotification::class);
});

it('includes the backup age warning in the notification mail', function (int $maximumAgeInDays, string $expectedMessage) {
    config()->set('backup-server.monitor.source_health_checks', [MaximumAgeInDays::class => $maximumAgeInDays]);
    config()->set('backup-server.monitor.destination_health_checks', []);

    $source = Source::factory()->create(['created_at' => now()->subMonth()]);

    (new BackupFactory)->completed()->source($source)->create([
        'created_at' => now()->subDays($maximumAgeInDays + 1),
    ]);

    $this->artisan('backup-server:monitor')->assertExitCode(0);

    Notification::assertSentTo($this->configuredNotifiable(), UnhealthySourceFoundNotification::class, function ($notification) use ($expectedMessage) {
        expect($notification->event->failureMessages)->toBe([$expectedMessage]);
        expect((string) $notification->toMail()->render())->toContain($expectedMessage);

        return true;
    });
})->with([
    'one day' => [1, 'Latest backup is older than 1 day'],
    'multiple days' => [2, 'Latest backup is older than 2 days'],
]);

it('will send if the source is not paused', function () {
    Source::factory()->create([
        'pause_notifications_until' => null,
        'created_at' => now()->subMonth(),
    ]);

    $this->artisan('backup-server:monitor')->assertExitCode(0);

    Notification::assertSentTo($this->configuredNotifiable(), UnhealthySourceFoundNotification::class);
});

it('will not sent if the source is paused', function () {
    Source::factory()->create([
        'pause_notifications_until' => now()->addHour(),
        'created_at' => now()->subMonth(),
    ]);

    $this->artisan('backup-server:monitor')->assertExitCode(0);

    Notification::assertNotSentTo($this->configuredNotifiable(), UnhealthySourceFoundNotification::class);
});

it('will sent if the source is not paused anymore', function () {
    Source::factory()->create([
        'pause_notifications_until' => now()->subMinute(),
        'created_at' => now()->subMonth(),
    ]);

    $this->artisan('backup-server:monitor')->assertExitCode(0);

    Notification::assertSentTo($this->configuredNotifiable(), UnhealthySourceFoundNotification::class);
});

it('will sent notifications not related to a paused source', function () {
    Destination::factory()->create([
        'disk_name' => 'non-existing-disk',
    ]);

    Source::factory()->create([
        'pause_notifications_until' => now()->addHour(),
        'created_at' => now()->subMonth(),
    ]);

    $this->artisan('backup-server:monitor')->assertExitCode(0);

    Notification::assertSentTo($this->configuredNotifiable(), UnhealthyDestinationFoundNotification::class);
    Notification::assertNotSentTo($this->configuredNotifiable(), UnhealthySourceFoundNotification::class);
});
