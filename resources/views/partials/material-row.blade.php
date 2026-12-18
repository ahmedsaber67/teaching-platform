<div class="row js-mat" data-tags="{{ trim(($material->track ?? '').' '.$material->type) }}">
  <div class="row__icon">{{ $material->iconLabel() }}</div>
  <div>
    <p class="row__title">{{ $material->title }}</p>
    <p class="row__meta">
      {{ $material->track ? strtoupper($material->track) : 'عام' }}
      @if ($material->exam_session) · {{ $material->exam_session }} @endif
      @if ($material->paper) · {{ $material->paper }} @endif
      @if ($material->size_label) · {{ $material->size_label }} @endif
    </p>
  </div>
  <div class="row__action">
    @if ($material->is_public && $material->file_path)
      <a class="btn btn--ghost btn--sm" href="{{ asset('storage/'.$material->file_path) }}">افتح</a>
    @elseif ($material->is_public)
      <span class="badge badge--muted">قريبًا</span>
    @else
      <a class="btn btn--ghost btn--sm" data-brand-wa href="{{ config('brand.whatsapp') }}">اطلب الملف</a>
    @endif
  </div>
</div>
