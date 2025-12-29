<?php

use App\Models\KnowledgeEntry;
use App\Models\KnowledgeSuggestion;
use App\Services\KnowledgeApiService;
use App\Services\KnowledgeEntryService;

it('approves a suggestion and creates a published entry', function (): void {
    $suggestion = KnowledgeSuggestion::factory()->create([
        'source' => 'Manual',
    ]);

    $service = app(KnowledgeEntryService::class);

    $entry = $service->approveSuggestion($suggestion, [
        'title' => $suggestion->title,
        'answer' => $suggestion->answer,
        'source' => $suggestion->source,
    ], 1);

    expect($entry)->toBeInstanceOf(KnowledgeEntry::class);
    expect(KnowledgeEntry::query()->where('title', $suggestion->title)->exists())->toBeTrue();
    expect(KnowledgeEntry::query()->where('is_published', true)->count())->toBe(1);
    expect(KnowledgeSuggestion::query()->count())->toBe(0);
});

it('rejects a suggestion by deleting it', function (): void {
    $suggestion = KnowledgeSuggestion::factory()->create();

    $service = app(KnowledgeEntryService::class);

    $result = $service->rejectSuggestion($suggestion, 1);

    expect($result)->toBeTrue();
    expect(KnowledgeSuggestion::query()->count())->toBe(0);
});

it('rejects all pending suggestions', function (): void {
    KnowledgeSuggestion::factory()->count(3)->create();

    $service = app(KnowledgeEntryService::class);

    $deleted = $service->rejectAllPendingSuggestions();

    expect($deleted)->toBe(3);
    expect(KnowledgeSuggestion::query()->count())->toBe(0);
});

it('stores suggestion via API service with default manual source', function (): void {
    $apiService = app(KnowledgeApiService::class);

    $suggestion = $apiService->storeSuggestion([
        'title' => 'API Title',
        'answer' => 'API Answer',
    ]);

    expect($suggestion)->toBeInstanceOf(KnowledgeSuggestion::class);
    expect($suggestion->source)->toBe('Manual');
});
