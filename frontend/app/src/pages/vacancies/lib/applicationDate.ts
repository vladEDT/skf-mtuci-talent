const dateFormatter = new Intl.DateTimeFormat('ru-RU', {
  day: 'numeric',
  month: 'short',
  year: 'numeric',
  timeZone: 'Europe/Moscow',
});
export function applicationDate(date: string) {
  return dateFormatter.format(new Date(date));
}
