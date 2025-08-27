@extends('layouts.app')

@section('title', 'Pengaturan Aplikasi - Tracking Armada')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-cog"></i> Pengaturan Aplikasi
            </h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSettingModal">
                <i class="fas fa-plus"></i> Tambah Pengaturan
            </button>
        </div>
    </div>
</div>

<div class="row">
    @foreach($settings as $group => $groupSettings)
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-folder"></i> {{ ucfirst($group) }}
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    @method('PUT')
                    
                    @foreach($groupSettings as $setting)
                    <div class="mb-3">
                        <label for="setting_{{ $setting->key }}" class="form-label">
                            <strong>{{ $setting->label }}</strong>
                            @if($setting->description)
                                <small class="text-muted d-block">{{ $setting->description }}</small>
                            @endif
                        </label>
                        
                        @if($setting->type === 'boolean')
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       id="setting_{{ $setting->key }}" 
                                       name="settings[{{ $setting->key }}]" 
                                       value="1" 
                                       {{ $setting->value ? 'checked' : '' }}>
                                <label class="form-check-label" for="setting_{{ $setting->key }}">
                                    Aktif
                                </label>
                            </div>
                        @elseif($setting->type === 'textarea')
                            <textarea class="form-control" 
                                      id="setting_{{ $setting->key }}" 
                                      name="settings[{{ $setting->key }}]" 
                                      rows="3">{{ $setting->value }}</textarea>
                        @else
                            <input type="{{ $setting->type === 'integer' ? 'number' : 'text' }}" 
                                   class="form-control" 
                                   id="setting_{{ $setting->key }}" 
                                   name="settings[{{ $setting->key }}]" 
                                   value="{{ $setting->value }}">
                        @endif
                        
                        <small class="text-muted">Key: {{ $setting->key }} | Type: {{ $setting->type }}</small>
                    </div>
                    @endforeach
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Add Setting Modal -->
<div class="modal fade" id="addSettingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengaturan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.settings.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="key" class="form-label">Key</label>
                        <input type="text" class="form-control" id="key" name="key" required>
                        <small class="text-muted">Contoh: app_name, company_address</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="label" class="form-label">Label</label>
                        <input type="text" class="form-control" id="label" name="label" required>
                        <small class="text-muted">Nama yang ditampilkan di form</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="value" class="form-label">Value</label>
                        <input type="text" class="form-control" id="value" name="value">
                    </div>
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="string">String</option>
                            <option value="integer">Integer</option>
                            <option value="boolean">Boolean</option>
                            <option value="textarea">Textarea</option>
                            <option value="json">JSON</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="group" class="form-label">Group</label>
                        <select class="form-select" id="group" name="group" required>
                            <option value="general">General</option>
                            <option value="appearance">Appearance</option>
                            <option value="system">System</option>
                            <option value="email">Email</option>
                            <option value="tracking">Tracking</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
