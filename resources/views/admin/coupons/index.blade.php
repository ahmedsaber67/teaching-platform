@extends('layouts.admin')

@section('title', 'الكوبونات')

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <h1 style="font-size:1.4rem;margin:0">الكوبونات</h1>
    <a class="btn btn--primary btn--sm" href="{{ route('admin.coupons.create') }}">كوبون جديد</a>
  </div>

  <div class="card" style="margin-top:1rem;overflow-x:auto">
    <table class="admin-table">
      <thead><tr><th>الكود</th><th>النوع</th><th>القيمة</th><th>الاستخدام</th><th>ينتهي</th><th>مفعّل</th><th></th></tr></thead>
      <tbody>
        @foreach ($coupons as $coupon)
          <tr>
            <td class="mono">{{ $coupon->code }}</td>
            <td>{{ $coupon->type === 'percent' ? 'نسبة' : 'مبلغ' }}</td>
            <td class="mono">{{ $coupon->type === 'percent' ? $coupon->value.'%' : number_format($coupon->value / 100, 2).' ج.م' }}</td>
            <td class="mono">{{ $coupon->uses }} / {{ $coupon->max_uses ?? '∞' }}</td>
            <td class="mono">{{ $coupon->expires_at?->format('Y-m-d') ?? '—' }}</td>
            <td>{{ $coupon->is_active ? 'نعم' : 'لا' }}</td>
            <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.coupons.edit', $coupon) }}">تعديل</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div style="margin-top:1rem">{{ $coupons->links() }}</div>
@endsection
