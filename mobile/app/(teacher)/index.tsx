import React, { useState } from 'react';
import { Alert, ScrollView, StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { CameraView, useCameraPermissions } from 'expo-camera';
import { router } from 'expo-router';
import { apiClient } from '../../src/api/client';
import { useAuth } from '../../src/context/AuthContext';
import { useTheme } from '../../src/context/ThemeContext';

export default function TeacherDashboard() {
  const { user, logout } = useAuth();
  const { theme } = useTheme();
  const [permission, requestPermission] = useCameraPermissions();
  const [scanning, setScanning] = useState(false);

  const handleBarcodeScanned = async ({ data }: { data: string }) => {
    setScanning(false);
    try {
      const res = await apiClient.post('/qr/scan', { token: data, scan_type: 'entry' });
      const student = res.data?.student;
      Alert.alert('QR Scan Recorded', `${student?.first_name ?? ''} ${student?.last_name ?? ''} (${res.data?.status})`);
    } catch (err: any) {
      Alert.alert('Scan Error', err?.response?.data?.message ?? 'Invalid QR code');
    }
  };

  return (
    <ScrollView style={styles.container}>
      <View style={[styles.header, { backgroundColor: theme.primary_color }]}>
        <Text style={styles.headerTitle}>Teacher Portal</Text>
        <Text style={styles.headerSub}>{user?.name} • {user?.school?.name}</Text>
      </View>

      <View style={styles.section}>
        <TouchableOpacity
          style={[styles.actionBtn, { backgroundColor: theme.primary_color }]}
          onPress={async () => {
            if (!permission?.granted) await requestPermission();
            setScanning(!scanning);
          }}
        >
          <Text style={styles.btnText}>{scanning ? 'Close QR Scanner' : 'Scan Student QR ID'}</Text>
        </TouchableOpacity>

        {scanning && permission?.granted && (
          <View style={styles.scannerBox}>
            <CameraView
              style={{ flex: 1 }}
              barcodeScannerSettings={{ barcodeTypes: ['qr'] }}
              onBarcodeScanned={handleBarcodeScanned}
            />
          </View>
        )}
      </View>

      <TouchableOpacity
        style={[styles.actionBtn, { marginHorizontal: 16, backgroundColor: theme.secondary_color }]}
        onPress={async () => { await logout(); router.replace('/(auth)/login'); }}
      >
        <Text style={styles.btnText}>Sign Out</Text>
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
  actionBtn: { padding: 15, borderRadius: 10, alignItems: 'center', marginBottom: 14 },
  btnText: { color: '#FFFFFF', fontWeight: '700', fontSize: 15 },
  scannerBox: { height: 280, borderRadius: 12, overflow: 'hidden', borderWidth: 2, borderColor: '#CBD5E1' },
});
