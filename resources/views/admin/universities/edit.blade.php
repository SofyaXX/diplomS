@extends('layouts.admin')

@section('title', 'Редактировать вуз')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 30px; margin-bottom: 30px;margin-top: 30px;">
    <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 5px; color: #323265;"> Редактировать вуз</h1>
    <p style="color: #323265; opacity: 0.9;">Изменение информации об учебном заведении</p>
</div>

<!-- Форма -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px;">
    <form method="POST" action="{{ route('admin.universities.update', $university) }}">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
            <div style="grid-column: span 2;">
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Название вуза <span style="color: #E31E25;">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $university->name) }}" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('name') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <div>
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Город <span style="color: #E31E25;">*</span></label>
                <input type="text" name="city" class="form-control" value="{{ old('city', $university->city) }}" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('city') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <div>
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Рейтинг (0-5)</label>
                <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="{{ old('rating', $university->rating) }}" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('rating') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <div style="grid-column: span 2;">
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Описание</label>
                <textarea name="description" class="form-control" rows="5" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">{{ old('description', $university->description) }}</textarea>
                @error('description') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <div style="grid-column: span 2;">
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Сайт</label>
                <input type="url" name="website" class="form-control" value="{{ old('website', $university->website) }}" placeholder="https://..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('website') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
        </div>
        
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" style="padding: 12px 30px; background: #E31E25; border: none; border-radius: 25px; color: white; font-weight: 500; cursor: pointer;">Сохранить</button>
            <a href="{{ route('admin.universities.index') }}" style="padding: 12px 30px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500;">Отмена</a>
        </div>
    </form>
</div>

@endsection