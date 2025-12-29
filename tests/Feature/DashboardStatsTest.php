<?php

use App\Models\KnowledgeEntry;
use App\Models\User;
use Illuminate\Support\Carbon;

it('shows dashboard stats with knowledge sources and api logs', function (): void {
    $user = User::factory()->create([
        'username' => 'super1',
        'role' => 'Superadmin',
        'email_verified_at' => now(),
    ]);

    KnowledgeEntry::create([
        'title' => 'Manual Entry',
        'answer' => 'Manual content',
        'source' => 'Manual',
        'is_published' => true,
    ]);

    KnowledgeEntry::create([
        'title' => 'API Entry',
        'answer' => 'API content',
        'source' => 'api',
        'is_published' => true,
    ]);

    $date = Carbon::now()->format('Y-m-d');
    $logPath = storage_path("logs/api-dashboard-{$date}.log");
    file_put_contents($logPath, json_encode(['method' => 'GET']).PHP_EOL.json_encode(['method' => 'POST']).PHP_EOL);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();
    $response->assertViewHas('knowledgeSources');
    $response->assertViewHas('apiRequests');

    if (file_exists($logPath)) {
        unlink($logPath);
    }
});
