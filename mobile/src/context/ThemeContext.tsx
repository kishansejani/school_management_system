import React, { createContext, useContext, useState } from 'react';
import { ThemeColors } from '../types';
import { apiClient } from '../api/client';

const DEFAULT_THEME: ThemeColors = {
  primary_color: '#4F46E5',
  secondary_color: '#0EA5E9',
  accent_color: '#10B981',
  danger_color: '#EF4444',
  warning_color: '#F59E0B',
  info_color: '#3B82F6',
  success_color: '#22C55E',
  sidebar_bg_color: '#1E1B4B',
  sidebar_text_color: '#FFFFFF',
  header_bg_color: '#FFFFFF',
  header_text_color: '#0F172A',
  default_theme_mode: 'light',
  dark_mode_enabled: true,
};

interface ThemeContextValue {
  theme: ThemeColors;
  setTheme: (theme: ThemeColors) => void;
  refreshTheme: (schoolCode?: string) => Promise<void>;
}

const ThemeContext = createContext<ThemeContextValue>({
  theme: DEFAULT_THEME,
  setTheme: () => {},
  refreshTheme: async () => {},
});

export function ThemeProvider({ children }: { children: React.ReactNode }) {
  const [theme, setTheme] = useState<ThemeColors>(DEFAULT_THEME);

  const refreshTheme = async (schoolCode?: string) => {
    try {
      const res = await apiClient.get('/theme', {
        params: schoolCode ? { school_code: schoolCode } : undefined,
      });
      if (res.data?.theme) {
        setTheme(res.data.theme);
      }
    } catch {
      // Keep default theme on offline startup
    }
  };

  return (
    <ThemeContext.Provider value={{ theme, setTheme, refreshTheme }}>
      {children}
    </ThemeContext.Provider>
  );
}

export const useTheme = () => useContext(ThemeContext);
