<div class="form">
  <div class="field-row">
    <div class="field">
      <label for="code">الكود (Lesson 1-1)</label>
      <input id="code" name="code" type="text" dir="ltr" value="{{ old('code', $lesson->code) }}">
    </div>
    <div class="field">
      <label for="sort_order">الترتيب</label>
      <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $lesson->sort_order) }}">
    </div>
  </div>
  <div class="field">
    <label for="title">العنوان</label>
    <input id="title" name="title" type="text" required value="{{ old('title', $lesson->title) }}">
  </div>
  <div class="field">
    <label for="slug">Slug <span class="hint">(سيبه فاضي ويتولد تلقائي)</span></label>
    <input id="slug" name="slug" type="text" dir="ltr" value="{{ old('slug', $lesson->slug) }}">
  </div>
  <div class="field">
    <label for="summary">وصف الحصة</label>
    <textarea id="summary" name="summary" rows="3">{{ old('summary', $lesson->summary) }}</textarea>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="video_url">رابط الفيديو <span class="hint">(YouTube / Vimeo / Bunny embed)</span></label>
      <input id="video_url" name="video_url" type="text" dir="ltr" value="{{ old('video_url', $lesson->video_url) }}">
    </div>
    <div class="field">
      <label for="duration_minutes">المدة بالدقائق</label>
      <input id="duration_minutes" name="duration_minutes" type="number" min="1" value="{{ old('duration_minutes', $lesson->duration_minutes) }}">
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label style="display:flex;gap:.5rem;align-items:center">
        <input type="checkbox" name="is_free_preview" value="1" style="width:auto" @checked(old('is_free_preview', $lesson->is_free_preview))>
        معاينة مجانية
      </label>
    </div>
    <div class="field">
      <label style="display:flex;gap:.5rem;align-items:center">
        <input type="checkbox" name="is_published" value="1" style="width:auto" @checked(old('is_published', $lesson->is_published))>
        منشورة
      </label>
    </div>
  </div>
</div>
