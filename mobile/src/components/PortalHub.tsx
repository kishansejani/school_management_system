import React, { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from 'react-native';
import { CameraView, useCameraPermissions } from 'expo-camera';
import { router } from 'expo-router';
import { apiClient } from '../api/client';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';

type ModuleKey =
  | 'students'
  | 'teachers'
  | 'academics'
  | 'attendance'
  | 'homework'
  | 'timetables'
  | 'examinations'
  | 'fees'
  | 'circulars'
  | 'leaves'
  | 'calendar'
  | 'library'
  | 'admissions'
  | 'accounting'
  | 'notifications'
  | 'messages'
  | 'qr';

interface ModuleDef {
  key: ModuleKey;
  title: string;
  subtitle: string;
}

const MODULES: ModuleDef[] = [
  { key: 'students', title: 'Students', subtitle: 'Add, Edit & View Students' },
  { key: 'teachers', title: 'Teachers', subtitle: 'Staff & Class Assignments' },
  { key: 'academics', title: 'Academics', subtitle: 'Manage Years, Classes, Subjects' },
  { key: 'attendance', title: 'Attendance', subtitle: 'Mark & View Attendance' },
  { key: 'homework', title: 'Homework', subtitle: 'Create & Submit Homework' },
  { key: 'timetables', title: 'Timetables', subtitle: 'Class Schedules' },
  { key: 'examinations', title: 'Examinations', subtitle: 'Exams & Publish Results' },
  { key: 'fees', title: 'Fees & Dues', subtitle: 'Invoices & Payment Dues' },
  { key: 'circulars', title: 'Circulars', subtitle: 'Post & View Notices' },
  { key: 'leaves', title: 'Leaves', subtitle: 'Apply, Approve & Reject' },
  { key: 'calendar', title: 'Calendar', subtitle: 'Add Holidays & Events' },
  { key: 'library', title: 'Library', subtitle: 'Issue & View Books' },
  { key: 'admissions', title: 'Admissions', subtitle: 'Review Applications' },
  { key: 'accounting', title: 'Accounting', subtitle: 'Accounts & Financial Summary' },
  { key: 'notifications', title: 'Notifications', subtitle: 'Alerts & Mark Read' },
  { key: 'messages', title: 'Messages', subtitle: 'Send & Read Messages' },
  { key: 'qr', title: 'QR ID & Scan', subtitle: 'Scan & Regenerate QR' },
];

function extractList(res: any): any[] {
  const payload = res?.data;
  if (Array.isArray(payload)) return payload;
  if (Array.isArray(payload?.data?.data)) return payload.data.data;
  if (Array.isArray(payload?.data)) return payload.data;
  return [];
}

function SelectChips({
  label,
  options,
  selectedId,
  onSelect,
  primaryColor,
}: {
  label: string;
  options: { id: any; label: string }[];
  selectedId: any;
  onSelect: (id: any) => void;
  primaryColor: string;
}) {
  if (!options.length) return null;
  return (
    <View style={{ marginBottom: 10 }}>
      <Text style={styles.fieldLabel}>{label}</Text>
      <ScrollView horizontal showsHorizontalScrollIndicator={false}>
        <View style={{ flexDirection: 'row', gap: 8 }}>
          {options.map((opt) => {
            const active = selectedId === opt.id;
            return (
              <TouchableOpacity
                key={String(opt.id)}
                style={[
                  styles.chip,
                  active && { backgroundColor: primaryColor, borderColor: primaryColor },
                ]}
                onPress={() => onSelect(opt.id)}
              >
                <Text style={[styles.chipText, active && { color: '#FFFFFF' }]}>{opt.label}</Text>
              </TouchableOpacity>
            );
          })}
        </View>
      </ScrollView>
    </View>
  );
}

export function PortalHub({ portalLabel }: { portalLabel: string }) {
  const { user, logout } = useAuth();
  const { theme } = useTheme();
  const [activeModule, setActiveModule] = useState<ModuleKey | null>(null);
  const [loading, setLoading] = useState(false);
  const [refreshing, setRefreshing] = useState(false);
  const [submitting, setSubmitting] = useState(false);
  const [showForm, setShowForm] = useState(false);
  const [items, setItems] = useState<any[]>([]);
  const [extraData, setExtraData] = useState<any>(null);
  const [search, setSearch] = useState('');
  const [counts, setCounts] = useState<Record<string, number>>({});

  // Shared lookup lists for forms
  const [standards, setStandards] = useState<any[]>([]);
  const [divisions, setDivisions] = useState<any[]>([]);
  const [subjects, setSubjects] = useState<any[]>([]);
  const [studentsList, setStudentsList] = useState<any[]>([]);

  // QR Scanner
  const [permission, requestPermission] = useCameraPermissions();
  const [scanning, setScanning] = useState(false);

  // Student create/edit form
  const [editingStudentId, setEditingStudentId] = useState<number | null>(null);
  const [stFirstName, setStFirstName] = useState('');
  const [stLastName, setStLastName] = useState('');
  const [stStandardId, setStStandardId] = useState<number | null>(null);
  const [stDivisionId, setStDivisionId] = useState<number | null>(null);
  const [stGender, setStGender] = useState<'male' | 'female' | 'other'>('male');
  const [stStatus, setStStatus] = useState<'active' | 'inactive' | 'transferred' | 'graduated'>('active');

  // Academics forms
  const [acadKind, setAcadKind] = useState<'year' | 'standard' | 'division' | 'subject'>('standard');
  const [acadName, setAcadName] = useState('');
  const [acadCode, setAcadCode] = useState('');
  const [acadStart, setAcadStart] = useState('2026-04-01');
  const [acadEnd, setAcadEnd] = useState('2027-03-31');
  const [acadStandardId, setAcadStandardId] = useState<number | null>(null);

  // Attendance form
  const [attStudentId, setAttStudentId] = useState<number | null>(null);
  const [attDate, setAttDate] = useState(new Date().toISOString().slice(0, 10));
  const [attStatus, setAttStatus] = useState<'present' | 'absent' | 'late' | 'half_day' | 'on_leave'>('present');
  const [attRemarks, setAttRemarks] = useState('');

  // Homework form
  const [hwTitle, setHwTitle] = useState('');
  const [hwDesc, setHwDesc] = useState('');
  const [hwDueDate, setHwDueDate] = useState(new Date().toISOString().slice(0, 10));
  const [hwStandardId, setHwStandardId] = useState<number | null>(null);
  const [hwDivisionId, setHwDivisionId] = useState<number | null>(null);
  const [hwSubjectId, setHwSubjectId] = useState<number | null>(null);

  // Circular form
  const [circTitle, setCircTitle] = useState('');
  const [circBody, setCircBody] = useState('');
  const [circCategory, setCircCategory] = useState<'circular' | 'notice' | 'holiday' | 'exam' | 'event' | 'policy'>('circular');

  // Leave form
  const [leaveReason, setLeaveReason] = useState('');
  const [leaveStart, setLeaveStart] = useState(new Date().toISOString().slice(0, 10));
  const [leaveEnd, setLeaveEnd] = useState(new Date().toISOString().slice(0, 10));

  // Calendar form
  const [calKind, setCalKind] = useState<'holiday' | 'event'>('holiday');
  const [calTitle, setCalTitle] = useState('');
  const [calDate, setCalDate] = useState(new Date().toISOString().slice(0, 10));

  // Message form
  const [msgRecipientId, setMsgRecipientId] = useState('1');
  const [msgBody, setMsgBody] = useState('');

  const loadLookups = useCallback(async () => {
    try {
      const [sRes, dRes, subRes, stRes] = await Promise.all([
        apiClient.get('/standards').catch(() => ({ data: [] })),
        apiClient.get('/divisions').catch(() => ({ data: [] })),
        apiClient.get('/subjects').catch(() => ({ data: [] })),
        apiClient.get('/students').catch(() => ({ data: [] })),
      ]);
      const stds = extractList(sRes);
      const divs = extractList(dRes);
      const subs = extractList(subRes);
      const sts = extractList(stRes);
      setStandards(stds);
      setDivisions(divs);
      setSubjects(subs);
      setStudentsList(sts);
      if (stds[0]?.id) {
        setStStandardId((prev) => prev ?? stds[0].id);
        setAcadStandardId((prev) => prev ?? stds[0].id);
        setHwStandardId((prev) => prev ?? stds[0].id);
      }
      if (divs[0]?.id) {
        setStDivisionId((prev) => prev ?? divs[0].id);
        setHwDivisionId((prev) => prev ?? divs[0].id);
      }
      if (subs[0]?.id) setHwSubjectId((prev) => prev ?? subs[0].id);
      if (sts[0]?.id) setAttStudentId((prev) => prev ?? sts[0].id);
    } catch {}
  }, []);

  const loadSummaryCounts = useCallback(async () => {
    const endpoints: [string, string][] = [
      ['students', '/students'],
      ['teachers', '/teachers'],
      ['circulars', '/circulars'],
      ['homework', '/homework'],
      ['examinations', '/examinations'],
      ['leaves', '/leaves'],
    ];
    const nextCounts: Record<string, number> = {};
    await Promise.all(
      endpoints.map(async ([key, url]) => {
        try {
          const res = await apiClient.get(url);
          nextCounts[key] = extractList(res).length;
        } catch {
          nextCounts[key] = 0;
        }
      })
    );
    setCounts(nextCounts);
  }, []);

  useEffect(() => {
    loadSummaryCounts();
    loadLookups();
  }, [loadSummaryCounts, loadLookups]);

  const loadModule = useCallback(async (mod: ModuleKey) => {
    setActiveModule(mod);
    setSearch('');
    setShowForm(false);
    setEditingStudentId(null);
    setLoading(true);
    setItems([]);
    setExtraData(null);
    try {
      if (mod === 'students') {
        setItems(extractList(await apiClient.get('/students')));
      } else if (mod === 'teachers') {
        const [tRes, aRes] = await Promise.all([
          apiClient.get('/teachers'),
          apiClient.get('/class-assignments').catch(() => ({ data: [] })),
        ]);
        setItems(extractList(tRes));
        setExtraData({ assignments: extractList(aRes) });
      } else if (mod === 'academics') {
        const [yRes, sRes, dRes, subRes] = await Promise.all([
          apiClient.get('/academic-years').catch(() => ({ data: [] })),
          apiClient.get('/standards').catch(() => ({ data: [] })),
          apiClient.get('/divisions').catch(() => ({ data: [] })),
          apiClient.get('/subjects').catch(() => ({ data: [] })),
        ]);
        setExtraData({
          years: extractList(yRes),
          standards: extractList(sRes),
          divisions: extractList(dRes),
          subjects: extractList(subRes),
        });
      } else if (mod === 'attendance') {
        setItems(extractList(await apiClient.get('/attendance/students')));
      } else if (mod === 'homework') {
        setItems(extractList(await apiClient.get('/homework')));
      } else if (mod === 'timetables') {
        setItems(extractList(await apiClient.get('/timetables')));
      } else if (mod === 'examinations') {
        setItems(extractList(await apiClient.get('/examinations')));
      } else if (mod === 'fees') {
        setItems(extractList(await apiClient.get('/fees/dues')));
      } else if (mod === 'circulars') {
        setItems(extractList(await apiClient.get('/circulars')));
      } else if (mod === 'leaves') {
        setItems(extractList(await apiClient.get('/leaves')));
      } else if (mod === 'calendar') {
        const res = await apiClient.get('/calendar');
        const holidays = res.data?.holidays ?? res.data?.data?.holidays ?? [];
        const events = res.data?.events ?? res.data?.data?.events ?? [];
        setExtraData({ holidays, events });
      } else if (mod === 'library') {
        setItems(extractList(await apiClient.get('/library/books')));
      } else if (mod === 'admissions') {
        setItems(extractList(await apiClient.get('/admissions')));
      } else if (mod === 'accounting') {
        const [accRes, sumRes] = await Promise.all([
          apiClient.get('/accounting/accounts').catch(() => ({ data: [] })),
          apiClient.get('/accounting/summary').catch(() => ({ data: {} })),
        ]);
        setItems(extractList(accRes));
        setExtraData({ summary: sumRes.data });
      } else if (mod === 'notifications') {
        setItems(extractList(await apiClient.get('/notifications')));
      } else if (mod === 'messages') {
        setItems(extractList(await apiClient.get('/messages')));
      } else if (mod === 'qr') {
        const stRes = await apiClient.get('/students').catch(() => ({ data: [] }));
        const first = extractList(stRes)[0];
        let qrToken: string | null = null;
        if (first?.id) {
          const qrRes = await apiClient.get(`/students/${first.id}/qr-code`).catch(() => null);
          qrToken = qrRes?.data?.qr_token ?? null;
        }
        const logsRes = await apiClient.get('/qr/logs').catch(() => ({ data: [] }));
        setExtraData({ student: first, qrToken, logs: extractList(logsRes) });
      }
    } catch (err: any) {
      Alert.alert('Load Error', err?.response?.data?.message ?? 'Unable to load module data.');
    } finally {
      setLoading(false);
    }
  }, []);

  const onRefresh = async () => {
    setRefreshing(true);
    if (activeModule) await loadModule(activeModule);
    else await loadSummaryCounts();
    setRefreshing(false);
  };

  const runAction = async (fn: () => Promise<void>, successMsg: string, reloadMod?: ModuleKey) => {
    setSubmitting(true);
    try {
      await fn();
      Alert.alert('Success', successMsg);
      setShowForm(false);
      if (reloadMod) await loadModule(reloadMod);
      await loadLookups();
      await loadSummaryCounts();
    } catch (err: any) {
      const msg =
        err?.response?.data?.message ??
        JSON.stringify(err?.response?.data?.errors ?? {}) ??
        'Action failed.';
      Alert.alert('Error', msg);
    } finally {
      setSubmitting(false);
    }
  };

  const handleSaveStudent = () => {
    if (!stFirstName.trim() || !stLastName.trim() || !stStandardId || !stDivisionId) {
      Alert.alert('Validation', 'Please fill first name, last name, standard, and division.');
      return;
    }
    if (editingStudentId) {
      runAction(
        () =>
          apiClient.put(`/students/${editingStudentId}`, {
            first_name: stFirstName.trim(),
            last_name: stLastName.trim(),
            standard_id: stStandardId,
            division_id: stDivisionId,
            status: stStatus,
          }),
        'Student updated.',
        'students'
      );
    } else {
      runAction(
        () =>
          apiClient.post('/students', {
            first_name: stFirstName.trim(),
            last_name: stLastName.trim(),
            standard_id: stStandardId,
            division_id: stDivisionId,
            gender: stGender,
          }),
        'Student created.',
        'students'
      );
    }
  };

  const handleSaveAcademic = () => {
    if (!acadName.trim()) {
      Alert.alert('Validation', 'Please enter a name.');
      return;
    }
    if (acadKind === 'year') {
      runAction(
        () => apiClient.post('/academic-years', { name: acadName.trim(), start_date: acadStart, end_date: acadEnd, is_current: false }),
        'Academic year created.',
        'academics'
      );
    } else if (acadKind === 'standard') {
      runAction(
        () => apiClient.post('/standards', { name: acadName.trim() }),
        'Standard created.',
        'academics'
      );
    } else if (acadKind === 'division') {
      if (!acadStandardId) return Alert.alert('Validation', 'Select a standard.');
      runAction(
        () => apiClient.post('/divisions', { name: acadName.trim(), standard_id: acadStandardId }),
        'Division created.',
        'academics'
      );
    } else {
      runAction(
        () =>
          apiClient.post('/subjects', {
            name: acadName.trim(),
            code: acadCode.trim() || acadName.trim().slice(0, 4).toUpperCase(),
            standard_id: acadStandardId,
            type: 'theory',
          }),
        'Subject created.',
        'academics'
      );
    }
    setAcadName('');
    setAcadCode('');
  };

  const handleDeleteAcademic = (endpoint: string, id: number) => {
    Alert.alert('Confirm Delete', 'Delete this record?', [
      { text: 'Cancel', style: 'cancel' },
      {
        text: 'Delete',
        style: 'destructive',
        onPress: () => runAction(() => apiClient.delete(`${endpoint}/${id}`), 'Record deleted.', 'academics'),
      },
    ]);
  };

  const handleBarcodeScanned = async ({ data }: { data: string }) => {
    setScanning(false);
    try {
      const res = await apiClient.post('/qr/scan', { token: data, scan_type: 'entry' });
      const student = res.data?.student;
      Alert.alert('QR Scan Recorded', `${student?.first_name ?? ''} ${student?.last_name ?? ''} (${res.data?.status})`);
      loadModule('qr');
    } catch (err: any) {
      Alert.alert('Scan Error', err?.response?.data?.message ?? 'Invalid QR code');
    }
  };

  const filteredItems = items.filter((item) => {
    if (!search.trim()) return true;
    return JSON.stringify(item).toLowerCase().includes(search.trim().toLowerCase());
  });

  const renderForm = () => {
    if (!showForm) return null;

    if (activeModule === 'students') {
      return (
        <View style={styles.formCard}>
          <Text style={styles.cardTitle}>{editingStudentId ? 'Edit Student' : 'Add New Student'}</Text>
          <TextInput style={styles.input} placeholder="First Name" placeholderTextColor="#94A3B8" value={stFirstName} onChangeText={setStFirstName} />
          <TextInput style={styles.input} placeholder="Last Name" placeholderTextColor="#94A3B8" value={stLastName} onChangeText={setStLastName} />
          <SelectChips
            label="Standard"
            options={standards.map((s) => ({ id: s.id, label: s.name }))}
            selectedId={stStandardId}
            onSelect={setStStandardId}
            primaryColor={theme.primary_color}
          />
          <SelectChips
            label="Division"
            options={divisions.map((d) => ({ id: d.id, label: d.name }))}
            selectedId={stDivisionId}
            onSelect={setStDivisionId}
            primaryColor={theme.primary_color}
          />
          {!editingStudentId ? (
            <SelectChips
              label="Gender"
              options={[
                { id: 'male', label: 'Male' },
                { id: 'female', label: 'Female' },
                { id: 'other', label: 'Other' },
              ]}
              selectedId={stGender}
              onSelect={setStGender}
              primaryColor={theme.primary_color}
            />
          ) : (
            <SelectChips
              label="Status"
              options={[
                { id: 'active', label: 'Active' },
                { id: 'inactive', label: 'Inactive' },
                { id: 'transferred', label: 'Transferred' },
                { id: 'graduated', label: 'Graduated' },
              ]}
              selectedId={stStatus}
              onSelect={setStStatus}
              primaryColor={theme.primary_color}
            />
          )}
          <TouchableOpacity style={[styles.primaryBtn, { backgroundColor: theme.primary_color, marginBottom: 0 }]} onPress={handleSaveStudent} disabled={submitting}>
            <Text style={styles.btnText}>{submitting ? 'Saving...' : editingStudentId ? 'Update Student' : 'Create Student'}</Text>
          </TouchableOpacity>
        </View>
      );
    }

    if (activeModule === 'academics') {
      return (
        <View style={styles.formCard}>
          <Text style={styles.cardTitle}>Add Academic Record</Text>
          <SelectChips
            label="Type"
            options={[
              { id: 'year', label: 'Academic Year' },
              { id: 'standard', label: 'Standard' },
              { id: 'division', label: 'Division' },
              { id: 'subject', label: 'Subject' },
            ]}
            selectedId={acadKind}
            onSelect={setAcadKind}
            primaryColor={theme.primary_color}
          />
          <TextInput style={styles.input} placeholder="Name (e.g. Grade 1 / A / Math)" placeholderTextColor="#94A3B8" value={acadName} onChangeText={setAcadName} />
          {acadKind === 'year' && (
            <>
              <TextInput style={styles.input} placeholder="Start Date (YYYY-MM-DD)" placeholderTextColor="#94A3B8" value={acadStart} onChangeText={setAcadStart} />
              <TextInput style={styles.input} placeholder="End Date (YYYY-MM-DD)" placeholderTextColor="#94A3B8" value={acadEnd} onChangeText={setAcadEnd} />
            </>
          )}
          {(acadKind === 'division' || acadKind === 'subject') && (
            <SelectChips
              label="Standard"
              options={standards.map((s) => ({ id: s.id, label: s.name }))}
              selectedId={acadStandardId}
              onSelect={setAcadStandardId}
              primaryColor={theme.primary_color}
            />
          )}
          {acadKind === 'subject' && (
            <TextInput style={styles.input} placeholder="Subject Code (e.g. MATH101)" placeholderTextColor="#94A3B8" value={acadCode} onChangeText={setAcadCode} />
          )}
          <TouchableOpacity style={[styles.primaryBtn, { backgroundColor: theme.primary_color, marginBottom: 0 }]} onPress={handleSaveAcademic} disabled={submitting}>
            <Text style={styles.btnText}>{submitting ? 'Saving...' : 'Create Record'}</Text>
          </TouchableOpacity>
        </View>
      );
    }

    if (activeModule === 'attendance') {
      return (
        <View style={styles.formCard}>
          <Text style={styles.cardTitle}>Mark Student Attendance</Text>
          <SelectChips
            label="Student"
            options={studentsList.map((s) => ({ id: s.id, label: `${s.first_name} ${s.last_name}` }))}
            selectedId={attStudentId}
            onSelect={setAttStudentId}
            primaryColor={theme.primary_color}
          />
          <TextInput style={styles.input} placeholder="Date (YYYY-MM-DD)" placeholderTextColor="#94A3B8" value={attDate} onChangeText={setAttDate} />
          <SelectChips
            label="Status"
            options={[
              { id: 'present', label: 'Present' },
              { id: 'absent', label: 'Absent' },
              { id: 'late', label: 'Late' },
              { id: 'half_day', label: 'Half Day' },
              { id: 'on_leave', label: 'On Leave' },
            ]}
            selectedId={attStatus}
            onSelect={setAttStatus}
            primaryColor={theme.primary_color}
          />
          <TextInput style={styles.input} placeholder="Remarks (optional)" placeholderTextColor="#94A3B8" value={attRemarks} onChangeText={setAttRemarks} />
          <TouchableOpacity
            style={[styles.primaryBtn, { backgroundColor: theme.primary_color, marginBottom: 0 }]}
            onPress={() => {
              if (!attStudentId) return Alert.alert('Validation', 'Select a student.');
              runAction(
                () => apiClient.post('/attendance/students', { student_id: attStudentId, date: attDate, status: attStatus, remarks: attRemarks || null }),
                'Attendance marked.',
                'attendance'
              );
            }}
          >
            <Text style={styles.btnText}>Save Attendance</Text>
          </TouchableOpacity>
        </View>
      );
    }

    if (activeModule === 'homework') {
      return (
        <View style={styles.formCard}>
          <Text style={styles.cardTitle}>Assign Homework</Text>
          <TextInput style={styles.input} placeholder="Homework Title" placeholderTextColor="#94A3B8" value={hwTitle} onChangeText={setHwTitle} />
          <TextInput style={styles.input} placeholder="Description" placeholderTextColor="#94A3B8" value={hwDesc} onChangeText={setHwDesc} />
          <TextInput style={styles.input} placeholder="Due Date (YYYY-MM-DD)" placeholderTextColor="#94A3B8" value={hwDueDate} onChangeText={setHwDueDate} />
          <SelectChips label="Standard" options={standards.map((s) => ({ id: s.id, label: s.name }))} selectedId={hwStandardId} onSelect={setHwStandardId} primaryColor={theme.primary_color} />
          <SelectChips label="Division" options={divisions.map((d) => ({ id: d.id, label: d.name }))} selectedId={hwDivisionId} onSelect={setHwDivisionId} primaryColor={theme.primary_color} />
          <SelectChips label="Subject" options={subjects.map((s) => ({ id: s.id, label: s.name }))} selectedId={hwSubjectId} onSelect={setHwSubjectId} primaryColor={theme.primary_color} />
          <TouchableOpacity
            style={[styles.primaryBtn, { backgroundColor: theme.primary_color, marginBottom: 0 }]}
            onPress={() => {
              if (!hwTitle.trim() || !hwStandardId || !hwDivisionId || !hwSubjectId) {
                return Alert.alert('Validation', 'Please fill title, standard, division, and subject.');
              }
              runAction(
                () =>
                  apiClient.post('/homework', {
                    title: hwTitle.trim(),
                    description: hwDesc.trim(),
                    due_date: hwDueDate,
                    standard_id: hwStandardId,
                    division_id: hwDivisionId,
                    subject_id: hwSubjectId,
                  }),
                'Homework assigned.',
                'homework'
              );
              setHwTitle('');
              setHwDesc('');
            }}
          >
            <Text style={styles.btnText}>Create Homework</Text>
          </TouchableOpacity>
        </View>
      );
    }

    if (activeModule === 'circulars') {
      return (
        <View style={styles.formCard}>
          <Text style={styles.cardTitle}>Post New Circular</Text>
          <TextInput style={styles.input} placeholder="Title" placeholderTextColor="#94A3B8" value={circTitle} onChangeText={setCircTitle} />
          <SelectChips
            label="Category"
            options={[
              { id: 'circular', label: 'Circular' },
              { id: 'notice', label: 'Notice' },
              { id: 'holiday', label: 'Holiday' },
              { id: 'exam', label: 'Exam' },
              { id: 'event', label: 'Event' },
            ]}
            selectedId={circCategory}
            onSelect={setCircCategory}
            primaryColor={theme.primary_color}
          />
          <TextInput style={[styles.input, { height: 80 }]} multiline placeholder="Circular Body" placeholderTextColor="#94A3B8" value={circBody} onChangeText={setCircBody} />
          <TouchableOpacity
            style={[styles.primaryBtn, { backgroundColor: theme.primary_color, marginBottom: 0 }]}
            onPress={() => {
              if (!circTitle.trim() || !circBody.trim()) return Alert.alert('Validation', 'Enter title and body.');
              runAction(
                () => apiClient.post('/circulars', { title: circTitle.trim(), category: circCategory, body: circBody.trim() }),
                'Circular published.',
                'circulars'
              );
              setCircTitle('');
              setCircBody('');
            }}
          >
            <Text style={styles.btnText}>Publish Circular</Text>
          </TouchableOpacity>
        </View>
      );
    }

    if (activeModule === 'calendar') {
      return (
        <View style={styles.formCard}>
          <Text style={styles.cardTitle}>Add Calendar Item</Text>
          <SelectChips
            label="Type"
            options={[
              { id: 'holiday', label: 'Holiday' },
              { id: 'event', label: 'Event' },
            ]}
            selectedId={calKind}
            onSelect={setCalKind}
            primaryColor={theme.primary_color}
          />
          <TextInput style={styles.input} placeholder="Title" placeholderTextColor="#94A3B8" value={calTitle} onChangeText={setCalTitle} />
          <TextInput style={styles.input} placeholder="Date (YYYY-MM-DD)" placeholderTextColor="#94A3B8" value={calDate} onChangeText={setCalDate} />
          <TouchableOpacity
            style={[styles.primaryBtn, { backgroundColor: theme.primary_color, marginBottom: 0 }]}
            onPress={() => {
              if (!calTitle.trim()) return Alert.alert('Validation', 'Enter title.');
              if (calKind === 'holiday') {
                runAction(
                  () => apiClient.post('/calendar/holidays', { title: calTitle.trim(), type: 'school', start_date: calDate, end_date: calDate, is_published: true }),
                  'Holiday added.',
                  'calendar'
                );
              } else {
                runAction(
                  () => apiClient.post('/calendar/events', { title: calTitle.trim(), event_type: 'event', start_datetime: `${calDate} 09:00:00`, end_datetime: `${calDate} 17:00:00`, is_published: true }),
                  'Event added.',
                  'calendar'
                );
              }
              setCalTitle('');
            }}
          >
            <Text style={styles.btnText}>Save to Calendar</Text>
          </TouchableOpacity>
        </View>
      );
    }

    if (activeModule === 'messages') {
      return (
        <View style={styles.formCard}>
          <Text style={styles.cardTitle}>Send Message</Text>
          <TextInput style={styles.input} placeholder="Recipient User ID (e.g. 1)" placeholderTextColor="#94A3B8" value={msgRecipientId} onChangeText={setMsgRecipientId} keyboardType="numeric" />
          <TextInput style={styles.input} placeholder="Message text..." placeholderTextColor="#94A3B8" value={msgBody} onChangeText={setMsgBody} />
          <TouchableOpacity
            style={[styles.primaryBtn, { backgroundColor: theme.primary_color, marginBottom: 0 }]}
            onPress={() => {
              if (!msgBody.trim()) return Alert.alert('Validation', 'Enter a message.');
              runAction(
                () => apiClient.post('/messages', { recipient_id: Number(msgRecipientId) || 1, body: msgBody.trim() }),
                'Message sent.',
                'messages'
              );
              setMsgBody('');
            }}
          >
            <Text style={styles.btnText}>Send</Text>
          </TouchableOpacity>
        </View>
      );
    }

    return null;
  };

  const canAddInModule = ['students', 'academics', 'attendance', 'homework', 'circulars', 'calendar', 'messages'].includes(activeModule ?? '');

  const renderModuleContent = () => {
    if (loading) {
      return <ActivityIndicator size="large" color={theme.primary_color} style={{ marginTop: 40 }} />;
    }

    return (
      <View style={styles.section}>
        {canAddInModule && (
          <TouchableOpacity
            style={[styles.primaryBtn, { backgroundColor: showForm ? '#475569' : theme.secondary_color }]}
            onPress={() => {
              setEditingStudentId(null);
              setStFirstName('');
              setStLastName('');
              setShowForm(!showForm);
            }}
          >
            <Text style={styles.btnText}>{showForm ? 'Close Form' : `+ Add / Manage ${MODULES.find((m) => m.key === activeModule)?.title}`}</Text>
          </TouchableOpacity>
        )}

        {renderForm()}

        {activeModule === 'academics' && extraData && (
          <>
            {[
              { label: 'Academic Years', rows: extraData.years ?? [], del: '/academic-years', format: (r: any) => `${r.name} (${r.is_current ? 'Current' : 'Past'})` },
              { label: 'Standards / Classes', rows: extraData.standards ?? [], del: '/standards', format: (r: any) => `${r.name}` },
              { label: 'Divisions', rows: extraData.divisions ?? [], del: '/divisions', format: (r: any) => `${r.name}` },
              { label: 'Subjects', rows: extraData.subjects ?? [], del: '/subjects', format: (r: any) => `${r.name} ${r.code ? `(${r.code})` : ''}` },
            ].map((g) => (
              <View key={g.label} style={{ marginBottom: 14 }}>
                <Text style={styles.sectionTitle}>{g.label} ({g.rows.length})</Text>
                {g.rows.map((r: any, idx: number) => (
                  <View key={r.id ?? idx} style={styles.cardRow}>
                    <Text style={[styles.cardTitle, { flex: 1 }]}>{g.format(r)}</Text>
                    <TouchableOpacity style={[styles.miniBtn, { backgroundColor: '#DC2626' }]} onPress={() => handleDeleteAcademic(g.del, r.id)}>
                      <Text style={styles.miniBtnText}>Delete</Text>
                    </TouchableOpacity>
                  </View>
                ))}
              </View>
            ))}
          </>
        )}

        {activeModule === 'calendar' && extraData && (
          <>
            <Text style={styles.sectionTitle}>Holidays ({extraData.holidays?.length ?? 0})</Text>
            {(extraData.holidays ?? []).map((h: any, i: number) => (
              <View key={h.id ?? i} style={styles.card}>
                <Text style={styles.cardTitle}>{h.title ?? h.name}</Text>
                <Text style={styles.cardMeta}>{h.start_date ?? h.date}</Text>
              </View>
            ))}
            <Text style={[styles.sectionTitle, { marginTop: 14 }]}>Events ({extraData.events?.length ?? 0})</Text>
            {(extraData.events ?? []).map((ev: any, i: number) => (
              <View key={ev.id ?? i} style={styles.card}>
                <Text style={styles.cardTitle}>{ev.title ?? ev.name}</Text>
                <Text style={styles.cardMeta}>{ev.start_datetime ?? ev.start_date ?? ev.date}</Text>
              </View>
            ))}
          </>
        )}

        {activeModule === 'qr' && (
          <>
            <TouchableOpacity
              style={[styles.primaryBtn, { backgroundColor: theme.primary_color }]}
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
            {extraData?.student && (
              <View style={styles.card}>
                <Text style={styles.cardTitle}>Digital Student ID</Text>
                <Text style={styles.cardMeta}>
                  {extraData.student.first_name} {extraData.student.last_name} ({extraData.student.admission_number})
                </Text>
                {extraData.qrToken && <Text style={styles.mono}>{extraData.qrToken}</Text>}
                <TouchableOpacity
                  style={[styles.miniBtn, { backgroundColor: theme.primary_color, alignSelf: 'flex-start', marginTop: 10 }]}
                  onPress={() =>
                    runAction(
                      () => apiClient.post(`/students/${extraData.student.id}/qr-code/regenerate`),
                      'QR code regenerated.',
                      'qr'
                    )
                  }
                >
                  <Text style={styles.miniBtnText}>Regenerate QR</Text>
                </TouchableOpacity>
              </View>
            )}
            <Text style={[styles.sectionTitle, { marginTop: 10 }]}>Recent QR Logs ({extraData?.logs?.length ?? 0})</Text>
            {(extraData?.logs ?? []).map((log: any, idx: number) => (
              <View key={log.id ?? idx} style={styles.card}>
                <Text style={styles.cardTitle}>{log.student?.first_name ?? 'Student'} • {log.scan_type}</Text>
                <Text style={styles.cardMeta}>{log.status} • {log.scanned_at ?? log.created_at}</Text>
              </View>
            ))}
          </>
        )}

        {activeModule === 'leaves' && (
          <View style={styles.formCard}>
            <Text style={styles.cardTitle}>Apply for Leave</Text>
            <TextInput style={styles.input} placeholder="Start Date (YYYY-MM-DD)" placeholderTextColor="#94A3B8" value={leaveStart} onChangeText={setLeaveStart} />
            <TextInput style={styles.input} placeholder="End Date (YYYY-MM-DD)" placeholderTextColor="#94A3B8" value={leaveEnd} onChangeText={setLeaveEnd} />
            <TextInput style={styles.input} placeholder="Reason" placeholderTextColor="#94A3B8" value={leaveReason} onChangeText={setLeaveReason} />
            <TouchableOpacity
              style={[styles.primaryBtn, { backgroundColor: theme.primary_color, marginBottom: 0 }]}
              onPress={() => {
                if (!leaveReason.trim()) return Alert.alert('Validation', 'Enter reason.');
                runAction(
                  () => apiClient.post('/leaves', { start_date: leaveStart, end_date: leaveEnd, reason: leaveReason.trim() }),
                  'Leave submitted.',
                  'leaves'
                );
                setLeaveReason('');
              }}
            >
              <Text style={styles.btnText}>Submit Leave</Text>
            </TouchableOpacity>
          </View>
        )}

        {activeModule === 'accounting' && extraData?.summary && (
          <View style={styles.card}>
            <Text style={styles.cardTitle}>Financial Summary</Text>
            <Text style={styles.cardMeta}>{JSON.stringify(extraData.summary)}</Text>
          </View>
        )}

        {!['academics', 'calendar', 'qr'].includes(activeModule ?? '') && (
          <>
            <TextInput
              style={styles.input}
              placeholder="Search records..."
              placeholderTextColor="#94A3B8"
              value={search}
              onChangeText={setSearch}
              autoCapitalize="none"
              autoCorrect={false}
            />
            {filteredItems.length === 0 ? (
              <Text style={styles.emptyText}>No records available for this module.</Text>
            ) : (
              filteredItems.map((item, idx) => (
                <View key={item.id ?? idx} style={styles.card}>
                  <Text style={styles.cardTitle}>
                    {item.first_name
                      ? `${item.first_name} ${item.last_name ?? ''}`
                      : item.title ?? item.name ?? item.subject?.name ?? item.user?.name ?? item.body ?? `Record #${item.id ?? idx + 1}`}
                  </Text>
                  <Text style={styles.cardMeta}>
                    {item.admission_number ? `Adm: ${item.admission_number} • ` : ''}
                    {item.standard?.name ? `${item.standard.name} ` : ''}
                    {item.division?.name ? `- ${item.division.name} • ` : ''}
                    {item.status ? `Status: ${item.status} ` : ''}
                    {item.date ? `Date: ${item.date} ` : ''}
                    {item.due_date ? `Due: ${item.due_date} ` : ''}
                    {item.amount ? `Amount: ₹${item.amount} ` : ''}
                    {item.category ? `Category: ${item.category} ` : ''}
                    {item.reason ? `Reason: ${item.reason} ` : ''}
                    {item.email ? `${item.email}` : ''}
                  </Text>

                  {activeModule === 'students' && (
                    <View style={styles.actionRow}>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: theme.primary_color }]}
                        onPress={() => {
                          setEditingStudentId(item.id);
                          setStFirstName(item.first_name ?? '');
                          setStLastName(item.last_name ?? '');
                          setStStandardId(item.standard_id ?? standards[0]?.id ?? null);
                          setStDivisionId(item.division_id ?? divisions[0]?.id ?? null);
                          setStStatus(item.status ?? 'active');
                          setShowForm(true);
                        }}
                      >
                        <Text style={styles.miniBtnText}>Edit</Text>
                      </TouchableOpacity>
                    </View>
                  )}

                  {activeModule === 'leaves' && item.status === 'pending' && (
                    <View style={styles.actionRow}>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: '#16A34A' }]}
                        onPress={() => runAction(() => apiClient.post(`/leaves/${item.id}/review`, { status: 'approved' }), 'Leave approved.', 'leaves')}
                      >
                        <Text style={styles.miniBtnText}>Approve</Text>
                      </TouchableOpacity>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: '#DC2626' }]}
                        onPress={() => runAction(() => apiClient.post(`/leaves/${item.id}/review`, { status: 'rejected' }), 'Leave rejected.', 'leaves')}
                      >
                        <Text style={styles.miniBtnText}>Reject</Text>
                      </TouchableOpacity>
                    </View>
                  )}

                  {activeModule === 'admissions' && item.status === 'pending' && (
                    <View style={styles.actionRow}>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: '#16A34A' }]}
                        onPress={() => runAction(() => apiClient.post(`/admissions/${item.id}/review`, { status: 'approved' }), 'Application approved.', 'admissions')}
                      >
                        <Text style={styles.miniBtnText}>Approve</Text>
                      </TouchableOpacity>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: '#DC2626' }]}
                        onPress={() => runAction(() => apiClient.post(`/admissions/${item.id}/review`, { status: 'rejected' }), 'Application rejected.', 'admissions')}
                      >
                        <Text style={styles.miniBtnText}>Reject</Text>
                      </TouchableOpacity>
                    </View>
                  )}

                  {activeModule === 'examinations' && (
                    <View style={styles.actionRow}>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: theme.primary_color }]}
                        onPress={() => runAction(() => apiClient.post(`/examinations/${item.id}/publish`), 'Exam published.', 'examinations')}
                      >
                        <Text style={styles.miniBtnText}>Publish</Text>
                      </TouchableOpacity>
                    </View>
                  )}

                  {activeModule === 'library' && (item.available_copies ?? 0) > 0 && studentsList[0]?.id && (
                    <View style={styles.actionRow}>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: theme.primary_color }]}
                        onPress={() =>
                          runAction(
                            () =>
                              apiClient.post('/library/issue', {
                                library_book_id: item.id,
                                student_id: studentsList[0].id,
                                due_date: new Date(Date.now() + 7 * 86400000).toISOString().slice(0, 10),
                              }),
                            `Issued to ${studentsList[0].first_name}.`,
                            'library'
                          )
                        }
                      >
                        <Text style={styles.miniBtnText}>Issue to {studentsList[0].first_name}</Text>
                      </TouchableOpacity>
                    </View>
                  )}

                  {activeModule === 'notifications' && !item.read_at && (
                    <View style={styles.actionRow}>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: theme.primary_color }]}
                        onPress={() => runAction(() => apiClient.post(`/notifications/${item.id}/read`), 'Marked as read.', 'notifications')}
                      >
                        <Text style={styles.miniBtnText}>Mark Read</Text>
                      </TouchableOpacity>
                    </View>
                  )}

                  {activeModule === 'circulars' && studentsList[0]?.id && (
                    <View style={styles.actionRow}>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: theme.primary_color }]}
                        onPress={() =>
                          runAction(
                            () => apiClient.post(`/circulars/${item.id}/acknowledge`, { student_id: studentsList[0].id }),
                            'Circular acknowledged.',
                            'circulars'
                          )
                        }
                      >
                        <Text style={styles.miniBtnText}>Acknowledge</Text>
                      </TouchableOpacity>
                    </View>
                  )}

                  {activeModule === 'homework' && studentsList[0]?.id && (
                    <View style={styles.actionRow}>
                      <TouchableOpacity
                        style={[styles.miniBtn, { backgroundColor: theme.secondary_color }]}
                        onPress={() =>
                          runAction(
                            () =>
                              apiClient.post(`/homework/${item.id}/submit`, {
                                student_id: studentsList[0].id,
                                submission_text: 'Submitted via Mobile App',
                              }),
                            `Submitted for ${studentsList[0].first_name}.`,
                            'homework'
                          )
                        }
                      >
                        <Text style={styles.miniBtnText}>Submit Homework</Text>
                      </TouchableOpacity>
                    </View>
                  )}
                </View>
              ))
            )}
          </>
        )}
      </View>
    );
  };

  return (
    <ScrollView
      style={styles.container}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} />}
    >
      <View style={[styles.header, { backgroundColor: theme.primary_color }]}>
        <View style={styles.headerTop}>
          <View style={{ flex: 1 }}>
            <Text style={styles.headerTitle}>
              {activeModule ? MODULES.find((m) => m.key === activeModule)?.title : portalLabel}
            </Text>
            <Text style={styles.headerSub}>
              {user?.name} ({user?.role?.replace('_', ' ')}) • {user?.school?.name ?? 'School ERP'}
            </Text>
          </View>
          {activeModule && (
            <TouchableOpacity
              style={[styles.backBtn, { backgroundColor: theme.secondary_color }]}
              onPress={() => setActiveModule(null)}
            >
              <Text style={styles.backBtnText}>← Modules</Text>
            </TouchableOpacity>
          )}
        </View>
      </View>

      {!activeModule ? (
        <View style={styles.section}>
          <Text style={styles.sectionTitle}>All System Modules</Text>
          <View style={styles.grid}>
            {MODULES.map((mod) => (
              <TouchableOpacity
                key={mod.key}
                style={styles.moduleCard}
                onPress={() => loadModule(mod.key)}
              >
                <View style={styles.moduleHeader}>
                  <Text style={[styles.moduleTitle, { color: theme.primary_color }]}>{mod.title}</Text>
                  {counts[mod.key] !== undefined && (
                    <View style={[styles.badge, { backgroundColor: theme.secondary_color }]}>
                      <Text style={styles.badgeText}>{counts[mod.key]}</Text>
                    </View>
                  )}
                </View>
                <Text style={styles.moduleSub}>{mod.subtitle}</Text>
              </TouchableOpacity>
            ))}
          </View>

          <TouchableOpacity
            style={[styles.logoutBtn, { backgroundColor: theme.secondary_color }]}
            onPress={async () => {
              await logout();
              router.replace('/(auth)/login');
            }}
          >
            <Text style={styles.btnText}>Sign Out</Text>
          </TouchableOpacity>
        </View>
      ) : (
        renderModuleContent()
      )}
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#F8FAFC' },
  header: { padding: 20, paddingTop: 50 },
  headerTop: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', gap: 10 },
  headerTitle: { fontSize: 22, fontWeight: '700', color: '#FFFFFF' },
  headerSub: { fontSize: 12, color: '#E2E8F0', marginTop: 4 },
  backBtn: { paddingVertical: 8, paddingHorizontal: 12, borderRadius: 8 },
  backBtnText: { color: '#FFFFFF', fontWeight: '700', fontSize: 13 },
  section: { padding: 16 },
  sectionTitle: { fontSize: 16, fontWeight: '700', marginBottom: 12, color: '#0F172A' },
  grid: { flexDirection: 'row', flexWrap: 'wrap', justifyContent: 'space-between' },
  moduleCard: {
    width: '48.5%',
    backgroundColor: '#FFFFFF',
    borderRadius: 12,
    padding: 14,
    marginBottom: 12,
    borderWidth: 1,
    borderColor: '#E2E8F0',
  },
  moduleHeader: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 4 },
  moduleTitle: { fontSize: 15, fontWeight: '700', flex: 1 },
  moduleSub: { fontSize: 12, color: '#64748B' },
  badge: { borderRadius: 9999, paddingHorizontal: 8, paddingVertical: 2 },
  badgeText: { color: '#FFFFFF', fontSize: 11, fontWeight: '700' },
  card: {
    backgroundColor: '#FFFFFF',
    padding: 14,
    borderRadius: 10,
    marginBottom: 10,
    borderWidth: 1,
    borderColor: '#E2E8F0',
  },
  cardRow: {
    backgroundColor: '#FFFFFF',
    padding: 14,
    borderRadius: 10,
    marginBottom: 8,
    borderWidth: 1,
    borderColor: '#E2E8F0',
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  formCard: {
    backgroundColor: '#FFFFFF',
    padding: 16,
    borderRadius: 12,
    marginBottom: 16,
    borderWidth: 1,
    borderColor: '#CBD5E1',
  },
  cardTitle: { fontSize: 15, fontWeight: '600', color: '#0F172A', marginBottom: 4 },
  cardMeta: { fontSize: 13, color: '#64748B', marginTop: 2 },
  emptyText: { textAlign: 'center', color: '#64748B', marginTop: 20, fontSize: 14 },
  fieldLabel: { fontSize: 12, fontWeight: '700', color: '#475569', marginBottom: 6 },
  chip: {
    backgroundColor: '#F1F5F9',
    borderWidth: 1,
    borderColor: '#CBD5E1',
    borderRadius: 9999,
    paddingVertical: 6,
    paddingHorizontal: 12,
  },
  chipText: { fontSize: 12, fontWeight: '600', color: '#0F172A' },
  input: {
    backgroundColor: '#FFFFFF',
    borderWidth: 1,
    borderColor: '#CBD5E1',
    borderRadius: 10,
    padding: 12,
    marginBottom: 10,
    color: '#0F172A',
    fontSize: 14,
  },
  primaryBtn: { padding: 14, borderRadius: 10, alignItems: 'center', marginBottom: 14 },
  logoutBtn: { padding: 14, borderRadius: 10, alignItems: 'center', marginTop: 10 },
  btnText: { color: '#FFFFFF', fontWeight: '700', fontSize: 14 },
  scannerBox: { height: 260, borderRadius: 12, overflow: 'hidden', borderWidth: 2, borderColor: '#CBD5E1', marginBottom: 14 },
  mono: { fontSize: 11, color: '#475569', marginTop: 8, fontFamily: 'monospace' },
  actionRow: { flexDirection: 'row', gap: 10, marginTop: 10 },
  miniBtn: { paddingVertical: 6, paddingHorizontal: 14, borderRadius: 8 },
  miniBtnText: { color: '#FFFFFF', fontWeight: '700', fontSize: 12 },
});
