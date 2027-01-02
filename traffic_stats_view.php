<?php
// Host statistics remain outside the document root; publish only aggregates.
require_once __DIR__ . '/traffic_stats_data.php';
$trafficMonths = readWebsiteTrafficStats(dirname(__DIR__) . '/tmp/awstats/ssl', $trafficSiteDomain);
$trafficLatest = $trafficMonths[0] ?? null;
$trafficHasSplit = count(array_filter($trafficMonths, static fn($month) => isset($month['split']))) > 0;
$trafficHasStandalone = in_array('standalone', array_column($trafficMonths, 'split'), true);
$trafficMetrics = ['unique' => 'Visitors', 'visits' => 'Visits', 'pages' => 'Pages'];
$trafficHelp = [
  'unique' => 'Estimated unique visitors during the month, based on IP addresses.',
  'visits' => 'Number of sessions during the month. A returning visitor may create another visit.',
  'pages' => 'Number of page views during the month, including repeated views.',
  'month' => 'Month covered by the AWStats report.',
];
$trafficMaxima = [];
foreach ($trafficMetrics as $key => $label) {
  $trafficMaxima[$key] = $trafficMonths ? max(1, ...array_column($trafficMonths, $key)) : 1;
}
function trafficStatsMonthLabel(array $report): string {
  return date('M Y', strtotime($report['month'] . '-01')) . (['archive' => '*', 'current' => '+', 'standalone' => '†'][$report['split'] ?? ''] ?? '');
}
function trafficStatsEscape(string $text): string {
  return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<div id="traffic-stats" class="standard full-width">
  <?php if ($trafficLatest): ?>
    <section class="stats-module stats-frame" aria-labelledby="stats-summary-title">
      <h2 id="stats-summary-title" class="colored stats-heading"><?= trafficStatsMonthLabel($trafficLatest) ?><?= $trafficLatest['month'] === gmdate('Y-m') ? ' (so far)' : '' ?></h2>
      <div class="stats-summary">
        <?php foreach ($trafficMetrics as $key => $label): ?>
          <div class="stats-value" tabindex="0" title="<?= trafficStatsEscape($trafficHelp[$key]) ?>"><span><?= $label ?></span><strong><?= number_format($trafficLatest[$key]) ?></strong></div>
        <?php endforeach; ?>
      </div>
      <p class="stats-caption">Updated <?= trafficStatsEscape($trafficLatest['updated']) ?> (server time)</p>
    </section>
    <section class="stats-module" aria-labelledby="stats-monthly-title">
      <h2 id="stats-monthly-title" class="colored stats-heading">Monthly history</h2>
      <div class="stats-scroll no-swipe">
        <table id="traffic-stats-table" class="scrollable-table" aria-label="Monthly website traffic">
          <thead><tr>
            <th scope="col" class="stats-col-month" data-column-fill tabindex="0" title="<?= trafficStatsEscape($trafficHelp['month']) ?>">Month</th>
            <?php foreach ($trafficMetrics as $key => $label): ?>
              <th scope="col" class="stats-col-value" tabindex="0" title="<?= trafficStatsEscape($trafficHelp[$key]) ?>"><?= $label ?></th>
            <?php endforeach; ?>
          </tr></thead>
          <tbody>
            <?php foreach ($trafficMonths as $month): ?>
              <tr>
                <td><?= trafficStatsMonthLabel($month) ?></td>
                <?php foreach ($trafficMetrics as $key => $label): ?>
                  <td class="stats-number-cell" title="<?= trafficStatsEscape($trafficHelp[$key]) ?>"><span><?= number_format($month[$key]) ?></span><span class="stats-bar" aria-hidden="true" style="--stats-bar-width:<?= round($month[$key] / $trafficMaxima[$key] * 100, 2) ?>%"></span></td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  <?php else: ?>
    <section class="stats-module stats-frame">
      <h2 class="colored stats-heading">Monthly history</h2>
      <p class="stats-caption">Statistics are not available right now.</p>
    </section>
  <?php endif; ?>
  <div class="stats-caption stats-frame stats-explanation">
    HTTPS traffic estimates from AWStats. Automated traffic and testing may affect counts. No additional tracking or personal visitor data. Includes available archived and current hosting reports.
    <?php if ($trafficHasSplit): ?>
      * Archived report. + Current report.<?php if ($trafficHasStandalone): ?> † Standalone report.<?php endif; ?> Separate reports for a migration month are shown without combining their counts because visitors may overlap.
    <?php endif; ?>
  </div>
</div>
