@if(!empty($crumbs))
<nav class="crumbs" aria-label="Breadcrumb">
  <a href="{{ route('home') }}">Home</a>
  @foreach($crumbs as $crumb)
    <span>/</span>
    @if(!empty($crumb[1]))
      <a href="{{ $crumb[1] }}">{{ $crumb[0] }}</a>
    @else
      <span>{{ $crumb[0] }}</span>
    @endif
  @endforeach
</nav>
@endif
