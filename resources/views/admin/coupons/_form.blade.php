<div class="form">
  <div class="field-row">
    <div class="field">
      <label for="code">الكود</label>
      <input id="code" name="code" type="text" required dir="ltr" value="{{ old('code', $coupon->code) }}">
    </div>
    <div class="field">
      <label for="type">النوع</label>
      <select id="type" name="type" required>
        <option value="percent" @selected(old('type', $coupon->type) === 'percent')>نسبة %</option>
        <option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>مبلغ بالجنيه</option>
      </select>
    </div>
    <div class="field">
      <label for="value">القيمة</label>
      <input id="value" name="value" type="number" min="1" required value="{{ old('value', $coupon->type === 'fixed' ? (int) ($coupon->value / 100) : $coupon->value) }}">
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="max_uses">أقصى عدد استخدامات</label>
      <input id="max_uses" name="max_uses" type="number" min="1" value="{{ old('max_uses', $coupon->max_uses) }}">
    </div>
    <div class="field">
      <label for="expires_at">ينتهي في</label>
      <input id="expires_at" name="expires_at" type="date" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}">
    </div>
  </div>
  <div class="field">
    <label style="display:flex;gap:.5rem;align-items:center">
      <input type="checkbox" name="is_active" value="1" style="width:auto" @checked(old('is_active', $coupon->is_active))>
      مفعّل
    </label>
  </div>
</div>
