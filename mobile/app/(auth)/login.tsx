import React, { useState } from 'react';
import { ActivityIndicator, Alert, StyleSheet, Text, TextInput, TouchableOpacity, View } from 'react-native';
import { router } from 'expo-router';
import { useAuth } from '../../src/context/AuthContext';
import { useTheme } from '../../src/context/ThemeContext';

export default function LoginScreen() {
  const { login } = useAuth();
  const { theme, refreshTheme } = useTheme();
  const [schoolCode, setSchoolCode] = useState('JCS001');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const handleLogin = async () => {
    if (!email || !password) {
      Alert.alert('Validation', 'Please enter email/phone and password.');
      return;
    }

    setSubmitting(true);
    try {
      await refreshTheme(schoolCode);
      const user = await login(email.trim(), password, schoolCode.trim());
      if (user.role === 'teacher') router.replace('/(teacher)');
      else if (user.role === 'student') router.replace('/(student)');
      else router.replace('/(parent)');
    } catch (err: any) {
      Alert.alert('Login Failed', err?.response?.data?.message ?? 'Unable to sign in.');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <View style={styles.container}>
      <Text style={[styles.title, { color: theme.primary_color }]}>School Management System</Text>
      <Text style={styles.subtitle}>Sign in to your portal</Text>

      <TextInput
        style={styles.input}
        placeholder="School Code (e.g. JCS001)"
        value={schoolCode}
        onChangeText={setSchoolCode}
        autoCapitalize="characters"
      />
      <TextInput
        style={styles.input}
        placeholder="Email or Phone"
        value={email}
        onChangeText={setEmail}
        autoCapitalize="none"
        keyboardType="email-address"
      />
      <TextInput
        style={styles.input}
        placeholder="Password"
        value={password}
        onChangeText={setPassword}
        secureTextEntry
      />

      <TouchableOpacity
        style={[styles.button, { backgroundColor: theme.primary_color }]}
        onPress={handleLogin}
        disabled={submitting}
      >
        {submitting ? (
          <ActivityIndicator color="#FFFFFF" />
        ) : (
          <Text style={styles.buttonText}>Sign In</Text>
        )}
      </TouchableOpacity>
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, justifyContent: 'center', padding: 24, backgroundColor: '#F8FAFC' },
  title: { fontSize: 24, fontWeight: '700', textAlign: 'center', marginBottom: 6 },
  subtitle: { fontSize: 14, color: '#64748B', textAlign: 'center', marginBottom: 24 },
  input: {
    backgroundColor: '#FFFFFF',
    borderWidth: 1,
    borderColor: '#CBD5E1',
    borderRadius: 10,
    padding: 14,
    marginBottom: 14,
  },
  button: { borderRadius: 10, padding: 15, alignItems: 'center', marginTop: 6 },
  buttonText: { color: '#FFFFFF', fontWeight: '700', fontSize: 16 },
});
