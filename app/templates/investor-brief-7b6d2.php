<?php
// Данные страницы инвестора хранятся отдельно от калькулятора главной страницы.
$d = S::$investor;
$intro = $d['intro'];
$project = $d['project'];
$economy = $d['economy'];
$costs = $d['costs'];
$solution = $d['solution'];
$contact = $d['contact'];
$phone = phone0();
$annualTotal = array_sum(array_column($economy['annualCosts'], 'amountRub'));
$millions = static function (float|int $value): string {
    $number = rtrim(rtrim(number_format(abs($value) / 1000000, 3, ',', ' '), '0'), ',');
    return ($value < 0 ? '−' : '') . $number;
};
$tons = static function (float $value): string {
    return rtrim(rtrim(number_format($value, 1, ',', ' '), '0'), ',');
};
$yearsWord = static fn(int $n): string => ($n % 10 === 1 && $n % 100 !== 11 ? 'год' : (($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14)) ? 'года' : 'лет'));
$area = (string)$economy['areaLabel'];
$areaSquareMeters = $area;
if (preg_match('~^\s*([\d\s,.]+)\s*га\s*$~u', $area, $areaMatch)) {
    $hectares = (float)str_replace([" ", "\u{00A0}", ','], ['', '', '.'], $areaMatch[1]);
    $areaSquareMeters = number_format($hectares * 10000, 0, ',', ' ') . ' м²';
}
$costCount = count($economy['annualCosts']);
$cropCount = count($economy['models']);
$cropWord = ($cropCount % 10 === 1 && $cropCount % 100 !== 11) ? 'культура' : ((in_array($cropCount % 10, [2, 3, 4], true) && ($cropCount % 100 < 12 || $cropCount % 100 > 14)) ? 'культуры' : 'культур');
$metrics = [
    '{area}' => $area,
    '{area_m2}' => $areaSquareMeters,
    '{trees}' => number_format((int)$economy['treesPerCrop'], 0, ',', ' '),
    '{capex}' => $millions((int)$economy['initialInvestmentRub']),
    '{opex}' => $millions($annualTotal),
    '{cost_items}' => $costCount . ' ' . ($costCount === 1 ? 'статье' : 'статьям'),
    '{crops}' => $cropCount . ' ' . $cropWord,
];
$dynamicText = static fn(string $text): string => strtr($text, $metrics);
$projectTitle = preg_replace('~\d[\d\s,.]*\s*(?:га|м²)~u', '{area}', $project['title'], 1);
$costsTitle = preg_replace('~\d[\d\s,.]*\s*млн\s*₽~u', '{opex} млн ₽', $costs['title'], 1);
$costsTitle = preg_replace('~по\s+(?:\d+|[а-яё]+)\s+стать(?:е|ям|и|ёй)~ui', 'по {cost_items}', $costsTitle, 1);
$factValue = static function (array $fact) use ($dynamicText): string {
    $value = (string)$fact['value'];
    $label = mb_strtolower((string)$fact['label']);
    if (preg_match('~\d[\d\s,.]*\s*м²~u', $value)) {
        $value = preg_replace('~\d[\d\s,.]*\s*м²~u', '{area_m2}', $value, 1);
    } elseif (str_contains($label, 'дерев') && preg_match('~\d(?:[\d\s,.]*\d)?~u', $value)) {
        $value = preg_replace('~\d(?:[\d\s,.]*\d)?~u', '{trees}', $value, 1);
    } elseif (str_contains($label, 'capex') || str_contains(mb_strtolower($value), 'капитальн')) {
        $value = preg_replace('~\d[\d\s,.]*\s*млн\s*₽~u', '{capex} млн ₽', $value, 1);
    } elseif (str_contains($label, 'opex') || str_contains(mb_strtolower($value), 'операционн')) {
        $value = preg_replace('~\d[\d\s,.]*\s*млн\s*₽~u', '{opex} млн ₽', $value, 1);
    } elseif (preg_match('~\d+\s+культур(?:а|ы)?~u', $value)) {
        $value = preg_replace('~\d+\s+культур(?:а|ы)?~u', '{crops}', $value, 1);
    }
    return $dynamicText($value);
};
?>
  <div class="container investor">
    <div class="investor__intro">
      <p class="eyebrow"><?= esc($intro['eyebrow']) ?></p>
      <h1><?= esc($intro['title']) ?></h1>
      <p class="investor__lead"><?= esc($intro['lead']) ?></p>
      <div class="investor__actions">
        <a class="btn btn--primary" href="#investor-scenarios"><?= esc($intro['actionLabel']) ?> <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a class="investor__phone" href="tel:<?= esc($phone['tel']) ?>"><?= esc($phone['display']) ?></a>
      </div>
    </div>

    <section class="investor__section" aria-labelledby="investor-scenarios">
      <div class="investor__heading">
        <p class="eyebrow"><?= esc($project['eyebrow']) ?></p>
        <h2 id="investor-scenarios"><?= esc($dynamicText($projectTitle)) ?></h2>
      </div>
      <div class="investor__facts">
