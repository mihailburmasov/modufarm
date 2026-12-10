<?php
// Информация для инвестора. Показатели экономики добавляются после согласования модели с клиентом.
$phone = phone0();
?>
  <div class="container investor">
    <div class="investor__intro">
      <p class="eyebrow">Материалы для инвестора</p>
      <h1>Роботизированный тепличный комплекс для выращивания лимонов</h1>
      <p class="investor__lead">Проект объединяет модульную теплицу, управляемый микроклимат и роботизированный уход за деревьями. На этой странице — состав решения и пример планировки из предварительного технического описания проекта. Параметры конкретной площадки и инвестиционная модель согласуются отдельно.</p>
      <div class="investor__actions">
        <a class="btn btn--primary" href="mailto:<?= esc(S::$company['email']) ?>?subject=<?= rawurlencode('Инвестиционный проект Mittrobot') ?>">Запросить материалы <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a class="investor__phone" href="tel:<?= esc($phone['tel']) ?>"><?= esc($phone['display']) ?></a>
      </div>
    </div>

    <section class="investor__section" aria-labelledby="investor-model">
      <div class="investor__heading"><p class="eyebrow">Концепция</p><h2 id="investor-model">Как устроен комплекс</h2></div>
      <div class="investor__grid">
        <article><span>01</span><h3>Модульная теплица</h3><p>В техническом описании рассмотрен вариант площадью 1 га: десять блоков по 10 × 100 м без внутренних перегородок между блоками. Конструкция и набор систем уточняются под участок и климат региона.</p></article>
        <article><span>02</span><h3>Управление средой</h3><p>Датчики и автоматика собирают данные о температуре, влажности, освещённости и состоянии почвы. Вентиляция, затенение, полив, туманообразование, досветка и отопление подбираются под культуру.</p></article>
        <article><span>03</span><h3>Роботизированный уход</h3><p>Концепция предусматривает перемещение робота между рядами, наблюдение за растениями и выполнение агротехнических операций. Состав оборудования, доступные функции и этап внедрения фиксируются в проекте.</p></article>
      </div>
    </section>

    <section class="investor__section investor__section--split" aria-labelledby="investor-state">
      <div class="investor__heading"><p class="eyebrow">Основание</p><h2 id="investor-state">Что можно изучить сейчас</h2></div>
      <div class="investor__copy"><p>На основном сайте опубликованы описание тепличного комплекса, систем и роботизированного ухода. Также доступны документы, относящиеся к продукции и системе менеджмента качества.</p>
        <ul class="investor__links">
          <li><a href="<?= u('index.html#teplicy') ?>">Системы теплицы →</a></li>
          <li><a href="<?= u('roboty.html') ?>">Роботы и программы →</a></li>
          <li><a href="<?= u('docs/sertifikat-robotizirovannogo-teplichnogo-kompleksa.pdf') ?>" target="_blank" rel="noopener">Сертификат комплекса и приложение (PDF) →</a></li>
        </ul>
      </div>
    </section>

    <section class="investor__section investor__section--split" aria-labelledby="investor-economics">
      <div class="investor__heading"><p class="eyebrow">Экономика проекта</p><h2 id="investor-economics">Расчёт под конкретную площадку</h2></div>
      <div class="investor__copy"><p>В предварительном техническом описании приведён сценарий лимонария площадью 1 га с расчётной оптовой ценой 450 ₽ за килограмм. Оценка валового сбора и выручки по этому сценарию:</p>
        <div class="investor__table-wrap"><table class="investor__table"><thead><tr><th>Год</th><th>Валовый сбор</th><th>Расчётная выручка</th></tr></thead><tbody><tr><td>2-й</td><td>7–10 т</td><td>3,15–4,5 млн ₽</td></tr><tr><td>3-й</td><td>30–40 т</td><td>13,5–18 млн ₽</td></tr><tr><td>4-й и далее</td><td>50–100 т</td><td>22,5–45 млн ₽</td></tr></tbody></table></div>
        <p>Это исходные допущения для обсуждения, а не утверждённый бизнес-план. Для расчёта окупаемости нужны подтверждённые данные об участке, комплектации, смете, графике финансирования, каналах продаж и операционных расходах.</p><p class="investor__fine">Урожайность, цена реализации и доходность не гарантируются.</p></div>
    </section>

    <section class="investor__contact" aria-labelledby="investor-contact">
      <div><p class="eyebrow eyebrow--light">Обсудить участие</p><h2 id="investor-contact">Запросите расчёт и формат сотрудничества</h2><p>Укажите интересующую площадку, масштаб проекта и удобный способ связи. Ответим на вопросы и согласуем состав материалов для рассмотрения.</p></div>
      <a class="btn btn--accent" href="mailto:<?= esc(S::$company['email']) ?>?subject=<?= rawurlencode('Инвестиционный проект Mittrobot') ?>">Написать о проекте <svg class="ic"><use href="#i-arrow"/></svg></a>
    </section>
  </div>
