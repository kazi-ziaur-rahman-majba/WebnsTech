export function cashboiPath(base, value = '/') {
  if (!base || !value || /^(?:[a-z]+:|#|\/\/)/i.test(value)) return value;
  if (value === base || value.startsWith(base + '/')) return value;
  const path = value.replace(/^\/cashBoi(?=\/|$)/, '').replace(/^\//, '');
  return base + '/' + (path || 'home');
}