<?php foreach ($project['facts'] as $fact): ?>
        <div><strong><?= esc($factValue($fact)) ?></strong><span><?= esc($fact['label']) ?></span></div>
<?php endforeach ?>
      </div>
<?php if ($project['note'] !== ''): ?>
      <p class="investor__section-note"><?= esc($project['note']) ?></p>
<?php endif ?>
    </section>

<?php foreach ($economy['models'] as $modelIndex => $model):
    $runningTotal = 0;
    $paybackYear = null;
    $years = $model['years'];
    $deduction = (int)$model['deductionPercent'] / 100;
    $weightKg = (int)$model['weightGrams'] / 1000;
    $weightLabel = $model['weightGrams'] >= 500 ? $tons($weightKg) . ' кг' : number_format((int)$model['weightGrams'], 0, ',', ' ') . ' г';
    $calculatedYears = [];
    foreach ($years as $index => $row) {
        $year = $index + 1;
        $fruitCount = (int)$row['fruitPerTree'];
        $grossTons = $fruitCount * (int)$economy['treesPerCrop'] * $weightKg / 1000;
        $accountedTons = $grossTons * (1 - $deduction);
        $revenue = $accountedTons * 1000 * (int)$model['priceRubPerKg'];
        $yearCosts = $annualTotal + ($year === 1 ? (int)$economy['initialInvestmentRub'] : 0) + (int)($row['extraCostRub'] ?? 0);
        $result = $revenue - $yearCosts;
        $runningTotal += $result;
        if ($paybackYear === null && $runningTotal >= 0) $paybackYear = $year;
        $calculatedYears[] = compact('year', 'fruitCount', 'grossTons', 'accountedTons', 'revenue', 'yearCosts', 'result', 'runningTotal');
    }
    $highlightRevenue = $calculatedYears[(int)$model['highlightYear'] - 1]['revenue'];
    $horizon = $paybackYear === null ? 'более ' . count($years) . ' ' . $yearsWord(count($years)) : $paybackYear . ' ' . $yearsWord($paybackYear);
    $modelNote = (string)($model['note'] ?? '');
    $paybackNote = $paybackYear === null
        ? 'По учтённым затратам окупаемость за ' . count($years) . ' ' . $yearsWord(count($years)) . ' не достигнута.'
        : 'По учтённым затратам окупаемость наступает в ' . $paybackYear . '-й год.';
    $modelNote = preg_replace('~Точка безубыточности на [^.]+\.~u', $paybackNote, $modelNote, 1);
?>
    <section class="investor__section investor__scenario" aria-labelledby="investor-crop-<?= $modelIndex + 1 ?>">
      <div class="investor__scenario-head">
        <div>
          <p class="eyebrow">Горизонт инвестирования · <?= $horizon ?></p>
          <h2 id="investor-crop-<?= $modelIndex + 1 ?>"><?= esc($model['name']) ?></h2>
        </div>
        <div class="investor__scenario-summary">
          <strong><?= $millions($highlightRevenue) ?> млн ₽</strong>
          <span>выручка в <?= (int)$model['highlightYear'] ?>-й год при цене <?= number_format((int)$model['priceRubPerKg'], 0, ',', ' ') ?> ₽/кг</span>
        </div>
      </div>
      <p class="investor__scenario-assumptions">Масса плода — <?= esc($weightLabel) ?> · Объём для расчёта выручки — <?= (100 - (int)$model['deductionPercent']) ?>% урожая</p>
      <div class="investor__table-wrap" role="region" aria-label="Расчёт по культуре <?= esc($model['name']) ?>" tabindex="0">
        <table class="investor__table">
          <caption>Расчёт: <?= esc($model['name']) ?>, <?= esc($economy['areaLabel']) ?></caption>
          <thead><tr>
