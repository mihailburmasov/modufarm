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
  const values = { ...economy.values, 'investor.json#economy.models': models, 'investor.json#economy.treesPerCrop': 2100 };
  const saved = await api('section', { id: 'investorEconomy', values });
  check(saved.ok && saved.message === 'Сохранено, сайт обновлён', 'сохранение модели');
  check(existsSync(dataFile), 'создан отдельный файл данных инвестора');
  let html = await page();
  check(html.includes('Экономика выращивания · 6 лет') && html.includes('выручка в 6-й год'), 'добавлен год и обновлена плашка');
  check(html.includes('4,253'), 'выручка пересчитана по 2100 деревьям');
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
