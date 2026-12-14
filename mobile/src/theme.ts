// ListIt mobile - design tokens. One source of truth, same as the web.
// See docs/01-design-system.md. No hard-coded colours outside this file.
export const colors = {
  primary: '#0E9F8A',
  primaryDark: '#0B7A6E',
  primaryLightBg: '#E6F7F3',
  ink: '#0F1E2E',
  body: '#334155',
  muted: '#64748B',
  bg: '#F8FAFB',
  card: '#FFFFFF',
  border: '#E5E7EB',
  success: '#16A34A',
  successBg: '#DCFCE7',
  warning: '#D97706',
  warningBg: '#FEF3C7',
  danger: '#DC2626',
  infoBg: '#DBEAFE',
  infoText: '#1D4ED8',
} as const;

export const radius = {
  card: 12,
  button: 10,
  pill: 999,
  input: 10,
} as const;

export const spacing = {
  xs: 4,
  sm: 8,
  md: 12,
  lg: 16,
  xl: 24,
} as const;

export const fontSize = {
  xs: 11,
  sm: 13,
  md: 15,
  lg: 17,
  xl: 20,
  hero: 24,
} as const;
