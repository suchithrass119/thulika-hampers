<p class="m42-preview-banner">Dashboard {{ $design->letter() }} preview: {{ $design->label() }}. The official dashboard is unchanged. <a href="{{ route('dev.m004-2') }}">Back to comparison</a></p>
@if ($demoProducts > 0)
    <p class="m42-sample">This catalogue includes {{ $demoProducts }} demonstration products. These figures are local sample data, not live sales.</p>
@endif
