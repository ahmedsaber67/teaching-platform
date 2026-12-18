@extends('layouts.admin')

@section('title', 'الطلبات')

@section('content')
  <h1 style="font-size:1.4rem">طلبات الكلاس المجاني والتواصل</h1>

  <div class="card" style="margin-top:1rem;overflow-x:auto">
    <table class="admin-table">
      <thead><tr><th>#</th><th>النوع</th><th>الاسم</th><th>الموبايل</th><th>المسار / الصف</th><th>الرسالة</th><th>الحالة</th><th>التاريخ</th></tr></thead>
      <tbody>
        @foreach ($leads as $lead)
          <tr>
            <td class="mono">{{ $lead->id }}</td>
            <td>{{ $lead->kind === 'free-class' ? 'كلاس مجاني' : 'تواصل' }}</td>
            <td>{{ $lead->name }}</td>
            <td class="mono" dir="ltr">{{ $lead->phone }}</td>
            <td>{{ trim(($lead->track ?? '').' '.($lead->grade ?? '')) ?: '—' }}</td>
            <td style="max-width:280px">{{ $lead->message }}</td>
            <td>
              <form method="POST" action="{{ route('admin.leads.update', $lead) }}">
                @csrf
                @method('PATCH')
                <select name="status" onchange="this.form.submit()" style="padding:.3rem">
                  @foreach (['new' => 'جديد', 'contacted' => 'اتواصلنا', 'scheduled' => 'اتحدد ميعاد', 'closed' => 'مقفول'] as $key => $label)
                    <option value="{{ $key }}" @selected($lead->status === $key)>{{ $label }}</option>
                  @endforeach
                </select>
              </form>
            </td>
            <td class="mono" style="font-size:.75rem">{{ $lead->created_at->format('Y-m-d H:i') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div style="margin-top:1rem">{{ $leads->links() }}</div>
@endsection
