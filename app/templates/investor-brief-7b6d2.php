<?php
// Универсальный материал для инвесторов и заказчиков из разных регионов.
$phone = phone0();
?>
  <div class="container investor">
    <div class="investor__intro">
      <p class="eyebrow">Для инвесторов и заказчиков</p>
      <h1>Тепличный комплекс под вашу культуру и регион</h1>
      <p class="investor__lead">Mittrobot объединяет модульную теплицу, управление микроклиматом и роботизированный уход. Комплектацию, площадь, этапы реализации и условия сотрудничества обсуждаем под конкретный проект. Эта страница помогает оценить подход и начать разговор.</p>
      <p class="investor__status">Проект готовится к первому коммерческому внедрению. Построенных теплиц и фотографий готовых объектов пока нет: первый комплекс планируется реализовать под заказчика.</p>
      <div class="investor__actions">
        <a class="btn btn--primary" href="mailto:<?= esc(S::$company['email']) ?>?subject=<?= rawurlencode('Проект тепличного комплекса Mittrobot') ?>">Обсудить проект <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a class="investor__phone" href="tel:<?= esc($phone['tel']) ?>"><?= esc($phone['display']) ?></a>
      </div>
    </div>

    <section class="investor__section" aria-labelledby="investor-model">
      <div class="investor__heading"><p class="eyebrow">Концепция</p><h2 id="investor-model">Как устроен комплекс</h2></div>
      <div class="investor__grid">
        <article><span>01</span><h3>Модульная теплица</h3><p>Площадь и компоновку блоков определяем по задаче. Конструкцию рассчитываем с учётом участка, снеговых и ветровых нагрузок в регионе.</p></article>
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
      <div class="investor__heading"><p class="eyebrow">Индивидуальное предложение</p><h2 id="investor-economics">Что влияет на состав и стоимость</h2></div>
      <div class="investor__copy"><p>Предложение зависит от региона, площади, культуры и состояния участка. Отдельно определяются состав инженерных систем и роботизации, поставка, монтаж, запуск и дальнейшее сопровождение.</p><p>После получения исходных данных можно подготовить комплектацию, предварительную смету и график реализации. Финансовый прогноз для выращивания культуры рассчитывается отдельно: урожайность, расходы и цена продажи зависят от проекта и рынка сбыта.</p><p class="investor__fine">Приведённые на сайте описания систем не являются фиксированным коммерческим предложением для любого региона.</p></div>
    </section>

    <section class="investor__contact" aria-labelledby="investor-contact">
      <div><p class="eyebrow eyebrow--light">Обсудить проект</p><h2 id="investor-contact">Расскажите о своей задаче</h2><p>Укажите регион, культуру, желаемую площадь и формат участия. Подскажем, какие исходные данные нужны для предложения под ваш проект.</p></div>
      <a class="btn btn--accent" href="mailto:<?= esc(S::$company['email']) ?>?subject=<?= rawurlencode('Проект тепличного комплекса Mittrobot') ?>">Написать о проекте <svg class="ic"><use href="#i-arrow"/></svg></a>
    </section>
  </div>
