<?php
// Экономика комплекса на 1 га. Параметры не смешивать с ценами калькулятора.
$phone = phone0();
$annualCosts = [
    'Электроэнергия' => 600000,
    'Техническое обслуживание' => 350000,
    'Расходные материалы и мелкий ремонт' => 250000,
    'Биопрепараты и энтомофаги' => 320000,
];
$annualTotal = array_sum($annualCosts);
$initialInvestment = 25000000;
$models = [
    [
        'id' => 'lemon', 'name' => 'Лимон', 'weight' => '100 г', 'weightKg' => 0.1,
        'price' => 450, 'deduction' => 0.10,
        'fruitPerTree' => [50, 125, 220, 350, 600],
        'highlightYear' => 3,
        'replanting' => [],
    ],
    [
        'id' => 'papaya', 'name' => 'Папайя', 'weight' => '0,9 кг', 'weightKg' => 0.9,
        'price' => 1200, 'deduction' => 0.20,
        'fruitPerTree' => [20, 25, 25, 20, 25, 25],
        'highlightYear' => 1,
        'replanting' => [4 => 2800000],
    ],
];
$millions = static function (float|int $value): string {
    $number = rtrim(rtrim(number_format(abs($value) / 1000000, 3, ',', ' '), '0'), ',');
    return ($value < 0 ? '−' : '') . $number;
};
$tons = static function (float $value): string {
    return rtrim(rtrim(number_format($value, 1, ',', ' '), '0'), ',');
};
?>
  <div class="container investor">
    <div class="investor__intro">
      <p class="eyebrow">Инвестиционный проект · 1 га</p>
      <h1>Тепличный комплекс для лимона и папайи</h1>
      <p class="investor__lead">Модульная теплица с управляемым микроклиматом и роботизированным уходом. На этой странице — параметры комплекса, вложения и экономика выращивания двух культур по годам.</p>
      <div class="investor__actions">
        <a class="btn btn--primary" href="#investor-scenarios">Смотреть экономику <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a class="investor__phone" href="tel:<?= esc($phone['tel']) ?>"><?= esc($phone['display']) ?></a>
      </div>
    </div>

    <section class="investor__section" aria-labelledby="investor-scenarios">
      <div class="investor__heading">
        <p class="eyebrow">Параметры проекта</p>
        <h2 id="investor-scenarios">Комплекс на 1 га в цифрах</h2>
      </div>
      <div class="investor__facts">
        <div><strong>1 га</strong><span>площадь тепличного комплекса</span></div>
        <div><strong>2 000</strong><span>деревьев для каждой культуры</span></div>
        <div><strong>25 млн ₽</strong><span>строительство теплицы и посадка деревьев</span></div>
        <div><strong>2 культуры</strong><span>лимон и папайя в отдельных финансовых моделях</span></div>
      </div>
      <p class="investor__section-note">В таблицах ниже — плановый урожай, выручка, учтённые затраты и денежный результат по годам. Денежные показатели приведены в млн ₽.</p>
    </section>

<?php foreach ($models as $model):
    $runningTotal = 0;
    $highlightFruitCount = $model['fruitPerTree'][$model['highlightYear'] - 1];
    $highlightRevenue = $highlightFruitCount * 2000 * $model['weightKg'] * (1 - $model['deduction']) * $model['price'];
?>
    <section class="investor__section investor__scenario" aria-labelledby="investor-<?= esc($model['id']) ?>">
      <div class="investor__scenario-head">
        <div>
          <p class="eyebrow">Экономика выращивания · <?= count($model['fruitPerTree']) ?> лет</p>
          <h2 id="investor-<?= esc($model['id']) ?>"><?= esc($model['name']) ?></h2>
        </div>
        <div class="investor__scenario-summary">
          <strong><?= $millions($highlightRevenue) ?> млн ₽</strong>
          <span>выручка в <?= $model['highlightYear'] ?>-й год при цене <?= number_format($model['price'], 0, ',', ' ') ?> ₽/кг</span>
        </div>
      </div>
      <p class="investor__scenario-assumptions">Масса плода — <?= esc($model['weight']) ?> · Объём для расчёта выручки — <?= (int)((1 - $model['deduction']) * 100) ?>% урожая</p>
      <div class="investor__table-wrap" role="region" aria-label="Расчёт по культуре <?= esc($model['name']) ?>" tabindex="0">
        <table class="investor__table">
          <caption>Расчёт: <?= esc($model['name']) ?>, 1 га</caption>
          <thead><tr>
            <th scope="col">Год</th>
            <th scope="col">Плодов на дерево</th>
            <th scope="col">Урожай, т</th>
            <th scope="col">Для расчёта выручки, т</th>
            <th scope="col">Выручка</th>
            <th scope="col">Учтённые затраты</th>
            <th scope="col">Денежный результат</th>
            <th scope="col">Накопленный результат</th>
          </tr></thead>
          <tbody>
