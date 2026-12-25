<x-filament-panels::page>
    <style>
        .sms-dash-wrap {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .sms-dash-strip {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }
        .sms-dash-pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #3C3C43;
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        .sms-dash-hero-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 14px;
        }
        @media (max-width: 1024px) {
            .sms-dash-hero-grid {
                grid-template-columns: 1fr;
            }
        }
        .sms-dash-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 2px 12px rgba(15, 30, 61, 0.03);
        }
        .sms-dash-hero-card {
            background: linear-gradient(135deg, #FFFFFF 0%, #FAF8F3 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }
        .sms-dash-kpi-grid-5 {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }
        .sms-dash-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }
        .sms-dash-grid-2-1 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 14px;
        }
        .sms-dash-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1200px) {
            .sms-dash-kpi-grid-5,
            .sms-dash-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .sms-dash-grid-3,
            .sms-dash-grid-2-1 {
                grid-template-columns: 1fr;
            }
        }
        .sms-dash-qa-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-top: 10px;
        }
        .sms-dash-qa-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 10px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #0F1E3D;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }
        .sms-dash-qa-btn.is-primary {
            background: var(--jc-primary, #0F1E3D);
            border-color: var(--jc-primary, #0F1E3D);
            color: #FFFFFF;
        }
        .sms-dash-kpi-title {
            font-size: 12px;
            font-weight: 500;
            color: #64748B;
            margin-bottom: 6px;
        }
        .sms-dash-kpi-val {
            font-size: 21px;
            font-weight: 700;
            color: #0F1E3D;
            letter-spacing: -0.02em;
        }
        .sms-dash-kpi-sub {
            font-size: 11.5px;
            color: #64748B;
            margin-top: 4px;
            min-height: 30px;
        }
        .sms-dash-card-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #F1F5F9;
            font-size: 12px;
            font-weight: 600;
            color: #3C3C43;
            text-decoration: none;
        }
        .sms-dash-card-link:hover {
            color: #0F1E3D;
        }
        html.dark .sms-dash-card,
        html.dark .sms-dash-pill-btn,
        html.dark .sms-dash-qa-btn:not(.is-primary) {
            background: #111827 !important;
            border-color: #1F2937 !important;
            color: #F1F5F9 !important;
        }
        html.dark .sms-dash-kpi-val,
        html.dark .sms-dash-card-link {
            color: #F8FAFC !important;
        }
    </style>

    <div class="sms-dash-wrap">
        <div class="sms-dash-strip">
            <button type="button" onclick="window.location.reload()" class="sms-dash-pill-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                <span>Refresh</span>
            </button>
            <a href="/admin/theme-settings" class="sms-dash-pill-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#C9A25A" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" /></svg>
                <span>Customize theme</span>
            </a>
        </div>

        {{-- Hero Welcome + Quick Actions --}}
        <div class="sms-dash-hero-grid">
            <div class="sms-dash-card sms-dash-hero-card">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
                    <div>
                        <div style="font-size:12.5px;color:#64748B;margin-bottom:4px;">{{ now()->format('l, n/j/Y') }}</div>
                        <div style="font-size:24px;font-weight:700;color:#0F1E3D;">{{ $greeting }}, {{ $userName }}</div>
                    </div>
                    <div style="text-align:right;">
                        <div id="sms-live-clock" style="font-size:24px;font-weight:700;color:#0F1E3D;">{{ now()->timezone('Asia/Kolkata')->format('g:i') }} <span style="font-size:12px;font-weight:600;">{{ now()->timezone('Asia/Kolkata')->format('A') }}</span></div>
                        <div style="font-size:12px;color:#64748B;">{{ $schoolName }}</div>
                    </div>
                </div>
                <script>
                    (function () {
                        function updateClock() {
                            const el = document.getElementById('sms-live-clock');
                            if (!el) return;
                            const d = new Date();
                            let h = d.getHours();
                            const m = String(d.getMinutes()).padStart(2, '0');
                            const ampm = h >= 12 ? 'PM' : 'AM';
                            h = h % 12 || 12;
                            el.innerHTML = `${h}:${m} <span style="font-size:12px;font-weight:600;">${ampm}</span>`;
                        }
                        updateClock();
                        setInterval(updateClock, 15000);
                    })();
                </script>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 11px;border-radius:9999px;background:#FFFFFF;border:1px solid #E2E8F0;font-size:12px;">
                        <span style="width:6px;height:6px;border-radius:9999px;background:#EF4444;"></span>
                        <strong>{{ $overdueCount }}</strong> overdue balances
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 11px;border-radius:9999px;background:#FFFFFF;border:1px solid #E2E8F0;font-size:12px;">
                        <span style="width:6px;height:6px;border-radius:9999px;background:#F59E0B;"></span>
                        <strong>{{ $pendingLeaves }}</strong> pending leaves
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 11px;border-radius:9999px;background:#FFFFFF;border:1px solid #E2E8F0;font-size:12px;">
                        <span style="width:6px;height:6px;border-radius:9999px;background:#0F1E3D;"></span>
                        <strong>{{ $pendingPaymentsCount }}</strong> payments to apply
                    </span>
                </div>
            </div>

            <div class="sms-dash-card">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:14px;font-weight:700;color:#0F1E3D;">Quick actions</span>
                    <span style="font-size:11.5px;color:#64748B;">What you do most</span>
                </div>
                <div class="sms-dash-qa-grid">
                    <a href="/admin/payments/create" class="sms-dash-qa-btn is-primary">₹ Record payment</a>
                    <a href="/admin/students/create" class="sms-dash-qa-btn">+ Add Student</a>
                    <a href="/admin/families/create" class="sms-dash-qa-btn">+ Add Family</a>
                    <a href="/admin/student-attendances" class="sms-dash-qa-btn">Mark Attendance</a>
                </div>
            </div>
        </div>

        {{-- Row 1: 5 KPI Cards --}}
        <div class="sms-dash-kpi-grid-5">
            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Total Billed for School Year</div>
                <div class="sms-dash-kpi-val">₹{{ number_format($totalBilled, 2) }}</div>
                <div class="sms-dash-kpi-sub">{{ $totalFamilies }} families · {{ $activeYear }} · the whole year</div>
                <div style="margin-top:12px;display:flex;align-items:center;gap:8px;">
                    <div style="flex:1;height:5px;border-radius:9999px;background:#E2E8F0;overflow:hidden;">
                        <div style="width:{{ $paidPct }}%;height:100%;background:#0F1E3D;border-radius:9999px;"></div>
                    </div>
                    <span style="font-size:11.5px;font-weight:600;color:#0F1E3D;">{{ $paidPct }}%</span>
                </div>
            </div>

            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Total Billed YTD</div>
                <div class="sms-dash-kpi-val">₹{{ number_format($totalBilled, 2) }}</div>
                <div class="sms-dash-kpi-sub">Active academic year {{ $activeYear }}</div>
                <a href="/admin/fee-structures" class="sms-dash-card-link"><span>Open fee structures</span><span>›</span></a>
            </div>

            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Total Paid YTD</div>
                <div class="sms-dash-kpi-val" style="color:#16A34A;">₹{{ number_format($totalPaid, 2) }}</div>
                <div class="sms-dash-kpi-sub">{{ $paidPct }}% collected of total billed</div>
                <a href="/admin/payments" class="sms-dash-card-link"><span>Open payments</span><span>›</span></a>
            </div>

            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Total Outstanding</div>
                <div class="sms-dash-kpi-val" style="color:#DC2626;">₹{{ number_format($totalOutstanding, 2) }}</div>
                <div class="sms-dash-kpi-sub">{{ $overdueCount }} overdue installments</div>
                <a href="/admin/payments" class="sms-dash-card-link"><span>View collections</span><span>›</span></a>
            </div>

            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Total Expenses</div>
                <div class="sms-dash-kpi-val" style="color:#B91C1C;">₹{{ number_format($totalExpenses, 2) }}</div>
                <div class="sms-dash-kpi-sub">Recorded school expenses</div>
                <a href="/admin/expenses" class="sms-dash-card-link"><span>Open expenses</span><span>›</span></a>
            </div>
        </div>

        {{-- Row 2: 3 Analytical Cards --}}
        <div class="sms-dash-grid-3">
            <div class="sms-dash-card">
                <div style="font-size:14px;font-weight:700;color:#0F1E3D;">Fee Collection Status</div>
                <div style="font-size:12px;color:#64748B;margin-bottom:12px;">Of ₹{{ number_format($totalBilled, 0) }} total billed</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                    <div style="background:#ECFDF5;border:1px solid #BBF7D0;border-radius:12px;padding:12px;">
                        <div style="font-size:11.5px;color:#15803D;font-weight:600;">Paid</div>
                        <div style="font-size:17px;font-weight:700;color:#166534;">₹{{ number_format($totalPaid, 2) }}</div>
                        <div style="font-size:11px;color:#16A34A;">{{ $paidPct }}% collected</div>
                    </div>
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px;">
                        <div style="font-size:11.5px;color:#475569;font-weight:600;">Outstanding</div>
                        <div style="font-size:17px;font-weight:700;color:#0F1E3D;">₹{{ number_format($totalOutstanding, 2) }}</div>
                        <div style="font-size:11px;color:#64748B;">{{ 100 - $paidPct }}% remaining</div>
                    </div>
                </div>
                <div style="height:6px;border-radius:9999px;background:#E2E8F0;overflow:hidden;">
                    <div style="width:{{ $paidPct }}%;height:100%;background:#22C55E;"></div>
                </div>
                <a href="/admin/payments" class="sms-dash-card-link"><span>Open fee payments</span><span>›</span></a>
            </div>

            <div class="sms-dash-card">
                <div style="font-size:14px;font-weight:700;color:#0F1E3D;">Overdue by age</div>
                <div style="font-size:12px;color:#64748B;margin-bottom:10px;">Aging breakdown of unpaid installments</div>
                <div style="display:flex;justify-content:center;margin:8px 0 12px;">
                    <div style="width:88px;height:88px;border-radius:9999px;border:10px solid #EF4444;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#0F1E3D;">
                        ₹{{ number_format($age1_30 + $age31_60 + $age61_90 + $age90Plus, 0) }}
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:5px;font-size:12px;">
                    <div style="display:flex;justify-content:space-between;"><span style="color:#64748B;">● 1–30 days</span><strong>₹{{ number_format($age1_30, 0) }}</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:#64748B;">● 31–60 days</span><strong>₹{{ number_format($age31_60, 0) }}</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:#64748B;">● 61–90 days</span><strong>₹{{ number_format($age61_90, 0) }}</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:#64748B;">● 90+ days</span><strong>₹{{ number_format($age90Plus, 0) }}</strong></div>
                </div>
            </div>

            <div class="sms-dash-card">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:14px;font-weight:700;color:#0F1E3D;">Overdue balances</span>
                    <span style="background:#FEE2E2;color:#DC2626;font-size:11px;font-weight:700;padding:2px 8px;border-radius:9999px;">{{ $overdueCount }}</span>
                </div>
                <div style="font-size:12px;color:#64748B;margin-bottom:10px;">Biggest balances first</div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    @forelse ($topOverdue as $item)
                        <div>
                            <div style="display:flex;justify-content:space-between;font-size:12.5px;font-weight:600;color:#0F1E3D;margin-bottom:3px;">
                                <span>{{ $item['name'] }}</span>
                                <span>₹{{ number_format($item['balance'], 0) }}</span>
                            </div>
                            <div style="height:4px;border-radius:9999px;background:#FEE2E2;">
                                <div style="width:70%;height:100%;background:#EF4444;border-radius:9999px;"></div>
                            </div>
                        </div>
                    @empty
                        <div style="font-size:12.5px;color:#94A3B8;padding:18px 0;">No overdue balances.</div>
                    @endforelse
                </div>
                <a href="/admin/payments" class="sms-dash-card-link"><span>Open Collections</span><span>›</span></a>
            </div>
        </div>

        {{-- Row 3: Collections Line Chart + This Month Gauge --}}
        <div class="sms-dash-grid-2-1">
            <div class="sms-dash-card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <div>
                        <div style="font-size:14px;font-weight:700;color:#0F1E3D;">Collections by month: due vs. collected</div>
                        <div style="font-size:12px;color:#64748B;">Last 6 months overview</div>
                    </div>
                    <div style="display:flex;gap:12px;font-size:12px;color:#64748B;">
                        <span>--- Due</span>
                        <span style="color:#16A34A;font-weight:600;">● Collected</span>
                    </div>
                </div>
                @php
                    $maxVal = max(1, collect($monthlySeries)->max(fn ($m) => max($m['due'], $m['collected'])));
                    $ptsDue = [];
                    $ptsCol = [];
                    foreach ($monthlySeries as $idx => $m) {
                        $x = 40 + ($idx * 100);
                        $yDue = 130 - (($m['due'] / $maxVal) * 100);
                        $yCol = 130 - (($m['collected'] / $maxVal) * 100);
                        $ptsDue[] = "{$x},{$yDue}";
                        $ptsCol[] = "{$x},{$yCol}";
                    }
                @endphp
                <svg viewBox="0 0 580 160" style="width:100%;height:170px;">
                    <line x1="20" y1="30" x2="560" y2="30" stroke="#F1F5F9" />
                    <line x1="20" y1="80" x2="560" y2="80" stroke="#F1F5F9" />
                    <line x1="20" y1="130" x2="560" y2="130" stroke="#E2E8F0" />
                    <polyline fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="4 4" points="{{ implode(' ', $ptsDue) }}" />
                    <polyline fill="none" stroke="#22C55E" stroke-width="2.5" points="{{ implode(' ', $ptsCol) }}" />
                    @foreach ($monthlySeries as $idx => $m)
                        @php
                            $x = 40 + ($idx * 100);
                            $yCol = 130 - (($m['collected'] / $maxVal) * 100);
                        @endphp
                        <circle cx="{{ $x }}" cy="{{ $yCol }}" r="4" fill="#FFFFFF" stroke="#22C55E" stroke-width="2.5" />
                        <text x="{{ $x }}" y="150" text-anchor="middle" font-size="11" fill="#64748B">{{ $m['label'] }}</text>
                    @endforeach
                </svg>
            </div>

            <div class="sms-dash-card">
                <div style="font-size:14px;font-weight:700;color:#0F1E3D;">Collection this month</div>
                <div style="font-size:12px;color:#64748B;margin-bottom:12px;">{{ now()->format('F Y') }} · paid vs. due</div>
                <div style="text-align:center;margin:10px 0 14px;">
                    <div style="display:inline-flex;align-items:center;justify-content:center;width:120px;height:70px;border-radius:120px 120px 0 0;border:12px solid #22C55E;border-bottom:none;font-size:20px;font-weight:700;color:#0F1E3D;padding-top:16px;">
                        {{ $monthPct }}%
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                    <div style="background:#ECFDF5;border-radius:10px;padding:10px;">
                        <div style="font-size:11px;color:#15803D;">Paid this month</div>
                        <div style="font-size:15px;font-weight:700;color:#166534;">₹{{ number_format($monthPaid, 0) }}</div>
                    </div>
                    <div style="background:#F8FAFC;border-radius:10px;padding:10px;">
                        <div style="font-size:11px;color:#64748B;">Due this month</div>
                        <div style="font-size:15px;font-weight:700;color:#0F1E3D;">₹{{ number_format($monthDue, 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 4: 4 Compact Cards --}}
        <div class="sms-dash-grid-4">
            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Today's payments</div>
                <div class="sms-dash-kpi-val" style="color:#16A34A;">₹{{ number_format($todayPayments, 0) }}</div>
                <div class="sms-dash-kpi-sub">Collected today</div>
                <a href="/admin/payments" class="sms-dash-card-link"><span>Open payments</span><span>›</span></a>
            </div>
            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Pending leaves</div>
                <div class="sms-dash-kpi-val">{{ $pendingLeaves }}</div>
                <div class="sms-dash-kpi-sub">Awaiting review</div>
                <a href="/admin/leave-applications" class="sms-dash-card-link"><span>Open leaves</span><span>›</span></a>
            </div>
            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Pending admissions</div>
                <div class="sms-dash-kpi-val">{{ $pendingAdmissions }}</div>
                <div class="sms-dash-kpi-sub">Submitted / under review</div>
                <a href="/admin/admission-applications" class="sms-dash-card-link"><span>Open admissions</span><span>›</span></a>
            </div>
            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Library books</div>
                <div class="sms-dash-kpi-val">{{ $totalBooks }}</div>
                <div class="sms-dash-kpi-sub">Total catalog titles</div>
                <a href="/admin/library-books" class="sms-dash-card-link"><span>Open library</span><span>›</span></a>
            </div>
        </div>

        {{-- Row 5: Recent Activity + Enrollment + Attendance Today --}}
        <div class="sms-dash-grid-3">
            <div class="sms-dash-card">
                <div style="font-size:14px;font-weight:700;color:#0F1E3D;">Recent activity</div>
                <div style="font-size:12px;color:#64748B;margin-bottom:10px;">Latest fee payments</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    @forelse ($recentPayments as $pmt)
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;background:#F8FAFC;border-radius:10px;font-size:12.5px;">
                            <span style="font-weight:600;color:#0F1E3D;">{{ $pmt->student?->full_name ?? 'Payment #' . $pmt->id }}</span>
                            <span style="font-weight:700;color:#16A34A;">₹{{ number_format((float) $pmt->total_amount, 0) }}</span>
                        </div>
                    @empty
                        <div style="font-size:12.5px;color:#94A3B8;padding:12px 0;">No recent payments yet.</div>
                    @endforelse
                </div>
                <a href="/admin/payments" class="sms-dash-card-link"><span>All payments</span><span>›</span></a>
            </div>

            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Enrollment</div>
                <div class="sms-dash-kpi-val">{{ $totalStudents }}</div>
                <div class="sms-dash-kpi-sub">Active enrolled students</div>
                <a href="/admin/students" class="sms-dash-card-link"><span>Open students</span><span>›</span></a>
            </div>

            <div class="sms-dash-card">
                <div class="sms-dash-kpi-title">Attendance today</div>
                <div class="sms-dash-kpi-val">{{ $attendanceTodayTotal > 0 ? $attendanceTodayPresent . ' / ' . $attendanceTodayTotal : '—' }}</div>
                <div class="sms-dash-kpi-sub">{{ $attendanceTodayTotal > 0 ? 'Present / marked today' : 'Attendance not taken yet today' }}</div>
                <a href="/admin/student-attendances" class="sms-dash-card-link"><span>Take attendance</span><span>›</span></a>
            </div>
        </div>
    </div>
</x-filament-panels::page>
