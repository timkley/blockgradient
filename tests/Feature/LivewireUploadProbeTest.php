<?php

use Illuminate\Support\Facades\Exceptions;
use Livewire\Mechanisms\HandleRequests\HandleRequests;

it('does not report file upload probes against components without uploads', function () {
    Exceptions::fake();

    $this->postJson(app(HandleRequests::class)->getUpdateUri(), [
        'components' => [
            [
                'snapshot' => homepageSnapshot(),
                'updates' => [],
                'calls' => [
                    ['path' => '', 'method' => '_startUpload', 'params' => ['photo', [], false]],
                ],
            ],
        ],
    ], ['X-Livewire' => 'true'])->assertServerError();

    Exceptions::assertNothingReported();
});

function homepageSnapshot(): string
{
    preg_match('/wire:snapshot="([^"]+)"/', test()->get('/')->getContent(), $matches);

    return html_entity_decode($matches[1]);
}
