import { Redirect } from 'expo-router';
import { ActivityIndicator, View } from 'react-native';
import { useAuth } from '../src/context/AuthContext';
import { useTheme } from '../src/context/ThemeContext';

export default function Index() {
  const { user, loading } = useAuth();
  const { theme } = useTheme();

  if (loading) {
    return (
      <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center' }}>
        <ActivityIndicator size="large" color={theme.primary_color} />
      </View>
    );
  }

  if (!user) return <Redirect href="/(auth)/login" />;
  if (['super_admin', 'school_admin', 'principal', 'teacher'].includes(user.role)) return <Redirect href="/(teacher)" />;
  if (user.role === 'student') return <Redirect href="/(student)" />;
  return <Redirect href="/(parent)" />;
}
