<?php
require_once __DIR__ . '/functions.php';
$siteContent = loadSiteContent();
require __DIR__ . '/events-view.php';
$date = $_GET['a'] ?? '';
$eventIndex = is_string($date) ? array_search($date, array_column($siteContent['events'], 'date'), true) : false;
if ($eventIndex === false) {
    http_response_code(404);
    exit('Event not found.');
}

$event = $siteContent['events'][$eventIndex];
$navigationIndex = array_search($date, array_column($visibleEvents, 'date'), true);
if ($navigationIndex === false) {
    $eventYear = '';
    $visibleEvents = $siteContent['events'];
    $navigationIndex = $eventIndex;
}
$eventCount = count($visibleEvents);
$previousEvent = $visibleEvents[($navigationIndex + 1) % $eventCount];
$nextEvent = $visibleEvents[($navigationIndex - 1 + $eventCount) % $eventCount];
$pagePath = 'event';
$pageName = $event['name'];
require __DIR__ . '/content.php';
