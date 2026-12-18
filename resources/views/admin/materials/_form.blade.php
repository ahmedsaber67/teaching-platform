<div class="form">
  <div class="field">
    <label for="title">العنوان</label>
    <input id="title" name="title" type="text" required value="{{ old('title', $material->title) }}">
  </div>
  <div class="field-row">
    <div class="field">
      <label for="type">النوع</label>
      <select id="type" name="type" required>
        @foreach (\App\Models\Material::TYPES as $key => $label)
          <option value="{{ $key }}" @selected(old('type', $material->type) === $key)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label for="track">المسار</label>
      <input id="track" name="track" type="text" dir="ltr" placeholder="igcse / baccalaureate / school" value="{{ old('track', $material->track) }}">
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="exam_session">سنة/جلسة الامتحان</label>
      <input id="exam_session" name="exam_session" type="text" dir="ltr" placeholder="2024" value="{{ old('exam_session', $material->exam_session) }}">
    </div>
    <div class="field">
      <label for="paper">الورقة</label>
      <input id="paper" name="paper" type="text" dir="ltr" placeholder="Paper 1" value="{{ old('paper', $material->paper) }}">
    </div>
    <div class="field">
      <label for="size_label">الحجم</label>
      <input id="size_label" name="size_label" type="text" dir="ltr" placeholder="2.4 MB" value="{{ old('size_label', $material->size_label) }}">
    </div>
  </div>
  <div class="field">
    <label for="file_path">مسار الملف <span class="hint">(في storage/app/public أو رابط خارجي)</span></label>
    <input id="file_path" name="file_path" type="text" dir="ltr" value="{{ old('file_path', $material->file_path) }}">
  </div>
  <div class="field-row">
    <div class="field">
      <label for="sort_order">الترتيب</label>
      <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $material->sort_order) }}">
    </div>
    <div class="field">
      <label style="display:flex;gap:.5rem;align-items:center">
        <input type="checkbox" name="is_public" value="1" style="width:auto" @checked(old('is_public', $material->is_public))>
        متاح للزوار
      </label>
    </div>
  </div>
</div>
