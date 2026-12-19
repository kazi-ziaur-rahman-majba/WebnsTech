import { usePage } from '@inertiajs/react';
import { cashboiPath } from './path';

export function useCashboiPath() {
  const { cashboiBase } = usePage().props;
  return (value) => cashboiPath(cashboiBase, value);
}
