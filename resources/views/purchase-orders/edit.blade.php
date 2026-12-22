@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    @foreach($purchaseOrder->items as $it)
        addRow(@json($it));
    @endforeach
    if (!document.querySelector('#itemsTable tbody tr')) addRow();
});
</script>
@endpush