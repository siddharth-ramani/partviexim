<?php
// Shared, accessible icons: labels belong to the link or its visible text.
function site_icon(string $name): string {
    $paths = [
        'facebook'=>'M14 8h3V4h-3c-3 0-5 2-5 5v2H6v4h3v7h4v-7h3l1-4h-4V9c0-.7.3-1 1-1Z',
        'linkedin'=>'M6 8H2v14h4V8Zm.3-4.3A2.3 2.3 0 1 0 1.7 3.7a2.3 2.3 0 0 0 4.6 0ZM22 14c0-4.2-2.2-6.2-5.2-6.2-2.4 0-3.5 1.3-4.1 2.2V8H9v14h3.9v-7c0-1.8.3-3.6 2.6-3.6s2.4 2.1 2.4 3.7V22H22v-8Z',
        'instagram'=>'M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 3a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H7Zm5 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8Zm0 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm5-3a1 1 0 1 1 0 2 1 1 0 0 1 0-2Z',
    ];
    if(isset($paths[$name]))return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="'.$paths[$name].'"/></svg>';
    $line=match($name){
        'mail'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>',
        'download'=>'<path d="M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5"/>',
        'globe'=>'<circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18M5 7h14M5 17h14"/>',
        'leaf'=>'<path d="M20 3C9 2 3 7 5 14c2 7 15 7 15-11ZM4 21 16 8M9 15l1-5m3 2 5-1"/>',
        'building'=>'<path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-5h6v5M9 10h1m4 0h1m-6 3h1m4 0h1"/>',
        default=>'<path d="M7 3h7l4 4v14H6V3Zm7 0v5h4M9 12h6m-6 4h6"/>',
    };
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$line.'</svg>';
}
function site_social_links(string $class=''): void {
    echo '<div class="brand-socials '.e($class).'" aria-label="Social media">';
    foreach(['facebook'=>'Facebook','instagram'=>'Instagram','linkedin'=>'LinkedIn'] as $key=>$name){
        if(setting($key))echo '<a class="brand-social brand-social--'.$key.'" href="'.e(setting($key)).'" target="_blank" rel="noopener noreferrer" aria-label="'.$name.' (opens in a new tab)" title="'.$name.'">'.site_icon($key).'</a>';
    }
    echo '</div>';
}
function site_registration_icon(string $label): string {
    $label=strtolower($label);
    return site_icon(str_contains($label,'iec')?'globe':(str_contains($label,'fssai')?'leaf':(str_contains($label,'udyam')?'building':'document')));
}
function site_email_link(): string {
    return 'mailto:'.setting('email').'?subject='.rawurlencode(content_value('email_subject','site'));
}
