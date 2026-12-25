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
      if (['super_admin', 'school_admin', 'principal', 'teacher'].includes(user.role)) router.replace('/(teacher)');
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
        placeholderTextColor="#94A3B8"
        value={schoolCode}
        onChangeText={setSchoolCode}
        autoCapitalize="characters"
        autoCorrect={false}
        autoComplete="off"
        importantForAutofill="no"
      />
      <TextInput
        style={styles.input}
        placeholder="Email or Phone"
        placeholderTextColor="#94A3B8"
        value={email}
        onChangeText={setEmail}
        autoCapitalize="none"
        autoCorrect={false}
        autoComplete="off"
        importantForAutofill="no"
        keyboardType="default"
        returnKeyType="next"
      />
      <TextInput
        style={styles.input}
        placeholder="Password"
        placeholderTextColor="#94A3B8"
        value={password}
        onChangeText={setPassword}
        autoCapitalize="none"
        autoCorrect={false}
        autoComplete="off"
        importantForAutofill="no"
        secureTextEntry
        returnKeyType="done"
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

      <View style={styles.demoRow}>
        <TouchableOpacity
          style={styles.demoChip}
          onPress={() => {
            setEmail('admin@gmail.com');
            setPassword('admin@123');
          }}
        >
          <Text style={styles.demoText}>Demo Admin</Text>
        </TouchableOpacity>
        <TouchableOpacity
          style={styles.demoChip}
          onPress={() => {
            setEmail('schoolstaff@gmail.com');
            setPassword('admin@123');
          }}
        >
          <Text style={styles.demoText}>Demo Teacher</Text>
        </TouchableOpacity>
        <TouchableOpacity
          style={styles.demoChip}
          onPress={() => {
            setEmail('parent@gmail.com');
            setPassword('admin@123');
          }}
        >
          <Text style={styles.demoText}>Demo Parent</Text>
        </TouchableOpacity>
        <TouchableOpacity
          style={styles.demoChip}
          onPress={() => {
            setEmail('student@gmail.com');
            setPassword('admin@123');
          }}
        >
          <Text style={styles.demoText}>Demo Student</Text>
        </TouchableOpacity>
      </View>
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
    color: '#0F172A',
    fontSize: 15,
  },
  button: { borderRadius: 10, padding: 15, alignItems: 'center', marginTop: 6 },
  buttonText: { color: '#FFFFFF', fontWeight: '700', fontSize: 16 },
  demoRow: { flexDirection: 'row', justifyContent: 'center', gap: 8, marginTop: 18, flexWrap: 'wrap' },
  demoChip: {
    backgroundColor: '#FFFFFF',
    borderWidth: 1,
    borderColor: '#CBD5E1',
    borderRadius: 9999,
    paddingVertical: 6,
    paddingHorizontal: 12,
  },
  demoText: { fontSize: 12, fontWeight: '600', color: '#0F1E3D' },
});
