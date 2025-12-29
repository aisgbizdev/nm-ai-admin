<?php

use App\Models\KnowledgeEntry;
use App\Models\User;
use App\Services\KnowledgeEntryService;

it('creates, updates, and toggles a knowledge entry', function (): void {
    $service = app(KnowledgeEntryService::class);

    $entry = $service->createEntry([
        'title' => 'Initial Title',
        'answer' => 'Initial answer',
        'source' => 'Manual',
    ], 1);

    expect($entry)->toBeInstanceOf(KnowledgeEntry::class);
    expect($entry->is_published)->toBeTrue();

    $updated = $service->updateEntry($entry, [
        'title' => 'Updated Title',
        'answer' => 'Updated answer',
        'source' => 'api',
        'is_published' => false,
    ], 1);

    expect($updated->title)->toBe('Updated Title');
    expect($updated->is_published)->toBeFalse();

    $toggled = $service->toggleActive($updated, 1);

    expect($toggled->is_published)->toBeTrue();
});

it('forbids non-admin roles from accessing knowledge index', function (): void {
    $user = User::factory()->create([
        'username' => 'user1',
        'role' => 'User',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($user)
        ->get(route('knowledge.index'))
        ->assertForbidden();
});

it('allows admin role to access knowledge index', function (): void {
    $user = User::factory()->create([
        'username' => 'admin1',
        'role' => 'Admin',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($user)
        ->get(route('knowledge.index'))
        ->assertOk();
});
