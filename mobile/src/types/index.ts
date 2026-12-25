export interface ThemeColors {
  primary_color: string;
  secondary_color: string;
  accent_color: string;
  danger_color: string;
  warning_color: string;
  info_color: string;
  success_color: string;
  sidebar_bg_color: string;
  sidebar_text_color: string;
  header_bg_color: string;
  header_text_color: string;
  default_theme_mode: 'light' | 'dark' | 'system';
  dark_mode_enabled: boolean;
}

export type UserRole = 'super_admin' | 'school_admin' | 'principal' | 'teacher' | 'parent' | 'student';

export interface AuthUser {
  id: number;
  name: string;
  email: string;
  phone?: string;
  role: UserRole;
  role_label: string;
  school?: {
    id: number;
    name: string;
    code: string;
    logo_path?: string;
  } | null;
}
