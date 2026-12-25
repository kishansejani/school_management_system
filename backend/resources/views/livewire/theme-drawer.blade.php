<div>
    <style>
        @keyframes smsFabPulse {
            0% {
                transform: scale(1);
                opacity: 0.65;
            }
            70% {
                transform: scale(1.42);
                opacity: 0;
            }
            100% {
                transform: scale(1.42);
                opacity: 0;
            }
        }
        @keyframes smsFabBreathe {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.06);
            }
        }
        .sms-fab-settings {
            position: fixed;
            bottom: 22px;
            right: 22px;
            z-index: 45;
            width: 48px;
            height: 48px;
            border-radius: 9999px;
            border: none;
            background: var(--jc-primary, #0F1E3D);
            color: #FFFFFF;
            box-shadow: 0 8px 22px rgba(15, 30, 61, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            animation: smsFabBreathe 2.6s ease-in-out infinite;
            transition: box-shadow 0.2s ease;
        }
        .sms-fab-settings::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            border: 2px solid var(--jc-secondary, #C9A25A);
            animation: smsFabPulse 2.2s cubic-bezier(0.24, 0, 0.38, 1) infinite;
            pointer-events: none;
        }
        .sms-fab-settings svg {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sms-fab-settings:hover {
            animation-play-state: paused;
            box-shadow: 0 10px 28px rgba(15, 30, 61, 0.38);
        }
        .sms-fab-settings:hover svg {
            transform: rotate(180deg);
        }
        .sms-drawer-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(15, 30, 61, 0.42);
            backdrop-filter: blur(3px);
            display: flex;
            justify-content: flex-end;
        }
        .sms-drawer-panel {
            width: 440px;
            max-width: 96vw;
            height: 100vh;
            background: #FFFFFF;
            border-left: 1px solid #E5E7EB;
            box-shadow: -12px 0 40px rgba(15, 30, 61, 0.18);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        html.dark .sms-drawer-panel {
            background: #111827;
            border-left-color: #1F2937;
            color: #F1F5F9;
        }
        .sms-drawer-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid #E5E7EB;
            flex-shrink: 0;
        }
        html.dark .sms-drawer-head {
            border-bottom-color: #1F2937;
        }
        .sms-drawer-body {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 16px 18px 28px;
        }
        .sms-dr-btn {
            padding: 6px 11px;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #3C3C43;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
        }
        .sms-dr-save {
            padding: 7px 14px;
            border-radius: 8px;
            border: none;
            background: #0F1E3D;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .sms-dr-section {
            padding: 12px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        html.dark .sms-dr-section {
            border-bottom-color: #1F2937;
        }
        .sms-dr-swatch {
            width: 22px;
            height: 22px;
            border-radius: 9999px;
            border: 1px solid rgba(15, 30, 61, 0.18);
            cursor: pointer;
        }
        .sms-dr-swatch.is-first {
            width: 28px;
            height: 28px;
            border-radius: 7px;
        }
        .sms-dr-swatch.is-active {
            box-shadow: 0 0 0 2px #FFFFFF, 0 0 0 4px #0F1E3D;
        }
    </style>

    <button
        type="button"
        class="sms-fab-settings"
        title="Theme Customizer"
        wire:click="toggleDrawer"
    >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" style="width:22px;height:22px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>
    </button>

    @if ($open)
        @php
            $palette = ['#0284C7', '#06B6D4', '#22C55E', '#F59E0B', '#EF4444', '#9333EA', '#6366F1', '#EC4899'];
            $rows = [
                'Custom Colors' => [
                    ['key' => 'primary_color', 'label' => 'Active / Primary Color', 'swatches' => array_merge(['#0F1E3D'], $palette)],
                    ['key' => 'accent_color', 'label' => 'Accent Color', 'swatches' => ['#C9A25A', '#B45309', '#10B981', '#06B6D4', '#F59E0B', '#EF4444', '#9333EA', '#6366F1']],
                ],
                'Process Button' => [
                    ['key' => 'process_btn_bg', 'label' => 'Background Color', 'swatches' => ['#0F1E3D', '#3B4252', '#6B9080', '#E9C46A', '#E76F51']],
                    ['key' => 'process_btn_hover_bg', 'label' => 'Hover Background Color', 'swatches' => ['#0A1429', '#2E3440', '#52796F', '#D4A373', '#D64550']],
                ],
                'Sub-tabs' => [
                    ['key' => 'subtab_active_bg', 'label' => 'Active Tab Background', 'swatches' => array_merge(['#0F1E3D'], $palette)],
                    ['key' => 'subtab_active_text', 'label' => 'Active Tab Text', 'swatches' => ['#ffffff', '#F8FAFC', '#0F1E3D', '#0284C7']],
                ],
                'Sidebar Colors' => [
                    ['key' => 'sidebar_bg_color', 'label' => 'Sidebar Background Color', 'swatches' => ['rgba(255, 255, 255, 0.35)', '#1E293B', '#334155', '#0F1E3D', '#0A1429', '#ECFDF5'], 'input' => true],
                    ['key' => 'sidebar_text_color', 'label' => 'Sidebar Text Color', 'swatches' => ['#3c3c43', '#1E293B', '#0F1E3D', '#0284C7']],
                    ['key' => 'sidebar_icon_color', 'label' => 'Sidebar Icon Color', 'swatches' => ['#C9A25A', '#475569', '#0284C7', '#22C55E', '#F59E0B', '#9333EA']],
                    ['key' => 'sidebar_active_color', 'label' => 'Sidebar Active Color', 'swatches' => array_merge(['#0F1E3D'], $palette)],
                    ['key' => 'sidebar_hover_color', 'label' => 'Sidebar Item Hover Color', 'swatches' => ['rgba(0, 0, 0, 0.04)', '#F1F5F9', '#E2E8F0', '#FEF2F2'], 'input' => true],
                ],
                'Icon Color' => [
                    ['key' => 'icon_color', 'label' => 'Icon Color', 'swatches' => array_merge(['#C9A25A', '#0F1E3D'], $palette)],
                    ['key' => 'icon_color_edit', 'label' => 'Icon Color — Edit', 'swatches' => ['#C9A25A', '#0284C7', '#0EA5E9', '#9333EA', '#0F1E3D']],
                    ['key' => 'icon_color_delete', 'label' => 'Icon Color — Delete', 'swatches' => ['#C9A25A', '#EF4444', '#F59E0B', '#64748B', '#0F1E3D']],
                ],
            ];
            $mode = $theme['default_theme_mode'] ?? 'light';
        @endphp

        <div class="sms-drawer-backdrop" wire:click.self="toggleDrawer">
            <div class="sms-drawer-panel">
                <div class="sms-drawer-head">
                    <div style="display:flex;align-items:center;gap:8px;font-weight:600;font-size:15px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#C9A25A" style="width:20px;height:20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                        </svg>
                        <span>Theme Customizer</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;">
                        <button type="button" class="sms-dr-btn" wire:click="useForEveryone">Use for everyone</button>
                        <button type="button" class="sms-dr-btn" wire:click="resetThemeDefaults">Reset</button>
                        <button type="button" class="sms-dr-btn" wire:click="toggleDrawer">×</button>
                    </div>
                </div>

                <div class="sms-drawer-body">
                    <div style="border:1px solid #E5E7EB;border-radius:12px;padding:12px;margin-bottom:14px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                            <span style="font-size:12.5px;font-weight:600;color:#64748B;">Saved Themes &amp; Presets</span>
                            <button type="button" class="sms-dr-save" wire:click="saveTheme">Save Current Theme</button>
                        </div>
                        <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
                            <button type="button" @click="open = !open" style="width:100%;padding:8px 10px;border:1px solid #E2E8F0;border-radius:8px;font-size:13px;background:#FFFFFF;color:#0F1E3D;display:flex;align-items:center;justify-content:space-between;cursor:pointer;">
                                <span>{{ $selectedPreset }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:14px;height:14px;color:#64748B;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>
                            <div x-show="open" x-cloak class="sms-custom-dropdown" style="left:0;right:0;width:100%;">
                                @foreach (array_keys($this->getPresets()) as $presetName)
                                    <button
                                        type="button"
                                        class="sms-custom-dropdown-item {{ $selectedPreset === $presetName ? 'is-active' : '' }}"
                                        wire:click="applyPreset('{{ $presetName }}')"
                                        @click="open = false"
                                    >
                                        <span>{{ $presetName }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @foreach ($rows as $sectionTitle => $items)
                        <div class="sms-dr-section">
                            <div style="font-size:11.5px;font-weight:700;color:#64748B;margin-bottom:8px;">{{ $sectionTitle }}</div>
                            @foreach ($items as $item)
                                @php
                                    $key = $item['key'];
                                    $currentVal = $theme[$key] ?? '';
                                @endphp
                                <div style="margin-bottom:10px;">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                                        <span style="font-size:12.5px;font-weight:500;">{{ $item['label'] }}</span>
                                        <span style="font-size:11px;color:#64748B;font-family:monospace;">{{ $currentVal }}</span>
                                    </div>
                                    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:7px;">
                                        @foreach ($item['swatches'] as $idx => $swatch)
                                            <button
                                                type="button"
                                                wire:click="setThemeColor('{{ $key }}', '{{ $swatch }}')"
                                                class="sms-dr-swatch {{ $idx === 0 ? 'is-first' : '' }} {{ strcasecmp($currentVal, $swatch) === 0 ? 'is-active' : '' }}"
                                                style="background:{{ $swatch }};"
                                            ></button>
                                        @endforeach
                                    </div>
                                    @if (! empty($item['input']))
                                        <input
                                            type="text"
                                            style="margin-top:6px;width:100%;padding:6px 10px;border:1px solid #E2E8F0;border-radius:7px;font-size:12px;font-family:monospace;"
                                            value="{{ $currentVal }}"
                                            wire:change="setThemeColor('{{ $key }}', $event.target.value)"
                                        />
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                    <div class="sms-dr-section" style="border-bottom:none;">
                        <div style="font-size:11.5px;font-weight:700;color:#64748B;margin-bottom:8px;">Appearance</div>
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">
                            <button type="button" wire:click="setThemeColor('default_theme_mode', 'light')" style="padding:10px 6px;border-radius:8px;border:1px solid #E2E8F0;background:{{ $mode === 'light' ? '#E5E7EB' : '#FFFFFF' }};color:#0F1E3D;font-size:12px;font-weight:600;cursor:pointer;">Light</button>
                            <button type="button" wire:click="setThemeColor('default_theme_mode', 'dark')" style="padding:10px 6px;border-radius:8px;border:1px solid #E2E8F0;background:{{ $mode === 'dark' ? '#E5E7EB' : '#FFFFFF' }};color:#0F1E3D;font-size:12px;font-weight:600;cursor:pointer;">Dark</button>
                            <button type="button" wire:click="setThemeColor('default_theme_mode', 'system')" style="padding:10px 6px;border-radius:8px;border:1px solid #E2E8F0;background:{{ $mode === 'system' ? '#E5E7EB' : '#FFFFFF' }};color:#0F1E3D;font-size:12px;font-weight:600;cursor:pointer;">Auto</button>
                        </div>
                        <div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center;">
                            <a href="/admin/theme-settings" style="font-size:12px;color:#0284C7;text-decoration:underline;">Open Full Theme Page</a>
                            <button type="button" class="sms-dr-save" wire:click="saveTheme">Apply &amp; Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
