import React, { useEffect, useState } from 'react';
import { ScrollView, StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { router } from 'expo-router';
import { apiClient } from '../../src/api/client';
import { useAuth } from '../../src/context/AuthContext';
import { useTheme } from '../../src/context/ThemeContext';

export default function StudentDashboard() {
  const { user, logout } = useAuth();
  const { theme } = useTheme();
  const [student, setStudent] = useState<any>(null);
  const [qrToken, setQrToken] = useState<string | null>(null);

  useEffect(() => {
    apiClient.get('/students').then((res) => {
      const first = res.data?.data?.[0];
      if (first) {
        setStudent(first);
        apiClient.get(`/students/${first.id}/qr-code`).then((qr) => setQrToken(qr.data?.qr_token)).catch(() => {});
      }
    }).catch(() => {});
  }, []);

  return (
    <ScrollView style={styles.container}>
      <View style={[styles.header, { backgroundColor: theme.primary_color }]}>
        <Text style={styles.headerTitle}>Student Portal</Text>
        <Text style={styles.headerSub}>{user?.name} • {user?.school?.name}</Text>
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Digital Student ID</Text>
        <Text style={styles.cardMeta}>
          {student ? `${student.first_name} ${student.last_name} (${student.admission_number})` : 'Loading profile...'}
        </Text>
        {qrToken && (
          <Text style={styles.qrToken} numberOfLines={2}>
            QR Token: {qrToken}
          </Text>
        )}
      </View>

      <TouchableOpacity
        style={[styles.logoutBtn, { backgroundColor: theme.secondary_color }]}
        onPress={async () => { await logout(); router.replace('/(auth)/login'); }}
      >
        <Text style={styles.logoutText}>Sign Out</Text>
      </TouchableOpacity>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#F8FAFC' },
  header: { padding: 24, paddingTop: 54 },
  headerTitle: { fontSize: 22, fontWeight: '700', color: '#FFFFFF' },
  headerSub: { fontSize: 13, color: '#E2E8F0', marginTop: 4 },
  card: { margin: 16, padding: 16, backgroundColor: '#FFFFFF', borderRadius: 12, borderWidth: 1, borderColor: '#E2E8F0' },
  cardTitle: { fontSize: 16, fontWeight: '700', color: '#0F172A' },
  cardMeta: { fontSize: 14, color: '#475569', marginTop: 6 },
  qrToken: { fontSize: 11, color: '#64748B', marginTop: 10, fontFamily: 'monospace' },
  logoutBtn: { margin: 16, padding: 14, borderRadius: 10, alignItems: 'center' },
  logoutText: { color: '#FFFFFF', fontWeight: '700' },
});
