{{-- Skeleton Loading Component --}}
{{-- Usage: <x-skeleton-loader type="card" count="3" /> --}}

@props(['type' => 'card', 'count' => 1])

<style>
    @keyframes skeleton-loading {
        0% {
            background-color: hsl(200, 20%, 80%);
        }
        100% {
            background-color: hsl(200, 20%, 95%);
        }
    }

    .skeleton {
        animation: skeleton-loading 1s linear infinite alternate;
        border-radius: 0.5rem;
    }
</style>

@if($type === 'card')
    {{-- Card Skeleton --}}
    @for($i = 0; $i < $count; $i++)
        <div class="bg-white rounded-lg border border-stone-200 p-6 mb-4">
            <div class="skeleton h-4 w-3/4 mb-4"></div>
            <div class="skeleton h-3 w-full mb-2"></div>
            <div class="skeleton h-3 w-5/6 mb-6"></div>
            <div class="flex gap-2">
                <div class="skeleton h-10 w-24 rounded"></div>
                <div class="skeleton h-10 w-24 rounded"></div>
            </div>
        </div>
    @endfor

@elseif($type === 'list')
    {{-- List Item Skeleton --}}
    @for($i = 0; $i < $count; $i++)
        <div class="flex gap-4 mb-4 p-4 bg-white border border-stone-200 rounded-lg">
            <div class="skeleton h-12 w-12 rounded-full flex-shrink-0"></div>
            <div class="flex-1">
                <div class="skeleton h-4 w-1/3 mb-2"></div>
                <div class="skeleton h-3 w-full"></div>
            </div>
            <div class="skeleton h-4 w-16 flex-shrink-0"></div>
        </div>
    @endfor

@elseif($type === 'table')
    {{-- Table Row Skeleton --}}
    <table class="w-full">
        @for($i = 0; $i < $count; $i++)
            <tr class="border-b border-stone-200">
                <td class="p-4"><div class="skeleton h-4 w-3/4"></div></td>
                <td class="p-4"><div class="skeleton h-4 w-2/3"></div></td>
                <td class="p-4"><div class="skeleton h-4 w-1/2"></div></td>
                <td class="p-4"><div class="skeleton h-4 w-24"></div></td>
            </tr>
        @endfor
    </table>

@elseif($type === 'dashboard-metric')
    {{-- Dashboard Metric Card Skeleton --}}
    @for($i = 0; $i < $count; $i++)
        <div class="bg-white border border-stone-200 rounded-lg p-6 mb-4">
            <div class="skeleton h-4 w-1/2 mb-2"></div>
            <div class="skeleton h-8 w-2/3 mb-4"></div>
            <div class="skeleton h-3 w-3/4"></div>
        </div>
    @endfor

@endif
