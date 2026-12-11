<?php
// Иллюстративные сценарии на 1 га из расчёта заказчика. Не смешивать с ценами калькулятора.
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
        'replanting' => [],
    ],
    [
        'id' => 'papaya', 'name' => 'Папайя', 'weight' => '0,9 кг', 'weightKg' => 0.9,
        'price' => 1200, 'deduction' => 0.20,
        'fruitPerTree' => [20, 25, 25, 20, 25, 25],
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
      <p class="eyebrow">Для инвесторов и заказчиков</p>
      <h1>Тепличный комплекс: концепция и расчёт на 1 га</h1>
      <p class="investor__lead">Два предварительных сценария выращивания — лимон и папайя — по данным заказчика. Ниже показаны исходные допущения, выручка и денежный результат по годам, чтобы обсуждать проект на конкретных цифрах.</p>
      <div class="investor__actions">
        <a class="btn btn--primary" href="#investor-scenarios">Смотреть расчёт <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a class="investor__phone" href="tel:<?= esc($phone['tel']) ?>"><?= esc($phone['display']) ?></a>
      </div>
      <p class="investor__caution">Это иллюстрация по исходной таблице, а не прогноз чистой прибыли или гарантированной окупаемости. Часть расходов в таблице не заполнена; перед инвестиционным решением модель нужно дополнить и проверить.</p>
    </div>

    <section class="investor__section" aria-labelledby="investor-scenarios">
      <div class="investor__heading">
        <p class="eyebrow">Исходные условия</p>
        <h2 id="investor-scenarios">Что заложено в оба сценария</h2>
      </div>
      <div class="investor__facts">
        <div><strong>1 га</strong><span>площадь расчёта</span></div>
        <div><strong>2 000</strong><span>деревьев в каждом сценарии</span></div>
        <div><strong>25 млн ₽</strong><span>строительство теплицы и посадка деревьев в первый год</span></div>
        <div><strong>1,52 млн ₽</strong><span>перечисленные ежегодные расходы</span></div>
      </div>
      <p class="investor__section-note">Все суммы ниже — в млн ₽. Расчёт одинаково применяет четыре статьи ежегодных расходов к лимону и папайе; урожайность и цена продажи различаются.</p>
    </section>

<?php foreach ($models as $model):
    $runningTotal = 0;
?>
    <section class="investor__section investor__scenario" aria-labelledby="investor-<?= esc($model['id']) ?>">
      <div class="investor__scenario-head">
        <div>
          <p class="eyebrow">Сценарий · <?= count($model['fruitPerTree']) ?> лет</p>
          <h2 id="investor-<?= esc($model['id']) ?>"><?= esc($model['name']) ?></h2>
        </div>
        <p>Масса плода — <?= esc($model['weight']) ?> · Цена продажи — <?= number_format($model['price'], 0, ',', ' ') ?> ₽/кг · Вычет из урожая по формулам — <?= (int)($model['deduction'] * 100) ?>%</p>
      </div>
      <div class="investor__table-wrap" role="region" aria-label="Расчёт по культуре <?= esc($model['name']) ?>" tabindex="0">
        <table class="investor__table">
          <caption>Расчёт: <?= esc($model['name']) ?>, 1 га</caption>
          <thead><tr>
            <th scope="col">Год</th>
            <th scope="col">Плодов на дерево</th>
            <th scope="col">Урожай, т</th>
            <th scope="col">После вычета, т</th>
            <th scope="col">Выручка</th>
            <th scope="col">Учтённые затраты</th>
            <th scope="col">Результат года</th>
            <th scope="col">Накопленно</th>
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
      <p class="investor__table-note"><?= $model['id'] === 'papaya' ? 'В 4-м году учтена замена деревьев за 2,8 млн ₽ сверх ежегодных расходов.' : 'В 1-м году учтены 25 млн ₽ на строительство и посадку; далее — перечисленные ежегодные расходы.' ?></p>
    </section>
<?php endforeach ?>

    <section class="investor__section investor__section--split" aria-labelledby="investor-method">
      <div class="investor__heading"><p class="eyebrow">Методика</p><h2 id="investor-method">Как читать результаты</h2></div>
      <div class="investor__copy">
        <p>Урожай рассчитан как число плодов на дерево × 2 000 деревьев × масса плода. В формулах исходного файла из урожая вычитается 10% для лимона или 20% для папайи. Полученный объём умножается на указанную цену за килограмм.</p>
        <p>«Результат года» — выручка за вычетом только перечисленных в файле расходов, а в первый год также затрат на строительство и посадку. «Накопленно» — сумма этих годовых результатов. Это не бухгалтерская прибыль и не свободный денежный поток.</p>
        <p class="investor__fine">Для лимона подпись в исходной таблице говорит о ФОТ 7%, но формула уменьшает объём урожая на 10%. На этой странице воспроизведена формула. Способ учёта оплаты труда требуется уточнить.</p>
        <p class="investor__fine">В первом году лимона в исходном файле указано 10 000 плодов всего, хотя 50 плодов × 2 000 деревьев дают 100 000. Урожай 10 т на странице рассчитан по количеству плодов на дерево и массе плода; итоговые денежные строки совпадают с файлом.</p>
      </div>
    </section>

    <section class="investor__section investor__section--split" aria-labelledby="investor-costs">
      <div class="investor__heading"><p class="eyebrow">Состав расходов</p><h2 id="investor-costs">Что учтено — и что предстоит добавить</h2></div>
      <div class="investor__copy">
        <ul class="investor__cost-list">
<?php foreach ($annualCosts as $label => $amount): ?>
          <li><span><?= esc($label) ?></span><strong><?= number_format($amount / 1000000, 2, ',', ' ') ?> млн ₽/год</strong></li>
<?php endforeach ?>
        </ul>
        <p>В исходном файле есть графы для налогов и страховых взносов, страхования имущества и урожая, сертификации органической продукции, но суммы в них не указаны. Отдельных денежных строк для персонала, логистики и сбыта также нет.</p>
        <p>Урожайность, цена продажи, состав теплицы и расходы зависят от участка, региона и рынка. Для проекта нужны уточнённая смета, расчёт операционных затрат и проверка каналов сбыта. Олива упомянута в файле, но её числовой сценарий пока не заполнен.</p>
        <p class="investor__fine">Источник: предварительный расчёт заказчика для страницы инвесторов. Цифры приведены без индексации цен и без внешней проверки рыночных допущений.</p>
      </div>
    </section>

    <section class="investor__section investor__section--split" aria-labelledby="investor-solution">
      <div class="investor__heading"><p class="eyebrow">Технология</p><h2 id="investor-solution">Что входит в проработку комплекса</h2></div>
      <div class="investor__copy">
        <p>Площадь и компоновку модулей, инженерные системы и состав роботизации подбирают под культуру и условия участка. Конструкцию рассчитывают с учётом местных снеговых и ветровых нагрузок. Объём поставки, монтажа и сопровождения фиксируется в индивидуальном предложении.</p>
        <ul class="investor__links">
          <li><a href="<?= u('index.html#teplicy') ?>">Системы теплицы →</a></li>
          <li><a href="<?= u('roboty.html') ?>">Роботы и программы →</a></li>
          <li><a href="<?= u('docs/sertifikat-robotizirovannogo-teplichnogo-kompleksa.pdf') ?>" target="_blank" rel="noopener">Сертификат комплекса и приложение (PDF) →</a></li>
        </ul>
      </div>
    </section>

    <section class="investor__contact" aria-labelledby="investor-contact">
      <div><p class="eyebrow eyebrow--light">Обсудить проект</p><h2 id="investor-contact">Подготовим расчёт под ваш участок</h2><p>Укажите регион, культуру, площадь и планируемый канал сбыта. Уточним комплектацию, смету и допущения финансовой модели.</p></div>
      <a class="btn btn--accent" href="mailto:<?= esc(S::$company['email']) ?>?subject=<?= rawurlencode('Расчёт тепличного комплекса Mittrobot') ?>">Написать о проекте <svg class="ic"><use href="#i-arrow"/></svg></a>
    </section>
  </div>