<?php foreach ($model['fruitPerTree'] as $index => $fruitCount):
    $year = $index + 1;
    $grossTons = $fruitCount * 2000 * $model['weightKg'] / 1000;
    $accountedTons = $grossTons * (1 - $model['deduction']);
    $revenue = $accountedTons * 1000 * $model['price'];
    $costs = $annualTotal + ($year === 1 ? $initialInvestment : 0) + ($model['replanting'][$year] ?? 0);
    $result = $revenue - $costs;
    $runningTotal += $result;
?>
            <tr>
              <th scope="row"><?= $year ?></th>
              <td><?= number_format($fruitCount, 0, ',', ' ') ?></td>
              <td><?= $tons($grossTons) ?></td>
              <td><?= $tons($accountedTons) ?></td>
              <td><?= $millions($revenue) ?></td>
              <td><?= $millions($costs) ?></td>
              <td class="<?= $result < 0 ? 'investor__negative' : 'investor__positive' ?>"><?= $millions($result) ?></td>
              <td class="<?= $runningTotal < 0 ? 'investor__negative' : 'investor__positive' ?>"><?= $millions($runningTotal) ?></td>
            </tr>
<?php endforeach ?>
          </tbody>
        </table>
      </div>
      <p class="investor__table-note"><?= $model['id'] === 'papaya' ? 'В 4-м году предусмотрена замена деревьев за 2,8 млн ₽.' : 'В 1-м году учтены затраты на строительство и посадку деревьев — 25 млн ₽.' ?></p>
    </section>
<?php endforeach ?>

    <section class="investor__section investor__section--split" aria-labelledby="investor-costs">
      <div class="investor__heading"><p class="eyebrow">Операционные расходы</p><h2 id="investor-costs">1,52 млн ₽ в год по четырём статьям</h2></div>
      <div class="investor__copy">
        <ul class="investor__cost-list">
<?php foreach ($annualCosts as $label => $amount): ?>
          <li><span><?= esc($label) ?></span><strong><?= number_format($amount / 1000000, 2, ',', ' ') ?> млн ₽/год</strong></li>
<?php endforeach ?>
        </ul>
        <p>Денежный результат в таблицах — выручка за вычетом этих четырёх расходов, вложений в строительство и посадку, а для папайи в 4-м году — замены деревьев. Накопленный результат суммирует показатели за прошедшие годы.</p>
        <p class="investor__fine">В показателе не учтены налоги, страхование, сертификация, оплата труда, логистика и сбыт. Их стоимость определяется для конкретного проекта и рынка продаж.</p>
      </div>
    </section>

    <section class="investor__section" aria-labelledby="investor-solution">
      <div class="investor__heading"><p class="eyebrow">Решение Mittrobot</p><h2 id="investor-solution">Теплица, инженерия и роботизация в одном проекте</h2></div>
      <div class="investor__grid">
        <article><span>01</span><h3>Модульная конструкция</h3><p>Площадь набирается из блоков: от 500 м² до 1 га и больше. Каркас рассчитывается под снеговые и ветровые нагрузки региона.</p></article>
        <article><span>02</span><h3>Управляемый микроклимат</h3><p>Вентиляция, полив, отопление и автоматика объединяются в систему под выбранную культуру и условия участка.</p></article>
        <article><span>03</span><h3>Роботизированный уход</h3><p>Размещение рядов, инженерных систем и маршрутов робота прорабатывается вместе с конструкцией теплицы.</p></article>
      </div>
      <ul class="investor__links">
        <li><a href="<?= u('index.html#teplicy') ?>">Системы теплицы →</a></li>
        <li><a href="<?= u('roboty.html') ?>">Роботы и программы →</a></li>
        <li><a href="<?= u('docs/sertifikat-robotizirovannogo-teplichnogo-kompleksa.pdf') ?>" target="_blank" rel="noopener">Сертификат комплекса и приложение (PDF) →</a></li>
      </ul>
    </section>

    <section class="investor__contact" aria-labelledby="investor-contact">
      <div><p class="eyebrow eyebrow--light">Следующий шаг</p><h2 id="investor-contact">Обсудим ваш тепличный комплекс</h2><p>Расскажите о регионе, участке, культуре и планируемой площади. Подготовим состав комплекса, смету и экономическую модель под ваши условия.</p></div>
      <a class="btn btn--accent" href="mailto:<?= esc(S::$company['email']) ?>?subject=<?= rawurlencode('Инвестиционный проект тепличного комплекса Mittrobot') ?>">Обсудить проект <svg class="ic"><use href="#i-arrow"/></svg></a>
    </section>
  </div>
