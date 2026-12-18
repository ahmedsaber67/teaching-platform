<div class="form">
  <div class="field">
    <label for="title">العنوان</label>
    <input id="title" name="title" type="text" required value="{{ old('title', $course->title) }}">
  </div>
  <div class="field-row">
    <div class="field">
      <label for="slug">Slug (في الرابط)</label>
      <input id="slug" name="slug" type="text" required dir="ltr" value="{{ old('slug', $course->slug) }}">
    </div>
    <div class="field">
      <label for="code">الكود (BAC / IG / PY)</label>
      <input id="code" name="code" type="text" dir="ltr" maxlength="10" value="{{ old('code', $course->code) }}">
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="track">المسار</label>
      <select id="track" name="track" required>
        @foreach (\App\Models\Course::TRACKS as $key => $label)
          <option value="{{ $key }}" @selected(old('track', $course->track) === $key)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label for="level">المستوى / الصف</label>
      <input id="level" name="level" type="text" value="{{ old('level', $course->level) }}">
    </div>
  </div>
  <div class="field">
    <label for="summary">وصف قصير (للكارت)</label>
    <input id="summary" name="summary" type="text" required value="{{ old('summary', $course->summary) }}">
  </div>
  <div class="field">
    <label for="description">الوصف الكامل</label>
    <textarea id="description" name="description" rows="5">{{ old('description', $course->description) }}</textarea>
  </div>
  <div class="field">
    <label for="objectives">الأهداف — سطر لكل هدف</label>
    <textarea id="objectives" name="objectives" rows="4">{{ old('objectives', is_array($course->objectives) ? implode("\n", $course->objectives) : '') }}</textarea>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="session_count">عدد الحصص</label>
      <input id="session_count" name="session_count" type="number" min="0" value="{{ old('session_count', $course->session_count) }}">
    </div>
    <div class="field">
      <label for="session_minutes">دقائق الحصة</label>
      <input id="session_minutes" name="session_minutes" type="number" min="15" max="300" required value="{{ old('session_minutes', $course->session_minutes ?: 60) }}">
    </div>
    <div class="field">
      <label for="sort_order">الترتيب</label>
      <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $course->sort_order) }}">
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="status">الحالة</label>
      <select id="status" name="status" required>
        <option value="available" @selected(old('status', $course->status) === 'available')>متاح</option>
        <option value="coming-soon" @selected(old('status', $course->status) === 'coming-soon')>قريبًا</option>
      </select>
    </div>
    <div class="field">
      <label style="display:flex;gap:.5rem;align-items:center">
        <input type="checkbox" name="is_published" value="1" style="width:auto" @checked(old('is_published', $course->is_published))>
        منشور على الموقع
      </label>
    </div>
  </div>
</div>
