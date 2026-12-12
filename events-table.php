<?php
$eventColumns = [
    'photo' => ['Photo', ''],
    'date' => ['Date', 'date-dmy'],
    'name' => ['Event', 'text'],
    'venue' => ['Venue', 'text'],
    'location' => ['Location', 'text'],
];
?>
<div class="table-scroll events-table-scroll" role="region" aria-label="Events table" tabindex="0">
  <table class="events-table sortable resizable-columns" id="events-table">
    <thead>
      <tr>
        <?php foreach ($eventColumns as $key => [$label, $sortType]): ?>
          <th scope="col" data-column-key="<?php echo $key; ?>"<?php if ($sortType === ''): ?> class="sorttable_nosort events-photo-column" data-table-photo-column title="<?php echo $label; ?>" aria-label="<?php echo $label; ?>"<?php else: ?> data-sort-type="<?php echo $sortType; ?>"<?php endif; ?><?php if ($key === 'date'): ?> data-sort-default="desc"<?php endif; ?>><?php if ($sortType !== ''): ?><button type="button"><?php echo $label; ?></button><?php endif; ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($visibleEvents as $entry): ?>
        <?php $entryUrl = escapeHtml(eventsUrl($eventView, $period, $entry['date'])); ?>
        <tr>
          <td class="events-photo-column" data-table-photo>
            <a href="<?php echo $entryUrl; ?>" aria-label="<?php echo escapeHtml('Open ' . $entry['name']); ?>">
              <?php if (isset($entry['photo'])): ?>
                <img src="<?php echo escapeHtml($entry['photo']['src']); ?>" alt="" width="16" height="16" loading="lazy">
              <?php else: ?>
                <svg class="icons" aria-hidden="true"><use href="/icons.svg#calendar"></use></svg>
              <?php endif; ?>
            </a>
          </td>
          <td><time datetime="<?php echo escapeHtml($entry['date']); ?>"><?php echo escapeHtml((new DateTimeImmutable($entry['date']))->format('d-m-Y')); ?></time></td>
          <td><a href="<?php echo $entryUrl; ?>"><?php echo escapeHtml($entry['name']); ?></a></td>
          <td><?php if (isset($entry['venue_url'])): ?><a href="<?php echo escapeHtml($entry['venue_url']); ?>"><?php endif; ?><?php echo escapeHtml($entry['venue']); ?><?php if (isset($entry['venue_url'])): ?> <svg class="external-link-icon" aria-hidden="true" focusable="false"><use href="/icons.svg#external"></use></svg></a><?php endif; ?></td>
          <td><?php echo escapeHtml($entry['location']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
