export function redirectWithParams({
  pathname,
  params,
  keepQuery = true,
}: {
  pathname?: string;
  params: Record<string, string | number | string[] | number[] | undefined>;
  keepQuery?: boolean;
}) {
  const base = pathname
    ? new URL(pathname, window.location.origin)
    : new URL(window.location.href);

  // Merge with existing params if keepQuery is true
  const searchParams = keepQuery
    ? new URLSearchParams(base.search || window.location.search)
    : new URLSearchParams();

  Object.entries(params).forEach(([key, value]) => {
    if (value === undefined) return;

    searchParams.delete(key);
    searchParams.delete(`${key}[]`);

    if (Array.isArray(value)) {
      value.forEach((item) => {
        if (item !== undefined && item !== null && item !== "") {
          searchParams.append(`${key}[]`, String(item));
        }
      });
    } else if (value !== null && value !== "") {
      searchParams.set(key, String(value));
    }
  });

  base.search = searchParams.toString();
  window.location.href = base.toString();
}

export function getParamsFromUrl(
  fields: string[]
): Record<string, string | string[]> {
  const searchParams = new URLSearchParams(window.location.search);
  const result: Record<string, string | string[]> = {};

  fields.forEach((field) => {
    // try to get array values first
    const arrayValues = searchParams.getAll(`${field}[]`);
    if (arrayValues.length > 0) {
      result[field] = arrayValues;
    } else {
      const singleValue = searchParams.get(field);
      if (singleValue !== null) {
        result[field] = singleValue;
      }
    }
  });

  return result;
}
