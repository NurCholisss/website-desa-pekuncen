<div class="bg-white border-b px-4 md:px-6 py-3">
    <nav class="text-sm text-gray-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-teal-600">Dashboard</a>
        @if(isset($breadcrumbs))
            @foreach($breadcrumbs as $breadcrumb)
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                @if(isset($breadcrumb['url']))
                    <a href="{{ $breadcrumb['url'] }}" class="hover:text-teal-600">{{ $breadcrumb['title'] }}</a>
                @else
                    <span class="text-gray-800">{{ $breadcrumb['title'] }}</span>
                @endif
            @endforeach
        @endif
    </nav>
</div>