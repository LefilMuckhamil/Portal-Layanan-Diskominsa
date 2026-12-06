@if(method_exists($paginator, 'total'))
    <div id="admin-pagination" class="admin-pagination px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-[12px] font-medium text-gray-500">
            Menampilkan
            <span class="font-bold text-[#071E3D]">{{ $paginator->firstItem() ?? 0 }}</span>
            sampai
            <span class="font-bold text-[#071E3D]">{{ $paginator->lastItem() ?? 0 }}</span>
            dari
            <span class="font-bold text-[#071E3D]">{{ $paginator->total() }}</span>
            {{ $label ?? 'laporan' }}
        </p>

        @if($paginator->hasPages())
            <div class="admin-pagination-links">
                {{ $paginator->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endif
