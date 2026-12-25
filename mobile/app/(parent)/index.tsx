import React, { useEffect, useState } from 'react';
import { ScrollView, StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { router } from 'expo-router';
import { apiClient } from '../../src/api/client';
import { useAuth } from '../../src/context/AuthContext';
import { useTheme } from '../../src/context/ThemeContext';

export default function ParentDashboard() {
  const { user, logout } = useAuth();
  const { theme } = useTheme();
  const [students, setStudents] = useState<any[]>([]);
  const [circulars, setCirculars] = useState<any[]>([]);

  useEffect(() => {
    apiClient.get('/students').then((res) => setStudents(res.data?.data ?? [])).catch(() => {});
    apiClient.get('/circulars').then((res) => setCirculars(res.data?.data?.data ?? [])).catch(() => {});
  }, []);

  return (
    <ScrollView style={styles.container}>
      <View style={[styles.header, { backgroundColor: theme.primary_color }]}>
        <Text style={styles.headerTitle}>Parent Portal</Text>
        <Text style={styles.headerSub}>{user?.name} • {user?.school?.name}</Text>
      </View>

      <View style={styles.section}>
        <Text style={styles.sectionTitle}>My Children ({students.length})</Text>
        {students.map((s) => (
          <View key={s.id} style={styles.card}>
            <Text style={styles.cardTitle}>{s.first_name} {s.last_name}</Text>
            <Text style={styles.cardMeta}>Adm: {s.admission_number} • {s.standard?.name} - {s.division?.name}</Text>
          </View>
        ))}
      </View>

      <View style={styles.section}>
        <Text style={styles.sectionTitle}>Recent Circulars ({circulars.length})</Text>
        {circulars.map((c) => (
          <View key={c.id} style={styles.card}>
            <Text style={styles.cardTitle}>{c.title}</Text>
            <Text style={styles.cardMeta}>{c.category}</Text>
          </View>
        ))}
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
  section: { padding: 16 },
  sectionTitle: { fontSize: 16, fontWeight: '700', marginBottom: 10, color: '#0F172A' },
  card: { backgroundColor: '#FFFFFF', padding: 14, borderRadius: 10, marginBottom: 10, borderWidth: 1, borderColor: '#E2E8F0' },
  cardTitle: { fontSize: 15, fontWeight: '600', color: '#0F172A' },
  cardMeta: { fontSize: 13, color: '#64748B', marginTop: 4 },
  logoutBtn: { margin: 16, padding: 14, borderRadius: 10, alignItems: 'center' },
  logoutText: { color: '#FFFFFF', fontWeight: '700' },
});
