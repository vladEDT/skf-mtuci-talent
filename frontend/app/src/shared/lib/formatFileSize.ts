const number = new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 1 });

export function formatFileSize(bytes: number) {
  if (bytes < 1024) return `${bytes} Б`;
  if (bytes < 1024 ** 2) return `${number.format(bytes / 1024)} КБ`;
  return `${number.format(bytes / 1024 ** 2)} МБ`;
}