<?php foreach (['year', 'fruit', 'harvest', 'accounted', 'revenue', 'costs', 'result', 'accumulated'] as $column): ?>
            <th scope="col"><?= esc($economy['tableLabels'][$column]) ?></th>
<?php endforeach ?>
          </tr></thead>
          <tbody>
<?php foreach ($calculatedYears as [
    'year' => $year,
    'fruitCount' => $fruitCount,
    'grossTons' => $grossTons,
    'accountedTons' => $accountedTons,
    'revenue' => $revenue,
    'yearCosts' => $yearCosts,
    'result' => $result,
    'runningTotal' => $runningTotal,
]): ?>
            <tr>
              <th scope="row"><?= $year ?></th>
              <td><?= number_format($fruitCount, 0, ',', ' ') ?></td>
              <td><?= $tons($grossTons) ?></td>
              <td><?= $tons($accountedTons) ?></td>
              <td><?= $millions($revenue) ?></td>
              <td><?= $millions($yearCosts) ?></td>
              <td class="<?= $result < 0 ? 'investor__negative' : 'investor__positive' ?>"><?= $millions($result) ?></td>
              <td class="<?= $runningTotal < 0 ? 'investor__negative' : 'investor__positive' ?>"><?= $millions($runningTotal) ?></td>
            </tr>
<?php endforeach ?>
          </tbody>
        </table>
      </div>
<?php if ($modelNote !== ''): ?>
      <p class="investor__table-note"><?= esc($modelNote) ?></p>
<?php endif ?>
    </section>
<?php endforeach ?>

    <section class="investor__section investor__section--split" aria-labelledby="investor-costs">
      <div class="investor__heading"><p class="eyebrow"><?= esc($costs['eyebrow']) ?></p><h2 id="investor-costs"><?= esc($dynamicText($costsTitle)) ?></h2></div>
      <div class="investor__copy">
        <ul class="investor__cost-list">
<?php foreach ($economy['annualCosts'] as $cost): ?>
          <li><span><?= esc($cost['label']) ?></span><strong><?= number_format((int)$cost['amountRub'] / 1000000, 2, ',', ' ') ?> млн ₽/год</strong></li>
<?php endforeach ?>
        </ul>
<?php if ($costs['description'] !== ''): ?>
        <p><?= esc($costs['description']) ?></p>
<?php endif ?>
<?php if ($costs['fine'] !== ''): ?>
        <p class="investor__fine"><?= esc($costs['fine']) ?></p>
<?php endif ?>
      </div>
    </section>

    <section class="investor__section" aria-labelledby="investor-solution">
      <div class="investor__heading"><p class="eyebrow"><?= esc($solution['eyebrow']) ?></p><h2 id="investor-solution"><?= esc($solution['title']) ?></h2></div>
<?php if ($solution['cards']): ?>
      <div class="investor__grid">
<?php foreach ($solution['cards'] as $index => $card): ?>
        <article><span><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span><h3><?= esc($card['title']) ?></h3><p><?= esc($card['text']) ?></p></article>
<?php endforeach ?>
      </div>
<?php endif ?>
<?php if ($solution['links']): ?>
      <ul class="investor__links">
<?php foreach ($solution['links'] as $link):
    $href = str_starts_with($link['href'], 'https://') ? $link['href'] : u($link['href']);
?>
        <li><a href="<?= esc($href) ?>"<?= !empty($link['newTab']) ? ' target="_blank" rel="noopener"' : '' ?>><?= esc($link['label']) ?> →</a></li>
<?php endforeach ?>
      </ul>
<?php endif ?>
    </section>

    <section class="investor__contact" aria-labelledby="investor-contact">
      <div><p class="eyebrow eyebrow--light"><?= esc($contact['eyebrow']) ?></p><h2 id="investor-contact"><?= esc($contact['title']) ?></h2><p><?= esc($contact['text']) ?></p></div>
      <a class="btn btn--accent" href="mailto:<?= esc(S::$company['email']) ?>?subject=<?= rawurlencode($contact['emailSubject']) ?>"><?= esc($contact['buttonLabel']) ?> <svg class="ic"><use href="#i-arrow"/></svg></a>
    </section>
  </div>
