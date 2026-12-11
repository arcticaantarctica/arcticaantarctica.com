<?php
// Events overview state, also retained when browsing individual events.
$eventViews = ['grid' => 'Grid', 'list' => 'List', 'table' => 'Table'];
$eventView = $_GET['view'] ?? 'grid';
if (!is_string($eventView) || !isset($eventViews[$eventView])) {
    http_response_code(400);
    exit('Invalid Events view.');
}

$periods = ['all' => 'All', 'upcoming' => 'Upcoming', 'previous' => 'Previous'];
$period = $_GET['period'] ?? 'all';
if (!is_string($period) || !isset($periods[$period])) $period = 'all';
$today = (new DateTimeImmutable('today', new DateTimeZone('Europe/Oslo')))->format('Y-m-d');
$groups = ['upcoming' => [], 'previous' => []];
foreach ($siteContent['events'] as $entry) {
    $date = $entry['date'];
    $groups[$date >= $today ? 'upcoming' : 'previous'][] = $entry;
}
usort($groups['upcoming'], static fn ($a, $b) => $a['date'] <=> $b['date']);
$visibleEvents = $period === 'all' ? array_merge($groups['upcoming'], $groups['previous']) : $groups[$period];
$nextEventView = match ($eventView) {
    'grid' => 'list',
    'list' => 'table',
    default => 'grid',
};

function eventsUrl(string $view, string $period, ?string $date = null): string
{
    $parameters = $date === null ? [] : ['a' => $date];
    if ($view !== 'grid') $parameters['view'] = $view;
    if ($period !== 'all') $parameters['period'] = $period;
    return ($date === null ? '/events' : '/event') . ($parameters ? '?' . http_build_query($parameters) : '');
}
