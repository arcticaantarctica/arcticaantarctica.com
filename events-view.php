<?php
// Events overview state, also retained when browsing individual events.
$eventViews = ['grid' => 'Grid', 'details' => 'Details', 'table' => 'Table'];
$eventView = $_GET['view'] ?? 'grid';
if (!is_string($eventView) || !isset($eventViews[$eventView])) $eventView = 'grid';

$eventYears = array_values(array_unique(array_map(static fn ($entry) => substr($entry['date'], 0, 4), $siteContent['events'])));
rsort($eventYears, SORT_STRING);
$eventYear = $_GET['year'] ?? '';
if (!in_array($eventYear, $eventYears, true)) $eventYear = '';
$visibleEvents = array_values(array_filter(
    $siteContent['events'],
    static fn ($entry) => $eventYear === '' || str_starts_with($entry['date'], $eventYear . '-')
));
$nextEventView = match ($eventView) {
    'grid' => 'details',
    'details' => 'table',
    default => 'grid',
};

function eventsUrl(string $view, string $year, ?string $date = null): string
{
    $parameters = $date === null ? [] : ['a' => $date];
    if ($view !== 'grid') $parameters['view'] = $view;
    if ($year !== '') $parameters['year'] = $year;
    return ($date === null ? '/events' : '/event') . ($parameters ? '?' . http_build_query($parameters) : '');
}
