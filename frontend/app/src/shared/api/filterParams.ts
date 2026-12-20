export function filterParams(filters: Record<string, string | string[]>) {
  const query = new URLSearchParams();
  for (const [key, value] of Object.entries(filters)) {
    if (Array.isArray(value)) {
      for (const entry of value) query.append(key + '[]', entry);
    } else if (value) query.set(key, value);
  }
  return query;
}
