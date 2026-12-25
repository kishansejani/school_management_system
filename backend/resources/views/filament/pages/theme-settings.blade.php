<x-filament-panels::page>
    <style>
        .sms-tc-wrap {
            background: #ffffff;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 30, 61, 0.05);
            overflow: hidden;
        }
        .sms-tc-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid #E5E7EB;
            background: #FFFFFF;
        }
        .sms-tc-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 600;
            color: #0F1E3D;
        }
        .sms-tc-top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sms-tc-outline-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            font-size: 13px;
            font-weight: 500;
            color: #3C3C43;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .sms-tc-outline-btn:hover {
            background: #F8FAFC;
        }
        .sms-tc-body {
            padding: 18px 20px 24px;
        }
        .sms-tc-preset-card {
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            background: #FFFFFF;
        }
        .sms-tc-preset-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .sms-tc-preset-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 500;
            color: #3C3C43;
        }
        .sms-tc-save-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            background: #0F1E3D;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .sms-tc-save-btn:hover {
            background: #0A1429;
        }
        .sms-tc-preset-select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: #0F1E3D;
            background: #FFFFFF;
        }
        .sms-tc-section {
            padding: 14px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .sms-tc-section:last-child {
            border-bottom: none;
        }
        .sms-tc-section-title {
            font-size: 12.5px;
            font-weight: 600;
            color: #64748B;
            margin-bottom: 10px;
        }
        .sms-tc-row {
            margin-bottom: 12px;
        }
        .sms-tc-row:last-child {
            margin-bottom: 0;
        }
        .sms-tc-row-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .sms-tc-row-label {
            font-size: 13px;
            font-weight: 500;
            color: #1E293B;
        }
        .sms-tc-row-val {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            color: #64748B;
        }
        .sms-tc-swatches {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .sms-tc-swatch-primary {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid rgba(15, 30, 61, 0.15);
            cursor: pointer;
            transition: transform 0.12s ease;
        }
        .sms-tc-swatch {
            width: 24px;
            height: 24px;
            border-radius: 9999px;
            border: 1px solid rgba(15, 30, 61, 0.15);
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .sms-tc-swatch.is-active,
        .sms-tc-swatch-primary.is-active {
            box-shadow: 0 0 0 2px #FFFFFF, 0 0 0 4px #0F1E3D;
        }
        .sms-tc-swatch:hover,
        .sms-tc-swatch-primary:hover {
            transform: scale(1.08);
        }
        .sms-tc-rgba-input {
            margin-top: 8px;
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12.5px;
            color: #3C3C43;
            background: #FFFFFF;
        }
        .sms-tc-appearance-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .sms-tc-appearance-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 14px 12px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #3C3C43;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }
        .sms-tc-appearance-btn.is-active {
            background: #E5E7EB;
            border-color: #CBD5E1;
            color: #0F1E3D;
            font-weight: 600;
        }
    </style>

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
            'Cancel Button' => [
                ['key' => 'cancel_btn_bg', 'label' => 'Background Color', 'swatches' => ['rgba(255, 255, 255, 0.35)', '#F3F4F6', '#E5E7EB', '#CBD5E1']],
                ['key' => 'cancel_btn_hover_bg', 'label' => 'Hover Background Color', 'swatches' => ['rgba(255, 255, 255, 0.55)', '#E5E7EB', '#D1D5DB', '#94A3B8']],
                ['key' => 'cancel_btn_text', 'label' => 'Text Color', 'swatches' => ['#0F1E3D', '#0284C7', '#1E293B', '#EF4444', '#22C55E']],
            ],
            'Dropdown Active Item' => [
                ['key' => 'dropdown_active_text', 'label' => 'Text Color', 'swatches' => ['#0F1E3D', '#0284C7', '#1E293B', '#EF4444', '#22C55E']],
                ['key' => 'dropdown_active_bg', 'label' => 'Background Color', 'swatches' => ['rgba(15, 30, 61, 0.08)', '#F1F5F9', '#FEF2F2', '#ECFDF5']],
            ],
            'Sub-tabs' => [
                ['key' => 'subtab_active_bg', 'label' => 'Active Tab Background', 'swatches' => array_merge(['#0F1E3D'], $palette)],
                ['key' => 'subtab_active_text', 'label' => 'Active Tab Text', 'swatches' => ['#ffffff', '#F8FAFC', '#0F1E3D', '#0284C7']],
            ],
            'Sidebar Colors' => [
                ['key' => 'sidebar_bg_color', 'label' => 'Sidebar Background Color', 'swatches' => ['rgba(255, 255, 255, 0.35)', '#1E293B', '#334155', '#0F1E3D', '#0A1429', '#ECFDF5', '#F8FAFC'], 'input' => true],
                ['key' => 'sidebar_text_color', 'label' => 'Sidebar Text Color', 'swatches' => ['#3c3c43', '#1E293B', '#0F1E3D', '#0284C7']],
                ['key' => 'sidebar_icon_color', 'label' => 'Sidebar Icon Color', 'swatches' => ['#C9A25A', '#475569', '#0284C7', '#22C55E', '#F59E0B', '#9333EA', '#B45309']],
                ['key' => 'sidebar_active_color', 'label' => 'Sidebar Active Color', 'swatches' => array_merge(['#0F1E3D'], $palette)],
                ['key' => 'sidebar_hover_color', 'label' => 'Sidebar Item Hover Color', 'swatches' => ['rgba(0, 0, 0, 0.04)', '#F1F5F9', '#E2E8F0', '#FEF2F2', '#F0FDF4', '#F5F3FF'], 'input' => true],
            ],
            'Icon Color' => [
                ['key' => 'icon_color', 'label' => 'Icon Color', 'swatches' => array_merge(['#C9A25A', '#0F1E3D'], $palette)],
                ['key' => 'icon_color_view', 'label' => 'Icon Color — View', 'swatches' => ['#C9A25A', '#10B981', '#06B6D4', '#0284C7', '#6366F1', '#0F1E3D']],
                ['key' => 'icon_color_edit', 'label' => 'Icon Color — Edit', 'swatches' => ['#C9A25A', '#F59E0B', '#9333EA', '#0284C7', '#0EA5E9', '#0F1E3D']],
                ['key' => 'icon_color_delete', 'label' => 'Icon Color — Delete', 'swatches' => ['#C9A25A', '#EF4444', '#F97316', '#F59E0B', '#64748B', '#0F1E3D']],
                ['key' => 'icon_color_toggle', 'label' => 'Icon Color — Toggle / Status', 'swatches' => ['#C9A25A', '#22C55E', '#64748B', '#F59E0B', '#EF4444', '#0F1E3D']],
                ['key' => 'icon_color_print', 'label' => 'Icon Color — Print / Export', 'swatches' => ['#C9A25A', '#64748B', '#06B6D4', '#0284C7', '#0F1E3D']],
            ],
            'Shadow Color' => [
                ['key' => 'shadow_color', 'label' => 'Shadow Color', 'swatches' => ['#0F1E3D', '#0284C7', '#06B6D4', '#22C55E', '#F59E0B', '#EF4444', '#9333EA', '#C9A25A']],
            ],
        ];
    @endphp

    <div class="sms-tc-wrap">
        <div class="sms-tc-topbar">
            <div class="sms-tc-title">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#C9A25A" stroke-width="1.8" style="width:22px;height:22px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                </svg>
                <span>Theme Customizer</span>
            </div>
            <div class="sms-tc-top-actions">
                <button type="button" class="sms-tc-outline-btn" wire:click="useForEveryone">
                    Use for everyone
                </button>
                <button type="button" class="sms-tc-outline-btn" wire:click="resetThemeDefaults">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:15px;height:15px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Reset Theme Defaults
                </button>
            </div>
        </div>

        <div class="sms-tc-body">
            <div class="sms-tc-preset-card">
                <div class="sms-tc-preset-head">
                    <div class="sms-tc-preset-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="#64748B" style="width:16px;height:16px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                        </svg>
                        <span>Saved Themes &amp; Presets</span>
                    </div>
                    <button type="button" class="sms-tc-save-btn" wire:click="saveTheme">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:15px;height:15px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4Z" />
                        </svg>
                        Save Current Theme
                    </button>
                </div>
                <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
                    <button type="button" @click="open = !open" class="sms-tc-preset-select" style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;text-align:left;">
                        <span>{{ $selectedPreset }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:15px;height:15px;color:#64748B;">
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
                                @if ($selectedPreset === $presetName)
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:14px;height:14px;"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            @foreach ($rows as $sectionTitle => $items)
                <div class="sms-tc-section">
                    <div class="sms-tc-section-title">{{ $sectionTitle }}</div>
                    @foreach ($items as $item)
                        @php
                            $key = $item['key'];
                            $currentVal = $theme[$key] ?? '';
                        @endphp
                        <div class="sms-tc-row">
                            <div class="sms-tc-row-head">
                                <span class="sms-tc-row-label">{{ $item['label'] }}</span>
                                <span class="sms-tc-row-val">{{ $currentVal }}</span>
                            </div>
                            <div class="sms-tc-swatches">
                                @foreach ($item['swatches'] as $idx => $swatch)
                                    <button
                                        type="button"
                                        title="{{ $swatch }}"
                                        wire:click="setThemeColor('{{ $key }}', '{{ $swatch }}')"
                                        class="{{ $idx === 0 ? 'sms-tc-swatch-primary' : 'sms-tc-swatch' }} {{ strcasecmp($currentVal, $swatch) === 0 ? 'is-active' : '' }}"
                                        style="background: {{ $swatch }};"
                                    ></button>
                                @endforeach
                            </div>
                            @if (! empty($item['input']))
                                <input
                                    type="text"
                                    class="sms-tc-rgba-input"
                                    value="{{ $currentVal }}"
                                    wire:change="setThemeColor('{{ $key }}', $event.target.value)"
                                />
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach

            <div class="sms-tc-section">
                <div class="sms-tc-section-title">Appearance</div>
                @php $mode = $theme['default_theme_mode'] ?? 'light'; @endphp
                <div class="sms-tc-appearance-grid">
                    <button type="button" wire:click="setThemeColor('default_theme_mode', 'light')" class="sms-tc-appearance-btn {{ $mode === 'light' ? 'is-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" style="width:18px;height:18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                        <span>Light</span>
                    </button>
                    <button type="button" wire:click="setThemeColor('default_theme_mode', 'dark')" class="sms-tc-appearance-btn {{ $mode === 'dark' ? 'is-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" style="width:18px;height:18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>
                        <span>Dark</span>
                    </button>
                    <button type="button" wire:click="setThemeColor('default_theme_mode', 'system')" class="sms-tc-appearance-btn {{ $mode === 'system' ? 'is-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" style="width:18px;height:18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                        </svg>
                        <span>Auto</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 20px;">
        <form wire:submit="save" class="space-y-6">
            {{ $this->form }}

            <div class="flex justify-end gap-3">
                <x-filament::button type="submit">
                    Save Branding &amp; Payment Settings
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
