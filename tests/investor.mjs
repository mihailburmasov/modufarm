// Проверяет сохранение инвесторской модели, пересчёт таблиц и отказ от неверных данных.
import { existsSync, readFileSync, writeFileSync, unlinkSync } from 'node:fs';
import { execFileSync } from 'node:child_process';
import { SITE, login, api, check } from './lib.mjs';

const dataFile = 'data/investor.json';
const original = existsSync(dataFile) ? readFileSync(dataFile) : null;
const page = async () => (await fetch(SITE + '/investor-brief-7b6d2.html')).text();

try {
  await login();
  const economy = await api('section?id=investorEconomy');
  const models = structuredClone(economy.values['investor.json#economy.models']);
  models[0].years.push({ fruitPerTree: 700, extraCostRub: 100000 });
  models[0].highlightYear = 6;
  const values = {
    ...economy.values,
    'investor.json#economy.models': models,
    'investor.json#economy.areaLabel': '2 га',
    'investor.json#economy.treesPerCrop': 2100,
    'investor.json#economy.initialInvestmentRub': 30000000,
  };
  const saved = await api('section', { id: 'investorEconomy', values });
  check(saved.ok && saved.message === 'Сохранено, сайт обновлён', 'сохранение модели');
  const costs = await api('section?id=investorCosts');
  const annualCosts = structuredClone(costs.values['investor.json#economy.annualCosts']);
  annualCosts[0].amountRub += 50000;
  const savedCosts = await api('section', { id: 'investorCosts', values: { ...costs.values, 'investor.json#economy.annualCosts': annualCosts } });
  check(savedCosts.ok, 'сохранение годовых расходов');
  check(existsSync(dataFile), 'создан отдельный файл данных инвестора');
  let html = await page();
  check(html.includes('Горизонт инвестирования · 4 года') && html.includes('Горизонт инвестирования · 1 год') && html.includes('выручка в 6-й год'), 'горизонт рассчитан по окупаемости, независимо от года выручки в плашке');
  check(html.includes('По учтённым затратам окупаемость наступает в 4-й год.') && html.includes('По учтённым затратам окупаемость наступает в 1-й год.'), 'пояснения не противоречат расчёту');
  check(html.includes('Комплекс на 2 га в цифрах') && html.includes('<strong>20 000 м²</strong>') && html.includes('<strong>2 100 шт</strong>'), 'площадь и число деревьев пересчитаны в заголовках');
  check(html.includes('<strong>Капитальные вложения 30 млн ₽</strong>') && html.includes('<strong>Операционные расходы 0,807 млн ₽</strong>') && html.includes('0,807 млн ₽ в год по 4 статьям'), 'вложения и ежегодные расходы пересчитаны в заголовках');
  const firstYearRevenue = models[0].years[0].fruitPerTree * 2100 * models[0].weightGrams / 1000 * (1 - models[0].deductionPercent / 100) * models[0].priceRubPerKg / 1000000;
  check(html.includes(firstYearRevenue.toFixed(3).replace('.', ',')), 'выручка пересчитана по 2100 деревьям');
  check(html.includes('noindex, nofollow'), 'страница осталась скрытой от индексации');

  const beforeInvalid = readFileSync(dataFile, 'utf8');
  const invalid = structuredClone(values);
  invalid['investor.json#economy.models'][0].highlightYear = 7;
  const rejected = await api('section', { id: 'investorEconomy', values: invalid });
  check(!rejected.ok && /год из списка/.test(rejected.error || ''), 'неверный год отклонён');
  check(readFileSync(dataFile, 'utf8') === beforeInvalid, 'после ошибки данные не изменились');

  const intro = await api('section?id=investorIntro');
  const escaped = await api('section', { id: 'investorIntro', values: { ...intro.values, 'investor.json#intro.title': '<script>alert(1)</script>' } });
  check(escaped.ok, 'текст сохранён через админку');
  html = await page();
  check(html.includes('&lt;script&gt;alert(1)&lt;/script&gt;') && !html.includes('<script>alert(1)</script>'), 'текст безопасно экранирован');
} finally {
  if (original === null) { if (existsSync(dataFile)) unlinkSync(dataFile); }
  else writeFileSync(dataFile, original);
  execFileSync('php', ['app/bin/build.php'], { stdio: 'pipe' });
}
