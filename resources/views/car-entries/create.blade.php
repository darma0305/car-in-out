<x-app-layout>
    <x-slot name="header">
        <h2 style="font-weight: 600; font-size: 1.25rem; color: #1f2937; line-height: 1.75;">
            Catat Mobil Masuk
        </h2>
    </x-slot>

    <div style="padding: 1.5rem 0;">
        <div style="max-width: 80rem; margin: 0 auto; padding: 0 1.5rem;">
            <div style="background-color: white; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 0.5rem;">
                <div style="padding: 1.5rem; background-color: white; border-bottom: 1px solid #e5e7eb;">
                    <form method="POST" action="{{ route('car-entries.store') }}">
                        @csrf
                        
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #374151; font-size: 0.875rem; font-weight: 700; margin-bottom: 0.5rem;" for="license_plate">
                                Plat Nomor *
                            </label>
                            <input type="text" 
                                   name="license_plate" 
                                   id="license_plate"
                                   style="box-shadow: 0 1px 2px rgba(0,0,0,0.05); appearance: none; border: 1px solid #d1d5db; border-radius: 0.375rem; width: 100%; padding: 0.5rem 0.75rem; color: #374151; line-height: 1.25; font-size: 1rem;"
                                   value="{{ old('license_plate') }}"
                                   required
                                   placeholder="Contoh: B 1234 ABC"
                                   onfocus="this.style.outline='2px solid #3b82f6'; this.style.outlineOffset='2px';"
                                   onblur="this.style.outline='none';">
                            @error('license_plate')
                                <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #374151; font-size: 0.875rem; font-weight: 700; margin-bottom: 0.5rem;" for="driver_name">
                                Nama Supir
                            </label>
                            <input type="text" 
                                   name="driver_name" 
                                   id="driver_name"
                                   style="box-shadow: 0 1px 2px rgba(0,0,0,0.05); appearance: none; border: 1px solid #d1d5db; border-radius: 0.375rem; width: 100%; padding: 0.5rem 0.75rem; color: #374151; line-height: 1.25; font-size: 1rem;"
                                   value="{{ old('driver_name') }}"
                                   placeholder="Nama pengemudi"
                                   onfocus="this.style.outline='2px solid #3b82f6'; this.style.outlineOffset='2px';"
                                   onblur="this.style.outline='none';">
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #374151; font-size: 0.875rem; font-weight: 700; margin-bottom: 0.5rem;" for="purpose">
                                Tujuan
                            </label>
                            <input type="text" 
                                   name="purpose" 
                                   id="purpose"
                                   style="box-shadow: 0 1px 2px rgba(0,0,0,0.05); appearance: none; border: 1px solid #d1d5db; border-radius: 0.375rem; width: 100%; padding: 0.5rem 0.75rem; color: #374151; line-height: 1.25; font-size: 1rem;"
                                   value="{{ old('purpose') }}"
                                   placeholder="Contoh: Antar barang, Jemput material"
                                   onfocus="this.style.outline='2px solid #3b82f6'; this.style.outlineOffset='2px';"
                                   onblur="this.style.outline='none';">
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #374151; font-size: 0.875rem; font-weight: 700; margin-bottom: 0.5rem;" for="notes">
                                Catatan Tambahan
                            </label>
                            <textarea name="notes" 
                                      id="notes"
                                      rows="3"
                                      style="box-shadow: 0 1px 2px rgba(0,0,0,0.05); appearance: none; border: 1px solid #d1d5db; border-radius: 0.375rem; width: 100%; padding: 0.5rem 0.75rem; color: #374151; line-height: 1.25; font-size: 1rem; resize: vertical;"
                                      placeholder="Keterangan tambahan"
                                      onfocus="this.style.outline='2px solid #3b82f6'; this.style.outlineOffset='2px';"
                                      onblur="this.style.outline='none';">{{ old('notes') }}</textarea>
                        </div>

                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                            <a href="{{ route('car-entries.index') }}" 
                               style="background-color: #4b5563; color: white; font-weight: 700; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none; display: inline-block; box-shadow: 0 1px 3px rgba(0,0,0,0.3); border: 1px solid #374151;"
                               onmouseover="this.style.backgroundColor='#374151'" 
                               onmouseout="this.style.backgroundColor='#4b5563'">
                                Kembali
                            </a>
                            <button type="submit" 
                                    style="background-color: #2563eb; color: white; font-weight: 700; padding: 0.5rem 1rem; border-radius: 0.375rem; border: 1px solid #1e40af; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.3);"
                                    onmouseover="this.style.backgroundColor='#1d4ed8'" 
                                    onmouseout="this.style.backgroundColor='#2563eb'">
                                Simpan & Catat Masuk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>