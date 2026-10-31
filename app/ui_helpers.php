<?php
/** Small, offline presentation helpers. Icons contain no user-provided markup. */
function ui_icon(string $name): string {
    $paths = [
        'archive' => '<path d="M3 3h18v5H3zM5 8v13h14V8M9 12h6"/>',
        'restore' => '<path d="M3 10a9 9 0 1 1 1 9M3 4v6h6M12 7v5l3 2"/>',
        'section-tenders' => '<path d="m14 3 7 7-3 3-7-7zM9 8l7 7-3 3-7-7zM11 15l-7 7M3 21l2 2M14 21h8"/>',
        'section-customers' => '<path d="M4 21V3h12v18M16 9h4v12M2 21h20M8 7h4M8 11h4M8 15h4M9 21v-3h2v3"/>',
        'section-executors' => '<circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
        'section-contracts' => '<path d="M14 2H5v20h14V7zM14 2v6h5M8 12h8M8 16h5"/>',
        'section-commercial_offers' => '<path d="m22 2-7 20-4-9L2 9 22 2ZM11 13 22 2"/>',
        'section-bank_guarantees' => '<path d="m12 2 9 4v6c0 5-9 10-9 10S3 17 3 12V6zM8 12l3 3 5-6"/>',
        'forward' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'people' => '<circle cx="9" cy="7" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3M16 4a3 3 0 0 1 0 6M21 21v-3a6 6 0 0 0-3-5"/>',
        'view' => '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'edit' => '<path d="m16 3 5 5M4 20l4-1L21 6a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/>',
        'delete' => '<path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/>',
        'toggle' => '<path d="M12 2v9M5 5a9 9 0 1 0 14 0"/>',
        'back' => '<path d="m10 5-7 7 7 7M3 12h18"/>',
        'print' => '<path d="M6 9V3h12v6M6 17H3V9h18v8h-3M6 14h12v7H6z"/><path d="M17 12h1"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'download' => '<path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
    ];
    if (!isset($paths[$name])) return '';
    return '<svg class="ui-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
}

/** Content-based cache key survives reproducible archives with fixed timestamps. */
function ui_asset_version(string $file): string {
    static $versions = [];
    if (!array_key_exists($file, $versions)) {
        $versions[$file] = is_file($file) ? substr(hash_file('sha256', $file), 0, 16) : '1';
    }
    return $versions[$file];
}

function ui_employee_status_class(string $status): string {
    return match (trim($status)) {
        'Работает' => 'status-active',
        'Не работает' => 'status-inactive',
        default => 'status-default',
    };
}
