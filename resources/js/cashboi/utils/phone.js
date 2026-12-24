export function toTelHref(raw) {
  const normalized = String(raw ?? '').replace(/[০-৯]/g, (digit) => '০১২৩৪৫৬৭৮৯'.indexOf(digit));
  return `tel:${normalized.replace(/[^0-9+]/g, '')}`;
}
