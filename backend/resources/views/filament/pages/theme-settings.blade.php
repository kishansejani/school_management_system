<x-filament-panels::page>
    <style>
        .sms-swatch-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }
        .sms-preset-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 12px;
            font-weight: 600;
            color: #0F1E3D;
            cursor: pointer;
        }
        .sms-preset-dot {
            width: 12px;
            height: 12px;
            border-radius: 9999px;
            display: inline-block;
        }
    </style>

    <div class="sms-swatch-bar">
        <span style="font-size:12px;font-weight:700;color:#64748b;margin-right:4px;">Quick Presets:</span>
        <button type="button" class="sms-preset-btn" wire:click="applyPreset('default')">
            <span class="sms-preset-dot" style="background:#0F1E3D;"></span> Navy & Gold (Default)
        </button>
        <button type="button" class="sms-preset-btn" wire:click="applyPreset('royal')">
            <span class="sms-preset-dot" style="background:#3C5890;"></span> Royal Blue & Gold
        </button>
        <button type="button" class="sms-preset-btn" wire:click="applyPreset('emerald')">
            <span class="sms-preset-dot" style="background:#065F46;"></span> Emerald & Gold
        </button>
        <button type="button" class="sms-preset-btn" wire:click="applyPreset('indigo')">
            <span class="sms-preset-dot" style="background:#4F46E5;"></span> Indigo & Sky
        </button>
    </div>

    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end gap-3">
            <x-filament::button type="submit">
                Save Current Theme & Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
