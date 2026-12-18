<div class="form">
  <div class="field">
    <label for="name">اسم الباقة</label>
    <input id="name" name="name" type="text" required value="{{ old('name', $plan->name) }}">
  </div>
  <div class="field-row">
    <div class="field">
      <label for="billing_type">النوع</label>
      <select id="billing_type" name="billing_type" required>
        <option value="monthly" @selected(old('billing_type', $plan->billing_type) === 'monthly')>شهري</option>
        <option value="lifetime" @selected(old('billing_type', $plan->billing_type) === 'lifetime')>دفعة واحدة</option>
      </select>
    </div>
    <div class="field">
      <label for="price">السعر (ج.م)</label>
      <input id="price" name="price" type="number" step="0.01" min="0" required value="{{ old('price', $plan->price_cents ? number_format($plan->price(), 2, '.', '') : '') }}">
    </div>
    <div class="field">
      <label for="duration_days">المدة بالأيام (للشهري)</label>
      <input id="duration_days" name="duration_days" type="number" min="1" value="{{ old('duration_days', $plan->duration_days) }}">
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="sort_order">الترتيب</label>
      <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $plan->sort_order) }}">
    </div>
    <div class="field">
      <label style="display:flex;gap:.5rem;align-items:center">
        <input type="checkbox" name="is_active" value="1" style="width:auto" @checked(old('is_active', $plan->is_active))>
        مفعّلة
      </label>
    </div>
  </div>
</div>
