export function redirectWithQuery(
  path: string,
  params: Record<string, string | number | null>
) {
  const url = new URL(path, window.location.origin);

  // Start with existing query parameters
  const currentParams = new URLSearchParams(window.location.search);

  // Apply new parameters (overwrite or delete)
  Object.entries(params).forEach(([key, value]) => {
    if (value === null) {
      currentParams.delete(key);
    } else {
      currentParams.set(key, String(value));
    }
  });

  url.search = currentParams.toString();

  // Redirect with merged query
  window.location.href =
    url.pathname + (url.search ? "?" + url.searchParams.toString() : "");
}
