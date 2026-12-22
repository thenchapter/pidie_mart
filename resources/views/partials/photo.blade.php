@if(!empty($photo))
 <img class="pm-img" src="{{ \App\Support\Fmt::img($photo) }}" alt="{{ $alt ?? '' }}">
@else
 <div class="pm-ph" aria-hidden="true"><i class="fa-solid {{ $icon ?? 'fa-store' }}"></i></div>
@endif
