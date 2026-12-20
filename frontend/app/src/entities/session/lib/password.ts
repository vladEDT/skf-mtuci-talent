export function passwordError(password: string, confirmation: string) {
  if ([...password].length < 10 || !password.trim()) return 'Введите не менее 10 символов.';
  if (new TextEncoder().encode(password).length > 72)
    return 'Пароль слишком длинный. Максимум 72 байта.';
  if (password !== confirmation) return 'Пароли не совпадают.';
  return '';
}
