// collection and string utilities

export function groupBy<T, K extends string>(
  rows: T[],
  keyOf: (row: T) => K,
): Record<K, T[]> {
  c