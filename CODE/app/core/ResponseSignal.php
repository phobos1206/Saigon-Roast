<?php

/** Thrown instead of exit() while running tests, so a test can inspect the response. */
class ResponseSignal extends Exception
{
    public $kind;    // 'redirect' | 'json' | 'abort'
    public $payload; // URL, array or message

    public function __construct(string $kind, $payload, int $status = 200)
    {
        parent::__construct($kind, $status);
        $this->kind    = $kind;
        $this->payload = $payload;
    }
}
