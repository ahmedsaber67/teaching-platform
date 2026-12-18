@extends('layouts.admin')

@section('title', 'المدفوعات')

@section('content')
  <h1 style="font-size:1.4rem">المدفوعات</h1>
  <p class="muted" style="font-size:.9rem">التحويلات اليدوية (إنستاباي / محفظة) بتتفعّل من هنا. الاشتراك بيتفتح بعد التأكيد بس.</p>

  <div class="card" style="margin-top:1rem;overflow-x:auto">
    <table class="admin-table">
      <thead><tr><th>#</th><th>الطالب</th><th>الكورس</th><th>المبلغ</th><th>البوابة</th><th>الحالة</th><th>التاريخ</th><th></th></tr></thead>
      <tbody>
        @foreach ($payments as $payment)
          <tr>
            <td class="mono">{{ $payment->id }}</td>
            <td>{{ $payment->user?->name }}<div class="muted mono" style="font-size:.72rem">{{ $payment->user?->email }}</div></td>
            <td>{{ $payment->plan?->course?->title ?? '—' }}<div class="muted" style="font-size:.72rem">{{ $payment->plan?->name }}</div></td>
            <td class="mono">{{ $payment->amountLabel() }}</td>
            <td class="mono">{{ $payment->gateway }}</td>
            <td>
              @if ($payment->isPaid())
                <span class="badge badge--solid">مدفوع</span>
              @elseif ($payment->status === 'pending')
                <span class="badge badge--muted">بانتظار</span>
              @else
                <span class="badge badge--muted">{{ $payment->status }}</span>
              @endif
            </td>
            <td class="mono" style="font-size:.75rem">{{ $payment->created_at->format('Y-m-d H:i') }}</td>
            <td>
              @unless ($payment->isPaid())
                <form method="POST" action="{{ route('admin.payments.paid', $payment) }}" onsubmit="return confirm('تأكيد الدفع وتفعيل الاشتراك؟')">
                  @csrf
                  <button class="btn btn--primary btn--sm" type="submit">تأكيد الدفع</button>
                </form>
              @endunless
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div style="margin-top:1rem">{{ $payments->links() }}</div>
@endsection
